@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark tracking-tight">Outstanding Balance Ledger Queue</h2>
    <p class="text-secondary small mb-0">Select a semester tier below to audit and collect remaining account balances</p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 p-3 fw-semibold"><i class="fa-solid fa-circle-check text-success me-2"></i> {{ session('success') }}</div>
@endif

<div class="row g-4 mb-5">
    @forelse($semesterDefaultersSummary as $summary)
        <div class="col-md-4 col-lg-3">
            <div class="card p-4 border-top border-danger border-4 semester-filter-card" data-target-semester="semester-block-{{ $summary->Class_id }}" style="cursor: pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">{{ $summary->Class_name }}</h5>
                        <span class="badge bg-danger rounded-pill px-2.5 py-1.5 small fw-semibold">{{ $summary->Defaulter_Count }} Defaulters</span>
                    </div>
                    <div class="text-end">
                        <span class="text-muted d-block small fw-bold text-uppercase">Total Owed</span>
                        <strong class="text-danger font-monospace fs-6">PKR {{ number_format($summary->Defaulter_Total_Owed, 0) }}</strong>
                    </div>
                </div>
                <div class="text-center mt-3 border-top pt-2 text-primary small fw-bold text-uppercase tracking-wider">
                    Click to Inspect <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center text-success fw-bold"><i class="fa-solid fa-square-check fs-2 mb-2"></i> Clean Record Grid! No open balance accounts exist across any semesters.</div>
        </div>
    @endforelse
</div>

<div id="semester-detail-wrapper" style="display: none;">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center rounded-top-4">
            <h5 class="mb-0 fw-bold" id="selected-semester-title">Defaulter Students Listing</h5>
            <button class="btn btn-sm btn-outline-light px-3 fw-bold border-0" id="close-inspect-btn"><i class="fa-solid fa-xmark"></i> Hide Grid</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Registration No</th>
                            <th>Student Name</th>
                            <th>Base Total</th>
                            <th>Accumulated Fines</th>
                            <th>Net Balance Due</th>
                            <th class="pe-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($outstandingInvoices as $fee)
                            <tr class="defaulter-row semester-block-{{ $fee->student->Class_id }}" style="display: none;">
                                <td class="ps-4 font-monospace fw-bold text-primary">{{ $fee->student->Roll_no }}</td>
                                <td class="fw-semibold text-dark">{{ $fee->student->Name }}</td>
                                <td>PKR {{ number_format($fee->Total_amount - $fee->Accumulated_fine, 2) }}</td>
                                <td class="text-warning fw-bold"><i class="fa-solid fa-clock-rotate-left me-1 small"></i> PKR {{ number_format($fee->Accumulated_fine, 2) }}</td>
                                <td class="text-danger fw-bold fs-6">PKR {{ number_format($fee->Remaining_balance, 2) }}</td>
                                <td class="pe-4 text-center"><button class="btn btn-sm btn-success text-white fw-bold px-4" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $fee->Student_fee_id }}"><i class="fa-solid fa-money-bill-wave me-1"></i> Collect Dues</button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($outstandingInvoices as $fee)
<div class="modal fade" id="paymentModal{{ $fee->Student_fee_id }}" tabindex="-1" aria-hidden="true" style="background: rgba(15,23,42,0.6);">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('fee.payment') }}" method="POST" class="modal-content border-0 p-2" style="background-color: #ffffff !important;">
            @csrf
            <input type="hidden" name="Student_fee_id" value="{{ $fee->Student_fee_id }}">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-dark mb-0">Post Payment Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <div class="bg-light p-3 rounded-3 border mb-3">
                    <span class="text-muted small d-block">Student Identity Details</span>
                    <strong class="text-dark d-block fs-5">{{ $fee->student->Name }}</strong>
                    <span class="font-monospace small text-secondary">{{ $fee->student->Roll_no }}</span>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Net Outstanding Dues</label>
                    <div class="form-control bg-light border-0 text-danger fw-bold fs-5 py-2">PKR {{ number_format($fee->Remaining_balance, 2) }}</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Collection Payment Amount (PKR)</label>
                    <input type="number" step="0.01" name="Amount_paid" min="1" max="{{ $fee->Remaining_balance }}" class="form-control form-control-lg bg-light fw-bold text-dark" placeholder="0.00" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Channel Method</label>
                    <select name="Payment_method" class="form-select form-select-lg bg-light" required>
                        <option value="Cash">Cash Ledger</option><option value="Bank Transfer">Bank Wire Transfer</option><option value="Online">Online Gateway</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="submit" class="btn btn-success w-100 py-2.5 fw-bold fs-6">Post Transaction Ledger</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const filters = document.querySelectorAll(".semester-filter-card");
    const detailWrapper = document.getElementById("semester-detail-wrapper");
    const rows = document.querySelectorAll(".defaulter-row");
    const title = document.getElementById("selected-semester-title");
    const closeBtn = document.getElementById("close-inspect-btn");

    filters.forEach(card => {
        card.addEventListener("click", function() {
            const classBlock = this.getAttribute("data-target-semester");
            const semesterName = this.querySelector("h5").innerText;
            
            // Set up explicit card views animation states
            filters.forEach(c => c.style.borderColor = "rgba(0,0,0,0.05)");
            this.style.borderColor = "#10b981";

            // Hide everything first
            rows.forEach(row => row.style.display = "none");
            
            // Uncover matching student classes rows dynamically
            let matchesFound = false;
            document.querySelectorAll('.' + classBlock).forEach(row => {
                row.style.display = "table-row";
                matchesFound = true;
            });

            title.innerText = `Outstanding Ledgers — ${semesterName}`;
            detailWrapper.style.display = "block";
            detailWrapper.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    closeBtn.addEventListener("click", function() {
        detailWrapper.style.display = "none";
        filters.forEach(c => c.style.borderColor = "#ef4444");
    });
});
</script>
@endsection