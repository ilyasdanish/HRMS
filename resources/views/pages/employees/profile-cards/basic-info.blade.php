<div class="basic-info">
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Phone
        </div>
        <div class="col-8">{{ $currentEmployee->phone ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Personal Email
        </div>
        <div class="col-8">{{ $currentEmployee->email ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Birdthday
        </div>
        <div class="col-8">{{ date('jS M Y', strtotime($currentEmployee->date_of_birth)) }}</div>
    </div>
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Home Address
        </div>
        <div class="col-8">{{ $currentEmployee->home_address ?? 'N/A'  }}</div>
    </div>
    <div class="row align-items-center mb-3">
        <div class="col-4 fw-semibold">
            Current Address
        </div>
        <div class="col-8">{{ $currentEmployee->current_address ?? 'N/A' }}</div>
    </div>
</div>
