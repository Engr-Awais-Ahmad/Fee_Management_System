@extends('layouts.app')

@section('content')
<div class="mb-4 no-print">
    <h2 class="fw-bold text-dark tracking-tight">Receipt Tracking Archive</h2>
    <p class="text-secondary small mb-0">Access complete payment transaction statement records and print official vouchers</p>
</div>

<div class="card shadow-sm no-print">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Receipt Token</th>
                        <th>Student Name</th>
                        <th>Collection Date</th>
                        <th>Transaction Channel</th>
                        <th>Amount Cleared</th>
                        <th class="pe-4 text-center">Voucher Document</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receiptLogs as $log)
                        <tr>
                            <td class="ps-4 font-monospace text-success fw-bold">{{ $log->Receipt_no }}</td>
                            <td class="fw-semibold text-dark">{{ $log->studentFee->student->Name }}</td>
                            <td class="text-secondary">{{ $log->Payment_date }}</td>
                            <td><span class="badge bg-light text-dark border px-2.5 py-1.5 fw-semibold">{{ $log->Payment_method }}</span></td>
                            <td class="text-success fw-bold">PKR {{ number_format($log->Amount_paid, 2) }}</td>
                            <td class="pe-4 text-center"><button class="btn btn-sm btn-outline-dark fw-bold px-3" data-bs-toggle="modal" data-bs-target="#receiptModal{{ $log->Payment_id }}"><i class="fa-solid fa-print me-1"></i> View Receipt</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No historical transactions logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach($receiptLogs as $log)
<div class="modal fade" id="receiptModal{{ $log->Payment_id }}" tabindex="-1" aria-hidden="true" style="background: rgba(15,23,42,0.6);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 p-4" style="background-color: #ffffff !important;">
            <div class="text-center mb-3">
                <div class="d-inline-flex p-3 bg-light rounded-circle mb-2 no-print"><i class="fa-solid fa-building-columns text-success fs-3"></i></div>
                <h4 class="fw-bold text-dark mb-0">FEE MANAGEMENT SYSTEM</h4>
                <p class="text-muted small">Official Student Transaction Voucher Receipt</p>
            </div>
            <div class="border-top border-bottom py-3 my-2 small">
                <div class="row g-2">
                    <div class="col-6 text-muted">Receipt Token No:</div><div class="col-6 text-end font-monospace fw-bold text-primary">{{ $log->Receipt_no }}</div>
                    <div class="col-6 text-muted">Transaction Date:</div><div class="col-6 text-end text-dark fw-semibold">{{ $log->Payment_date }}</div>
                    <div class="col-6 text-muted">Student Name:</div><div class="col-6 text-end text-dark fw-semibold">{{ $log->studentFee->student->Name }}</div>
                    <div class="col-6 text-muted">Registration ID:</div><div class="col-6 text-end font-monospace text-dark fw-semibold">{{ $log->studentFee->student->Roll_no }}</div>
                </div>
            </div>
            <div class="d-flex justify-content-between font-monospace bg-light p-3 border rounded-3 my-3">
                <span class="fw-bold text-secondary small text-uppercase">Amount Paid</span>
                <span class="text-success fw-bold fs-5">PKR {{ number_format($log->Amount_paid, 2) }}</span>
            </div>
            <div class="text-center text-muted pt-2 small mt-2 no-print">
                <p class="mb-3 small">Transaction verified via: <strong>{{ $log->Payment_method }}</strong></p>
                <button class="btn btn-primary w-100 py-2 fw-bold" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print Statement Document</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection