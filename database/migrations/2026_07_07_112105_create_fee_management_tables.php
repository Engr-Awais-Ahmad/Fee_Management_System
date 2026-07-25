<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. CLASS
        Schema::create('classes', function (Blueprint $table) {
            $table->id('Class_id');
            $table->string('Class_name', 50);
            $table->timestamps();
        });

        // 2. SECTION
        Schema::create('sections', function (Blueprint $table) {
            $table->id('Section_id');
            $table->string('Section_name', 10);
            $table->foreignId('Class_id')->constrained('classes', 'Class_id')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. SCHOLARSHIP
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id('Scholarship_id');
            $table->string('Scholarship_name', 100);
            $table->decimal('Discount_percentage', 5, 2);
            $table->timestamps();
        });

        // 4. STUDENT
        Schema::create('students', function (Blueprint $table) {
            $table->id('Student_id');
            $table->string('Roll_no', 20)->unique();
            $table->string('Name', 100);
            $table->enum('Gender', ['Male', 'Female', 'Other']);
            $table->string('Phone', 20)->nullable();
            $table->string('Address', 255)->nullable();
            $table->foreignId('Class_id')->constrained('classes', 'Class_id');
            $table->foreignId('Section_id')->constrained('sections', 'Section_id');
            $table->foreignId('Scholarship_id')->nullable()->constrained('scholarships', 'Scholarship_id')->onDelete('set null');
            $table->timestamps();
        });

        // 5. FEE_STRUCTURE
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id('Fee_structure_id');
            $table->decimal('Tuition_fee', 10, 2);
            $table->decimal('Exam_fee', 10, 2)->default(0);
            $table->decimal('Transport_fee', 10, 2)->default(0);
            $table->decimal('Late_fine', 10, 2)->default(0);
            $table->date('Due_date');
            $table->foreignId('Class_id')->constrained('classes', 'Class_id')->onDelete('cascade');
            $table->timestamps();
        });

        // 6. STUDENT_FEE
        Schema::create('student_fees', function (Blueprint $table) {
            $table->id('Student_fee_id');
            $table->foreignId('Student_id')->constrained('students', 'Student_id')->onDelete('cascade');
            $table->foreignId('Fee_structure_id')->constrained('fee_structures', 'Fee_structure_id');
            $table->decimal('Total_amount', 10, 2);
            $table->decimal('Paid_amount', 10, 2)->default(0);
            $table->decimal('Remaining_balance', 10, 2);
            $table->decimal('Accumulated_fine', 10, 2)->default(0);
            $table->enum('Status', ['Unpaid', 'Partial', 'Paid'])->default('Unpaid');
            $table->timestamps();
        });

        // 7. PAYMENT
        Schema::create('payments', function (Blueprint $table) {
            $table->id('Payment_id');
            $table->date('Payment_date');
            $table->decimal('Amount_paid', 10, 2);
            $table->enum('Payment_method', ['Cash', 'Bank Transfer', 'Online']);
            $table->string('Receipt_no', 50)->unique();
            $table->foreignId('Student_fee_id')->constrained('student_fees', 'Student_fee_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('student_fees');
        Schema::dropIfExists('fee_structures');
        Schema::dropIfExists('students');
        Schema::dropIfExists('scholarships');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('classes');
    }
};