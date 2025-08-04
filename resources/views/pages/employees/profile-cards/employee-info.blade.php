<div class="profile-employee-info p-4">
    <div class="row align-items-center mb-3">
        <div class="col-4 fw-semibold">
            Employment ID
        </div>
        <div class="col-8">{{ $currentEmployee->employment_id ?? 'EMP-0000' }}</div>
    </div>
    <div class="row align-items-center mb-2">
        <div class="col-4 fw-semibold">
            Position
        </div>
        <div class="col-8">{{ $currentEmployee->position->name ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-2">
        <div class="col-4 fw-semibold">
            Department
        </div>
        <div class="col-8">{{ $currentEmployee->department->name ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-2">
        <div class="col-4 fw-semibold">
            Company Email
        </div>
        <div class="col-8">{{ $currentEmployee->company_email ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-2">
        <div class="col-4 fw-semibold">
            Date of Joining
        </div>
        <div class="col-8">{{ date('jS M Y', strtotime($currentEmployee->joining_date)) ?? 'N/A'  }}</div>
    </div>
    <div class="row align-items-center mb-2">
        <div class="col-4 fw-semibold">
            Probation Period
        </div>
        <div class="col-8">{{ $currentEmployee->probation_period ?? '6' }} {{ $currentEmployee->probation_period == 1 ? 'Month' : "Months" }}</div>
    </div>
    @if( $currentEmployee && !empty($currentEmployee->report_to) )
        <div class="row align-items-center mb-2">
            <div class="col-4 fw-semibold">
                Reporting Manager
            </div>
            <div class="col-8">{{ $currentEmployee->reportEmployee->full_name ?? '' }}</div>
        </div>
    @endif

</div>
