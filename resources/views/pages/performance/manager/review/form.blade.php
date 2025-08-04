<input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
<div class="row">
    <div class="col-md-12">
        <h3 class="text-primary fs-16 fw-semibold">Employee Information</h3>
        <div class="mb-3">
            <label class="form-label">Employee <span class="text-danger required-star"> *</span></label>
            <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" required>
                <option value="">All</option>
                @foreach( $employees as $employee )
                    @if( !$isAdmin && $employee->region_id !== $currentRegion) @continue @endif
                    <option value="{{ $employee->id }}" data-report-to="{{ $employee->meta_fields['report_to'] ?? '' }}" {{ old('employee_id', $row->employee_id ?? '') ==  $employee->id ? 'selected' : ''}}>
                        {{ $employee->employment_id }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <h3 class="text-primary fs-16 fw-semibold">Review Information</h3>
        <div class="mb-3">
            <label class="form-label">Review Type <span class="text-danger required-star"> *</span></label>
            <select name="type" class="form-select select2 basic-select2" id="type" required>
                <option value="">All</option>
                @foreach( $types as $key => $type )
                    <option value="{{ $key }}" {{ old('type', $row->type ?? '') ==  $key ? 'selected' : ''}}>
                       {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="start_date" class="form-label">Review Process Start <span class="text-danger required-star"> *</span></label>
            <input type="date" name="start_date" id="start_date" value="{{ old('start_date',  $row->start_date ?? '') }}" placeholder="mm/dd/yyyy" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="end_date" class="form-label">Review Process End <span class="text-danger required-star"> *</span></label>
            <input type="date" name="end_date" id="end_date" value="{{ old('end_date',  $row->end_date ?? '') }}" placeholder="mm/dd/yyyy" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
    <div class="col-md-12">
        <h3 class="text-primary fs-16 fw-semibold">Reviewers</h3>
        <div class="mb-3">
            <label class="form-label">Manager Assessment (employee's direct manager) <span class="text-danger required-star"> *</span></label>
            <select name="manager_id" class="form-select select2 basic-select2" id="manager_id" placeholder="Select manager..." required>
                <option value="">All</option>
                @foreach( $employees as $employee )
                    <option value="{{ $employee->id }}" {{ old('manager_id', $row->manager_id ?? '') ==  $employee->id ? 'selected' : ''}}>
                        {{ $employee->employment_id }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">Peer Feedback (2-3 colleagues at similar level) <span class="text-danger required-star"> *</span></label>
            <select name="peer_ids[]" class="form-select select2 basic-select2" id="peer_ids" placeholder="Select employees..." required multiple>
                <option value="">Select employees...</option>
                @foreach( $employees as $employee )
                    @if( !$isAdmin && $employee->region_id !== $currentRegion) @continue @endif
                    <option value="{{ $employee->id }}">
                        {{ $employee->employment_id }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">Direct Reports Feedback (Employees who report directly to the person being reviewed)</label>
            <select name="direct_report_ids[]" class="form-select select2 basic-select2" id="direct_report_ids" placeholder="Select employees..."  multiple>
                <option value="">Select employees...</option>
                @foreach( $employees as $employee )
                    @if( !$isAdmin && $employee->region_id !== $currentRegion) @continue @endif
                    <option value="{{ $employee->id }}">
                        {{ $employee->employment_id }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">Internal Customer Feedback (other departments/teams the employee works with) <span class="text-danger required-star"> *</span></label>
            <select name="internal_customer_ids[]" class="form-select select2 basic-select2" id="internal_customer_ids" placeholder="Select employees..." required multiple>
                <option value="">Select employees...</option>
                @foreach( $employees as $employee )
                    @if( !$isAdmin && $employee->region_id !== $currentRegion) @continue @endif
                    <option value="{{ $employee->id }}" >
                        {{ $employee->employment_id }} - {{ $employee->full_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

</div>
