<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Fee Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: system-ui, -apple-system, sans-serif; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .nav-tabs .nav-link { color: #495057; font-weight: 500; border: none; padding: 12px 20px; }
        .nav-tabs .nav-link.active { color: #0d6efd; background-color: #ffffff; border-bottom: 3px solid #0d6efd; font-weight: 600; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .card-header { font-weight: 600; }
        
        .modal { background: rgba(0, 0, 0, 0.55) !important; }
        .modal-backdrop { display: none !important; }
        .modal-content { 
            background-color: #ffffff !important; 
            border: none !important; 
            border-radius: 16px !important; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3) !important;
        }
        .form-control, .form-select {
            background-color: #ffffff !important;
            color: #212529 !important;
            border: 1px solid #ced4da !important;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15) !important;
        }

        /* Clean Printable Slip Rules */
        @media print { 
            body { background: white !important; color: black !important; }
            .no-print { display: none !important; } 
            .print-clean-wrapper { border: 2px dashed #000 !important; padding: 25px !important; width: 100% !important; margin: 0 auto !important; }
        }
    </style>
</head>
<body>

    <div id="main-system-wrapper">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 no-print">
            <div class="container">
                <a class="navbar-brand" href="#"><i class="bi bi-bank2 me-2"></i>CAMPUS LEDGER SYSTEM</a>
                <div class="d-flex align-items-center">
                    <span class="text-light me-3 small"><i class="bi bi-person-circle me-1"></i> Admin Portal</span>
                </div>
            </div>
        </nav>

        <div class="container py-4">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show no-print shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <ul class="nav nav-tabs mb-4 bg-white rounded shadow-sm p-2 no-print" id="systemTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard-pane" type="button"><i class="bi bi-speedometer2 me-2"></i>Analytics Dashboard</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="students-tab" data-bs-toggle="tab" data-bs-target="#students-pane" type="button"><i class="bi bi-people me-2"></i>Student Directory</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="receipts-tab" data-bs-toggle="tab" data-bs-target="#receipts-pane" type="button"><i class="bi bi-receipt-cutoff me-2"></i>Receipt Vault</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="defaulters-tab" data-bs-toggle="tab" data-bs-target="#defaulters-pane" type="button"><i class="bi bi-exclamation-octagon me-2"></i>Defaulter Registry</button>
                </li>
            </ul>

            <div class="tab-content" id="systemTabsContent">
                
                <div class="tab-pane fade show active" id="dashboard-pane" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                        <div>
                            <h3 class="fw-bold text-dark m-0">Financial Summary Analytics</h3>
                            <p class="text-muted mb-0">Real-time revenue metrics tracking across active semesters</p>
                        </div>
                        <button class="btn btn-primary fw-bold px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                            <i class="bi bi-person-plus-fill me-2"></i>Enroll New Student
                        </button>
                    </div>

                    <div class="card no-print">
                        <div class="card-header bg-white border-bottom py-3"><h5 class="mb-0 text-secondary fw-bold">Semester Accounts Breakdown</h5></div>
                        <div class="card-body p-0">
                            <table class="table table-hover table-striped mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Placement Level</th>
                                        <th>Total Invoiced</th>
                                        <th>Total Collected</th>
                                        <th class="pe-4">Total Outstanding Deficit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $classMetrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark"><?php echo e($metric->Class_name); ?></td>
                                            <td>PKR <?php echo e(number_format($metric->Total_Billed, 2)); ?></td>
                                            <td class="text-success fw-semibold">PKR <?php echo e(number_format($metric->Total_Collected, 2)); ?></td>
                                            <td class="text-danger fw-semibold pe-4">PKR <?php echo e(number_format($metric->Total_Outstanding, 2)); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="4" class="text-center text-muted py-4">No structural ledger balances registered.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="students-pane" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="fw-bold text-dark m-0">Student Directory Registry</h3>
                            <p class="text-muted mb-0">Complete list of registered students and academic assignments</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Reg/Roll ID</th>
                                        <th>Full Student Name</th>
                                        <th>Gender</th>
                                        <th>Linked Contact</th>
                                        <th class="pe-4">Home Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $allStudents = \App\Models\Student::orderBy('created_at', 'desc')->get(); ?>
                                    <?php $__empty_1 = true; $__currentLoopData = $allStudents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="ps-4 font-monospace fw-bold text-primary"><?php echo e($st->Roll_no); ?></td>
                                            <td class="fw-semibold"><?php echo e($st->Name); ?></td>
                                            <td><?php echo e($st->Gender); ?></td>
                                            <td><?php echo e($st->Phone ?? 'N/A'); ?></td>
                                            <td class="pe-4 text-muted small"><?php echo e($st->Address ?? 'Unspecified'); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="5" class="text-center text-muted py-4">No registered student profiles found in database.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="receipts-pane" role="tabpanel">
                    <div class="mb-4">
                        <h3 class="fw-bold text-dark m-0">Payment Transaction Audit Receipts</h3>
                        <p class="text-muted mb-0">Historical index log of generated cash and transfer vouchers</p>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Receipt Token</th>
                                        <th>Student Designation</th>
                                        <th>Collection Date</th>
                                        <th>Transaction Channel</th>
                                        <th>Amount Cleared</th>
                                        <th class="pe-4 text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $receiptLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="ps-4 font-monospace text-primary fw-semibold"><?php echo e($log->Receipt_no); ?></td>
                                            <td class="fw-semibold"><?php echo e($log->studentFee->student->Name); ?></td>
                                            <td><?php echo e($log->Payment_date); ?></td>
                                            <td><span class="badge bg-light text-dark border px-2 py-1"><?php echo e($log->Payment_method); ?></span></td>
                                            <td class="text-success fw-bold">PKR <?php echo e(number_format($log->Amount_paid, 2)); ?></td>
                                            <td class="pe-4 text-end">
                                                <button class="btn btn-sm btn-outline-dark fw-bold px-3" onclick="printTargetSection('receiptContent<?php echo e($log->Payment_id); ?>')">
                                                    <i class="bi bi-printer me-1"></i>Print Receipt
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">No payment transactions processed yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="defaulters-pane" role="tabpanel">
                    <div class="mb-4">
                        <h3 class="fw-bold text-dark m-0">Defaulter Accounts Registry</h3>
                        <p class="text-muted mb-0">Outstanding ledger statements partitioned dynamically by semester placement</p>
                    </div>

                    <?php $semesters = \App\Models\SchoolClass::orderBy('Class_id', 'asc')->get(); ?>
                    <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $semesterDefaulters = $outstandingInvoices->filter(function($fee) use ($sem) {
                                return $fee->student->Class_id == $sem->Class_id;
                            });
                        ?>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                                <h6 class="mb-0 fw-bold"><i class="bi bi-bookmark-fill me-2 text-warning"></i><?php echo e($sem->Class_name); ?></h6>
                                <span class="badge bg-danger px-3 py-2 fw-bold"><?php echo e($semesterDefaulters->count()); ?> Accounts Deficit</span>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-hover mb-0 align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Registration No</th>
                                            <th>Name</th>
                                            <th>Base Total</th>
                                            <th>Accumulated Fines</th>
                                            <th>Net Due Balance</th>
                                            <th class="pe-4 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $semesterDefaulters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td class="ps-4 font-monospace fw-bold text-secondary"><?php echo e($fee->student->Roll_no); ?></td>
                                                <td class="fw-semibold text-dark"><?php echo e($fee->student->Name); ?></td>
                                                <td>PKR <?php echo e(number_format($fee->Total_amount - $fee->Accumulated_fine, 2)); ?></td>
                                                <td class="text-warning fw-bold">PKR <?php echo e(number_format($fee->Accumulated_fine, 2)); ?></td>
                                                <td class="text-danger fw-bold">PKR <?php echo e(number_format($fee->Remaining_balance, 2)); ?></td>
                                                <td class="pe-4 text-end">
                                                    <button class="btn btn-sm btn-outline-primary fw-bold me-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#slipModal<?php echo e($fee->Student_fee_id); ?>">
                                                        <i class="bi bi-file-earmark-text me-1"></i>Create Slip
                                                    </button>
                                                    <button class="btn btn-sm btn-success fw-bold text-white px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#paymentModal<?php echo e($fee->Student_fee_id); ?>">
                                                        <i class="bi bi-cash-coin me-1"></i>Collect Dues
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr><td colspan="6" class="text-center text-success fw-semibold py-4"><i class="bi bi-shield-check me-1"></i> Clean Ledger! No outstanding balances exist for this semester.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

            </div>
        </div>
    </div>

    <?php $__currentLoopData = $outstandingInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="modal fade" id="slipModal<?php echo e($fee->Student_fee_id); ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-4">
                    <div id="slipContentHolder<?php echo e($fee->Student_fee_id); ?>" class="print-clean-wrapper">
                        <div class="text-center mb-3">
                            <h4 class="fw-bold text-dark mb-0">UNIVERSITY DEPOSIT SLIP</h4>
                            <p class="text-muted small mb-0">Fee Clearance & Collection Voucher (Provisional)</p>
                        </div>
                        <hr class="my-2">
                        <div class="row g-3 my-1 small">
                            <div class="col-6"><strong>Student Designation:</strong><br><span class="text-dark fw-bold"><?php echo e($fee->student->Name); ?></span></div>
                            <div class="col-6 text-end"><strong>Registration / Roll No:</strong><br><span class="font-monospace text-dark fw-bold"><?php echo e($fee->student->Roll_no); ?></span></div>
                            <div class="col-6"><strong>Academic Semester:</strong><br><span class="text-dark"><?php echo e($fee->feeStructure->class->Class_name); ?></span></div>
                            <div class="col-6 text-end"><strong>Voucher Date:</strong><br><span class="text-dark font-monospace"><?php echo e(date('Y-m-d')); ?></span></div>
                        </div>
                        <hr class="my-2">
                        
                        <div class="p-3 bg-light border rounded my-3 text-center">
                            <span class="text-muted d-block small text-uppercase fw-bold mb-1">TOTAL VOUCHER CASH PAYABLE</span>
                            <span class="text-dark fw-bold fs-4 font-monospace" id="slipPrintAmount<?php echo e($fee->Student_fee_id); ?>">
                                PKR <?php echo e(number_format($fee->Remaining_balance, 2)); ?>

                            </span>
                        </div>

                        <div class="row g-2 mt-4 pt-4 border-top border-secondary font-monospace small">
                            <div class="col-6 text-center pt-2 text-secondary">_______________________<br>Cashier Officer</div>
                            <div class="col-6 text-center pt-2 text-secondary">_______________________<br>Depositor Student</div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top no-print">
                        <label class="form-label fw-bold text-primary">Modify Slip Submission Amount (PKR)</label>
                        <input type="number" step="0.01" class="form-control mb-4" 
                               value="<?php echo e($fee->Remaining_balance); ?>" max="<?php echo e($fee->Remaining_balance); ?>"
                               oninput="document.getElementById('slipPrintAmount<?php echo e($fee->Student_fee_id); ?>').innerText = 'PKR ' + parseFloat(this.value).toLocaleString('en-US', {minimumFractionDigits: 2})">
                        
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary fw-bold" onclick="printTargetSection('slipContentHolder<?php echo e($fee->Student_fee_id); ?>')">
                                <i class="bi bi-printer me-2"></i>Print Fee Voucher
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php $__currentLoopData = $receiptLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="modal fade" id="receiptModal<?php echo e($log->Payment_id); ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content p-4">
                    <div id="receiptContent<?php echo e($log->Payment_id); ?>" class="print-clean-wrapper">
                        <div class="text-center mb-3">
                            <h4 class="fw-bold text-dark mb-0">UNIVERSITY INSTITUTION RECEIPT</h4>
                            <p class="text-muted small mb-0">Official Student Fee Statement Voucher</p>
                        </div>
                        <hr class="my-2">
                        <div class="row g-3 my-1 small">
                            <div class="col-6"><strong>Receipt Token No:</strong><br><span class="text-primary font-monospace fw-bold"><?php echo e($log->Receipt_no); ?></span></div>
                            <div class="col-6 text-end"><strong>Transaction Date:</strong><br><?php echo e($log->Payment_date); ?></div>
                            <div class="col-6"><strong>Student Designation:</strong><br><span class="fw-bold"><?php echo e($log->studentFee->student->Name); ?></span></div>
                            <div class="col-6 text-end"><strong>Roll Index ID:</strong><br><span class="font-monospace"><?php echo e($log->studentFee->student->Roll_no); ?></span></div>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between font-monospace bg-light p-3 border rounded my-3">
                            <span class="fw-bold">AMOUNT TRANSACTED PAID:</span>
                            <span class="text-success fw-bold fs-5">PKR <?php echo e(number_format($log->Amount_paid, 2)); ?></span>
                        </div>
                        <p class="text-center text-muted small">Payment recorded via channel parameter: <strong><?php echo e($log->Payment_method); ?></strong></p>
                    </div>
                    <div class="text-end pt-3 border-top no-print">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary fw-bold" onclick="printTargetSection('receiptContent<?php echo e($log->Payment_id); ?>')"><i class="bi bi-printer me-2"></i>Print Receipt</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="addStudentModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="<?php echo e(route('student.store')); ?>" method="POST" class="modal-content">
                <?php echo csrf_field(); ?>
                <div class="modal-header bg-dark text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Enroll New Student Profile</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3 p-4">
                    <div class="col-md-6"><label class="form-label">University Roll Number / Registration No</label><input type="text" name="Roll_no" class="form-control" placeholder="e.g. 23PWCSE2331" required></div>
                    <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="Name" class="form-control" required></div>
                    <div class="col-md-6">
                        <label class="form-label">University Semester Placement</label>
                        <select name="Class_id" class="form-select" required>
                            <option value="1">1st Semester</option><option value="2">2nd Semester</option><option value="3">3rd Semester</option><option value="4">4th Semester</option>
                            <option value="5">5th Semester</option><option value="6">6th Semester</option><option value="7">7th Semester</option><option value="8">8th Semester</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Assigned Section</label>
                        <select name="Section_id" id="section_selector" class="form-select" required>
                            <option value="1">Section A</option>
                            <option value="2">Section B</option>
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label">Scholarship Tier Privilege</label><select name="Scholarship_id" class="form-select"><option value="">None (Regular Fee)</option><option value="1">Merit Scholarship (50%)</option><option value="2">Need-Based Grant (30%)</option><option value="3">Sports Scholarship (25%)</option><option value="4">Full Scholarship (100%)</option></select></div>
                    <div class="col-md-6"><label class="form-label">Gender</label><select name="Gender" class="form-select" required><option value="Male">Male</option><option value="Female">Female</option></select></div>
                </div>
                <div class="modal-footer bg-light p-3"><button type="submit" class="btn btn-primary px-4 fw-bold">Process System Enrollment</button></div>
            </form>
        </div>
    </div>

    <?php $__currentLoopData = $outstandingInvoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="modal fade" id="paymentModal<?php echo e($fee->Student_fee_id); ?>" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="<?php echo e(route('fee.payment')); ?>" method="POST" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="Student_fee_id" value="<?php echo e($fee->Student_fee_id); ?>">
                    <div class="modal-header bg-success text-white py-3">
                        <h5 class="modal-title fw-bold"><i class="bi bi-cash-coin me-2"></i>Post Payment Collection Entry</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="p-3 bg-light border rounded mb-3">
                            <span class="text-muted d-block small text-uppercase fw-bold mb-1">Target Student Recipient</span>
                            <strong class="fs-5 text-dark d-block mb-1"><?php echo e($fee->student->Name); ?></strong> 
                            <span class="badge bg-secondary font-monospace"><?php echo e($fee->student->Roll_no); ?></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Outstanding Deficit Remaining</label>
                            <div class="form-control bg-light border fw-bold text-danger fs-5 py-2">PKR <?php echo e(number_format($fee->Remaining_balance, 2)); ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Payment Collection Amount (PKR)</label>
                            <input type="number" step="0.01" name="Amount_paid" min="1" max="<?php echo e($fee->Remaining_balance); ?>" class="form-control form-control-lg fw-bold border-dark" placeholder="0.00" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold text-dark">Transaction Channel Mode</label>
                            <select name="Payment_method" class="form-select form-select-md" required>
                                <option value="Cash">Cash Handover</option><option value="Bank Transfer">Direct Bank Transfer</option><option value="Online">Online Payment Gateway</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top p-3">
                        <button type="button" class="btn btn-secondary fw-semibold px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success fw-bold px-4">Post Transaction Ledger</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    function printTargetSection(containerId) {
        // Save original system web screen
        const originalScreenHtml = document.body.innerHTML;
        
        // Isolate the element content target
        const printContent = document.getElementById(containerId).innerHTML;
        
        // Hot-swap body context temporarily and execute print pipeline
        document.body.innerHTML = '<div class="container py-5"><div class="row"><div class="col-12">' + printContent + '</div></div></div>';
        window.print();
        
        // Restore active layout panel state instantly 
        document.body.innerHTML = originalScreenHtml;
        
        // Re-execute bindings after body structural reset
        window.location.reload();
    }

    document.querySelector('select[name="Class_id"]').addEventListener('change', function() {
        const semesterId = parseInt(this.value);
        const sectionA = ((semesterId - 1) * 2) + 1;
        const sectionB = (semesterId * 2);
        
        const sectionSelect = document.getElementById('section_selector');
        sectionSelect.innerHTML = `
            <option value="${sectionA}">Section A</option>
            <option value="${sectionB}">Section B</option>
        `;
    });
    document.querySelector('select[name="Class_id"]').dispatchEvent(new Event('change'));
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\fee-management-system\resources\views/fee-dashboard.blade.php ENDPATH**/ ?>