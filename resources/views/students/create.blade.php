@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark tracking-tight">Enroll New Student</h2>
    <p class="text-secondary small mb-0">Register an identity profile to generate baseline system ledger tracking records</p>
</div>

<div class="card p-4">
    <form action="{{ route('student.store') }}" method="POST" class="row g-4">
        @csrf
        <div class="col-md-6"><label class="form-label fw-semibold text-secondary">University Roll Number / Registration No</label><input type="text" name="Roll_no" class="form-control form-control-lg bg-light" placeholder="e.g. 23PWCSE2331" required></div>
        <div class="col-md-6"><label class="form-label fw-semibold text-secondary">Full Name</label><input type="text" name="Name" class="form-control form-control-lg bg-light" placeholder="Enter full name" required></div>
        <div class="col-md-6">
            <label class="form-label fw-semibold text-secondary">University Semester Placement</label>
            <select name="Class_id" class="form-select form-select-lg bg-light" required>
                <option value="1">1st Semester</option><option value="2">2nd Semester</option><option value="3">3rd Semester</option><option value="4">4th Semester</option>
                <option value="5">5th Semester</option><option value="6">6th Semester</option><option value="7">7th Semester</option><option value="8">8th Semester</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold text-secondary">Assigned Section</label>
            <select name="Section_id" id="section_selector" class="form-select form-select-lg bg-light" required>
                <option value="1">Section A</option><option value="2">Section B</option>
            </select>
        </div>
        <div class="col-md-6"><label class="form-label fw-semibold text-secondary">Scholarship Tier Privilege</label><select name="Scholarship_id" class="form-select form-select-lg bg-light"><option value="">None (Regular Fee Tier)</option><option value="1">Merit Scholarship (50% Drop)</option><option value="2">Need-Based Grant (30% Drop)</option><option value="3">Sports Scholarship (25% Drop)</option><option value="4">Full Scholarship (100% Waiver)</option></select></div>
        <div class="col-md-6"><label class="form-label fw-semibold text-secondary">Gender</label><select name="Gender" class="form-select form-select-lg bg-light" required><option value="Male">Male</option><option value="Female">Female</option></select></div>
        
        <div class="col-12 mt-4"><button type="submit" class="btn btn-primary btn-lg fw-bold px-5">Process System Enrollment</button></div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.querySelector('select[name="Class_id"]').addEventListener('change', function() {
    const semesterId = parseInt(this.value);
    const sectionA = ((semesterId - 1) * 2) + 1;
    const sectionB = (semesterId * 2);
    document.getElementById('section_selector').innerHTML = `
        <option value="${sectionA}">Section A</option><option value="${sectionB}">Section B</option>
    `;
});
document.querySelector('select[name="Class_id"]').dispatchEvent(new Event('change'));
</script>
@endsection