@php
    $sectionTitle ='Employment Details';
@endphp
<fieldset class="card mt-4" style="display: none;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="text-primary mb-0 fs-16">{{ $sectionTitle }}</h5>
        <div class="employee-form-buttons">
            <button type="button" class="btn btn-primary btn-next float-end">Next</button>
            @if( $isUpdate )
                <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="2">
                    Update & Next
                </button>
            @endif
            <button type="button" class="me-2 btn btn-previous float-end btn-primary-soft">Back</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 show_hide_field" data-field="position_id"  >
                <div class="mb-3">
                    <label for="position_id" class="form-label">Position/Designation<span class="text-danger required-star"> *</span></label>
                    <div class="selectBoxDropdown">
                        @include('partials.selectbox', ['values' => $groupedPositions, 'select_name' => 'position_id'])
                    </div>
                </div>
            </div>
            <div class="col-md-6" >
                <div class="mb-3">
                    <label for="region_id" class="form-label">Employer (Office)<span class="text-danger required-star"> *</span></label>
                    @if( $isUpdate )
                        <select class="form-select select2 basic-select2" id="region_id" name="region_id" placeholder="Choose office">
                            <option value="">Select as option</option>
                            @foreach ( $regions as $region )
                                <option
                                    value="{{ $region->id }}" {{ $region->id == old('region_id', $row->region_id ?? $currentRegion ?? '') ? 'selected' : ''}}>
                                    {{ $region->name }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="d-flex gap-3">
                            <input type="text" disabled readonly class="form-control" id="region_value" value="{{ $row->region?->name ?? '' }}">
                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#regionModal"
                            >
                                Change
                            </button>
                        </div>

                    @endif
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="location"  >
                <div class="mb-3">
                    <label for="field_location" class="form-label">Location<span class="text-danger required-star"> *</span></label>
                    <input type="text" name="location" id="field_location" value="{{ old('location', $row->location ?? '') }}"
                           placeholder="Edit text" class="form-control">
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="duty_type_id"  >
                <div class="mb-3">
                    <label for="duty_type" class="form-label">Employment Type<span class="text-danger required-star"> *</span></label>
                    <select name="duty_type_id" id="duty_type" class="form-select">
                        @foreach( $dutyTypes as $key => $dType )
                            <option
                                value="{{ $key }}" {{ old('duty_type_id', $row->duty_type_id ?? '') == $key ? 'selected' : '' }}> {{ $dType }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 show-hide-contractual" data-field="contract_start_date"   style="display: none;">
                <div class="mb-3">
                    <label for="field_contract_start_date" class="form-label">Contract Start Date<span class="text-danger required-star"> *</span></label>
                    <input type="date" name="contract_start_date" id="field_contract_start_date"
                           value="{{ old('contract_start_date', $row->contract_start_date ??  '') }}"
                           placeholder="mm/dd/yyyy" class="form-control  contractual"
                           aria-describedby="emailHelp" autocomplete="off">

                </div>
            </div>
            <div class="col-md-6 show-hide-contractual" data-field="contract_end_date"   style="display: none;">
                <div class="mb-3">
                    <label for="field_contract_end_date" class="form-label">Contract End Date<span class="text-danger required-star"> *</span></label>
                    <input type="date" name="contract_end_date" id="field_contract_end_date"
                           value="{{ old('contract_end_date', $row->contract_end_date ??  '') }}"
                           placeholder="mm/dd/yyyy" class="form-control  contractual"
                           aria-describedby="emailHelp" autocomplete="off">

                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="report_to"  >
                <div class="mb-3">
                    <label for="report_to" class="form-label">Report To<span class="text-danger required-star"> *</span></label>
                    <select class="form-select select2 basic-select2 " id="report_to" name="report_to">
                        <option value="">Select an option</option>
                        @foreach( $employees as $employee )
                            <option value="{{ $employee->id }}" {{ old('report_to', $row->report_to ??  '') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="department_id"  >
                <div class="mb-3">
                    <label for="department_id" class="form-label">Department<span class="text-danger required-star"> *</span></label>
                    <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                         data-bs-ajax-method="GET">
                        @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'department_id'])
                    </div>

                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="roles"  >
                <div class="mb-3">
                    <label for="role" class="form-label">User Role<span class="text-danger required-star"> *</span></label>
                    <select id="role" name="roles[]" class="form-select select2 basic-select2" multiple="multiple">
                        <option value="">Select an option</option>
                        @foreach( $roles as  $value => $label )
                            <option value="{{ $value }}" {{ in_array($value, old('roles', $userRole ??  [])) ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="probation_period"  >
                <div class="mb-3">
                    <label for="field_probation_period" class="form-label">Probation Period<span class="text-danger required-star"> *</span></label>
                    <select name="probation_period" id="field_probation_period" class="form-select">
                        @foreach (range(1, 6) as $month)
                            <option
                                value="{{ $month }}" {{ $month == old('probation_period', $row->probation_period ?? '6') ? 'selected' : ''}}>{{ $month }} {{ $month == 1 ? 'Month' : 'Months' }}</option>
                        @endforeach
                    </select>

                </div>
            </div>


            <div class="col-md-6 show_hide_field" data-field="company_email"  >
                <div class="mb-3">
                    <label for="field_company_email" class="form-label">Company Email<span class="text-danger required-star"> *</span></label>
                    <input type="email" name="company_email" id="field_company_email" value="{{ old('company_email', $row->company_email ?? '') }}"
                           placeholder="Company email" class="form-control">
                </div>
            </div>

            <div class="col-md-12 show_hide_field" data-field="company_phone_number"  >
                <div class="mb-3">
                    <label for="field_company_phone_number" class="form-label">Company Tel Number<span class="text-danger required-star"> *</span></label>
                    <input type="tel" name="company_phone_number" id="field_company_phone_number" value="{{ old('company_phone_number', $row->company_phone_number ?? '') }}"
                           class="form-control">
                </div>
            </div>

            <div class="col-md-6 show_hide_field" data-field="joining_date"  >
                <div class="mb-3">
                    <label for="field_joining_date" class="form-label">Joining Date<span class="text-danger required-star"> *</span></label>
                    <input type="date" name="joining_date" id="field_joining_date"
                           value="{{ old('joining_date', $row->joining_date ??  '') }}" placeholder="mm/dd/yyyy"
                           class="form-control " aria-describedby="emailHelp" autocomplete="off">
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="hire_date"  >
                <div class="mb-3">
                    <label for="field_hire_date" class="form-label">Hire Date <span class="text-danger required-star"> *</span></label>
                    <input type="date" name="hire_date" id="field_hire_date"
                           value="{{ old('hire_date', $row->hire_date ??  '') }}" placeholder="mm/dd/yyyy"
                           class="form-control" aria-describedby="emailHelp" autocomplete="off">
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="termination_date"  >
                <div class="mb-3">
                    <label for="field_termination_date" class="form-label">Resignation Date <span class="text-danger required-star"> *</span></label>
                    <input type="date" name="termination_date" id="field_termination_date"
                           value="{{ old('termination_date', $row->termination_date ??  '') }}" placeholder="mm/dd/yyyy"
                           class="form-control" aria-describedby="emailHelp" autocomplete="off">
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="resignation_date"  >
                <div class="mb-3">
                    <label for="field_resignation_date" class="form-label">Termination Date <span class="text-danger required-star"> *</span></label>
                    <input type="date" name="resignation_date" id="field_resignation_date"
                           value="{{ old('resignation_date', $row->resignation_date ??  '') }}" placeholder="mm/dd/yyyy"
                           class="form-control" aria-describedby="emailHelp" autocomplete="off">
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="termination_reason"  >
                <div class="mb-3">
                    <label for="termination_reason" class="form-label">Termination Reason <span class="text-danger required-star"> *</span></label>
                    <textarea name="termination_reason" id="termination_reason" rows="3"
                              placeholder="Termination reason" class="form-control  "
                              aria-describedby="emailHelp">{{ old('termination_reason', $row->termination_reason ??  '') }}</textarea>

                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="resignation_reason"  >
                <div class="mb-3">
                    <label for="resignation_reason" class="form-label">Resignation Reason <span class="text-danger required-star"> *</span></label>
                    <textarea name="resignation_reason" id="resignation_reason" rows="3"
                              placeholder="Resignation reason" class="form-control  "
                              aria-describedby="emailHelp">{{ old('resignation_reason', $row->resignation_reason ??  '') }}</textarea>

                </div>
            </div>


            <div class="col-md-12 show_hide_field" data-field="job_description"  >
                <div class="mb-3">
                    <label for="field_job_description" class="form-label">Job Description <span class="text-danger required-star"> *</span></label>
                    <div class="quill-editor" data-name="job_description">{{  old('job_description', $row->job_description ?? '') }}</div>
                </div>
            </div>

            <div class="col-md-12 show_hide_field" data-field="resume"  >
                <div class="profile-upload file-uploader">
                    <div class="mb-2">
                        <h6 class="mb-1">Upload CV</h6>
                        <p class="fs-12 image-status status" data-default-text="File should be below 2 mb">File should be below 2 mb</p>
                    </div>
                    <div class="profile-uploader d-flex align-items-center">
                        <label for="resume" class="drag-upload-btn btn btn-sm btn-primary me-2">
                            Upload
                            <input type="file" name="resume" id="resume" data-max-size="2" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        @if( $row && !empty($row->resume))
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->resume)]) }}" target="_blank"
                               class="btn btn-success-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View Resume">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="f1-buttons card-footer clearfix">
        <h5 class="float-start mt-2 text-primary fs-16">
            {{ $sectionTitle }}
        </h5>
        <button type="button" class="btn btn-primary btn-next float-end text-white">Next</button>
        @if( $isUpdate )
            <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="1">
                Update & Next
            </button>
        @endif
        <button type="button" class="me-2 btn btn-previous float-end btn-primary-soft">Back</button>
    </div>
</fieldset>
