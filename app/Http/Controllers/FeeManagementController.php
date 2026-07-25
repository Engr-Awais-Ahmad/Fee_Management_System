<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\FeeStructure;
use App\Models\StudentFee;
use App\Models\Payment;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FeeManagementController extends Controller {
    
    public function index() {
        // Compute active past-due increments on open balances dynamically
        $allOutstanding = StudentFee::with('feeStructure')->whereIn('Status', ['Unpaid', 'Partial'])->get();
        foreach ($allOutstanding as $fee) {
            $dueDate = Carbon::parse($fee->feeStructure->Due_date);
            if (now()->greaterThan($dueDate)) {
                $daysOverdue = (int) now()->diffInDays($dueDate, true);
                $calculatedFine = $daysOverdue * $fee->feeStructure->Late_fine;

                if ($calculatedFine > $fee->Accumulated_fine) {
                    $fineDifference = $calculatedFine - $fee->Accumulated_fine;
                    $fee->Total_amount += $fineDifference;
                    $fee->Remaining_balance += $fineDifference;
                    $fee->Accumulated_fine = $calculatedFine;
                    $fee->save();
                }
            }
        }

        $classMetrics = DB::table('student_fees as sf')
            ->join('students as s', 'sf.Student_id', '=', 's.Student_id')
            ->join('classes as c', 's.Class_id', '=', 'c.Class_id')
            ->select(
                'c.Class_name',
                DB::raw('SUM(sf.Total_amount) as Total_Billed'),
                DB::raw('SUM(sf.Paid_amount) as Total_Collected'),
                DB::raw('SUM(sf.Remaining_balance) as Total_Outstanding')
            )
            ->groupBy('c.Class_name')->get();

        $outstandingInvoices = StudentFee::with(['student', 'feeStructure'])->whereIn('Status', ['Unpaid', 'Partial'])->orderBy('Remaining_balance', 'desc')->get();
        $receiptLogs = Payment::with('studentFee.student')->orderBy('created_at', 'desc')->get();

        return view('fee-dashboard', compact('classMetrics', 'outstandingInvoices', 'receiptLogs'));
    }

    public function storeStudent(Request $request) {
        $request->validate([
            'Roll_no' => 'required|unique:students,Roll_no',
            'Name' => 'required', 'Class_id' => 'required', 'Section_id' => 'required', 'Gender' => 'required'
        ]);

        DB::transaction(function() use ($request) {
            $student = Student::create($request->all());
            $feeStructure = FeeStructure::where('Class_id', $request->Class_id)->first();
            
            if ($feeStructure) {
                $baseTotal = $feeStructure->Tuition_fee + $feeStructure->Exam_fee + $feeStructure->Transport_fee;
                $discount = 0;
                
                if ($request->filled('Scholarship_id')) {
                    $scholarship = Scholarship::find($request->Scholarship_id);
                    $discount = $scholarship ? $scholarship->Discount_percentage : 0;
                }

                $finalTotal = $baseTotal - ($baseTotal * ($discount / 100));

                StudentFee::create([
                    'Student_id' => $student->Student_id,
                    'Fee_structure_id' => $feeStructure->Fee_structure_id,
                    'Total_amount' => $finalTotal,
                    'Paid_amount' => 0,
                    'Remaining_balance' => $finalTotal,
                    'Status' => $finalTotal == 0 ? 'Paid' : 'Unpaid'
                ]);
            }
        });

        return redirect()->back()->with('success', 'Student enrolled successfully!');
    }

    public function collectFee(Request $request) {
        $request->validate([
            'Student_fee_id' => 'required|exists:student_fees,Student_fee_id',
            'Amount_paid' => 'required|numeric|min:1',
            'Payment_method' => 'required|in:Cash,Bank Transfer,Online'
        ]);

        DB::transaction(function () use ($request) {
            $feeRecord = StudentFee::lockForUpdate()->findOrFail($request->Student_fee_id);
            $updatedPaid = $feeRecord->Paid_amount + $request->Amount_paid;
            $updatedRemaining = $feeRecord->Total_amount - $updatedPaid;

            if ($updatedRemaining < 0) {
                throw new \Exception('Payment exceeds outstanding balance.');
            }

            $receipt = 'RCP-' . date('Y') . '-' . str_pad(Payment::count() + 1, 4, '0', STR_PAD_LEFT);

            Payment::create([
                'Payment_date' => now()->toDateString(),
                'Amount_paid' => $request->Amount_paid,
                'Payment_method' => $request->Payment_method,
                'Receipt_no' => $receipt,
                'Student_fee_id' => $feeRecord->Student_fee_id
            ]);

            $feeRecord->update([
                'Paid_amount' => $updatedPaid,
                'Remaining_balance' => $updatedRemaining,
                'Status' => $updatedRemaining == 0 ? 'Paid' : 'Partial'
            ]);
        });

        return redirect()->back()->with('success', 'Payment successful!');
    }
}