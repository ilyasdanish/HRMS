<div class="card mb-5">
    <div class="card-body">
        <div id="steps-container" class="steps-container"></div>
    </div>
</div>
<input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
<div class="section card-section" style="display: none;" data-title="Injury Details">
    <h5 class="text-primary fs-16">Injury/illness Details</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="employee_id" class="form-label">Select name of injured worker <span class="text-danger"> *</span></label>
                <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" placeholder="Select an employee" required>
                    <option value="">All</option>
                    @foreach( $employees as $employee )
                        <option
                            value="{{ $employee->id }}"
                            {{ old('employee_id', $row->employee_id ?? '') ==  $employee->id ? 'selected' : ''}}
                        >
                            {{ $employee->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="type" class="form-label">Type <span class="text-danger"> *</span></label>
                <select name="type" class="form-select select2 basic-select2" id="type" placeholder="Select from list" required>
                    <option value="">All</option>
                    @foreach( $incidentTypes as $incidentType )
                        <option
                            value="{{ $incidentType }}"
                            {{ old('type', $row->type ?? '') ==  $incidentType ? 'selected' : ''}}
                        >
                            {{ $incidentType }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="incident_date" class="form-label">Date of incident/illness <span class="text-danger"> *</span></label>
                <div class="position-relative">
                    <input name="incident_date" id="incident_date" type="date" value="{{ old('incident_date', $row->incident_date ?? '')}}" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="incident_time" class="form-label">Time of injury/illness <span class="text-danger"> *</span></label>
                <div class="position-relative d-flex justify-content-between align-items-center" style="gap: 10px;">
                    <input name="incident_time" id="incident_time" type="time" value="{{ old('incident_time', $row->incident_time ?? '')}}" class="form-control datetimepicker" required>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="mb-3">
                <label for="description" class="form-label">Nature of injury/illness</label>
                <div class="position-relative">
                    <textarea name="description" id="description" placeholder="Edit text..." class="form-control">{{ old('description', $row->description ?? '')}}</textarea>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="mb-3">
                <p  class="form-label">Body Location of injury/illness</p>
                <div class="position-relative">
                    <img src="{{ Vite::image('body-img.png') }}" class="mb-2">
                </div>
                <a href="#" class="btn btn-primary-soft me-3"><i class="fa fa-download"></i> Download File</a>
                <label for="upload" class="btn btn-primary-soft"><i class="fa fa-upload"></i> Upload
                    <input name="attachments[]" multiple id="upload" type="file" class="sr-only" >
                </label>
            </div>
        </div>
        <div class="col-md-12">
            <div class="mb-3">
                <label for="location" class="form-label">Where did the injuly/illness occur? (please provide specific location)</label>
                <div class="position-relative">
                    <textarea name="location" id="location" class="form-control">{{ old('location', $row->location ?? '')}}</textarea>
                </div>
            </div>
        </div>
{{--        <div class="col-md-6">--}}
{{--            <div class="mb-3">--}}
{{--                <label for="injured_body" class="form-label">Injured body part (if applicable)</label>--}}
{{--                <div class="position-relative">--}}
{{--                    <textarea name="injured_body" id="injured_body" class="form-control">{{ old('injured_body', $row->injured_body ?? '')}}</textarea>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div class="col-md-12">
            <div class="mb-3">
                <label for="injury_description" class="form-label">Please explain in your own words how this injury/illness occurred</label>
                <div class="position-relative">
                    <textarea name="injury_description" id="injury_description" class="form-control">{{ old('injury_description', $row->injury_description ?? '')}}</textarea>
                </div>
            </div>
        </div>
    </div>

</div>
<div class="section card-section" style="display: none;" data-title="Witnesses">
    <h5 class="text-primary fs-16">Witnesses</h5>
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <p  class="form-label">Were there any Witnesses to the injury/illness?</p>
                @foreach([1 => 'Yes', 0 => 'No'] as $value => $label)
                    <div class="form-check form-check-inline">
                        <input
                            name="is_witnesses"
                            class="form-check-input"
                            type="radio"
                            id="isWitnessesCheckbox{{ $value }}"
                            value="{{ $value }}"
                            {{ old('is_witnesses', $row->is_witnesses ?? '') == $value ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="isWitnessesCheckbox{{ $value }}">{{ $label }}</label>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-12">
            <div class="mb-3">
                <label for="witness_id" class="form-label">Select witness?</label>
                <select name="witness_id[]" class="form-select select2 basic-select2" multiple id="witness_id" placeholder="Select a witness" required>
                    <option value="">All</option>
                    @foreach( $employees as $employee )
                        <option
                            value="{{ $employee->id }}"
                            {{ in_array($employee->id, isset($row) && $row->witness->isNotEmpty() ? $row->witness->pluck('id')->toArray() : []) ? 'selected' : ''}}
                        >
                            {{ $employee->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

</div>
<div class="section card-section" style="display: none;" data-title="Follow up">
    <h5 class="text-primary fs-16">Follow up</h5>
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <p  class="form-label">Was the injury/illness reported to the worker supervisor?</p>
                @foreach([1 => 'Yes', 0 => 'No'] as $value => $label)
                    <div class="form-check form-check-inline">
                        <input
                            name="is_reported_supervisor"
                            class="form-check-input"
                            type="radio"
                            id="isReportedSupervisorCheckbox{{ $value }}"
                            value="{{ $value }}"
                            {{ old('is_reported_supervisor', $row->is_reported_supervisor ?? '') == $value ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="isReportedSupervisorCheckbox{{ $value }}">{{ $label }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-12">
            <div class="mb-3">
                <label for="treatment" class="form-label">Was any treatment provided?</label>
                <div class="position-relative">
                    @foreach([1 => 'Yes', 0 => 'No'] as $value => $label)
                        <div class="form-check form-check-inline">
                            <input
                                name="treatment"
                                class="form-check-input"
                                type="radio"
                                id="treatmentCheckbox{{ $value }}"
                                value="{{ $value }}"
                                {{ old('treatment', $row->treatment ?? '') == $value ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="treatmentCheckbox{{ $value }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="mb-3">
                <label for="treatment_description" class="form-label">Please provide details</label>
                <div class="position-relative">
                    <textarea name="treatment_description" id="treatment_description" class="form-control">{{ old('treatment_description', $row->treatment_description ?? '')}}</textarea>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="mb-3">
                <label for="is_return_work" class="form-label">Did the injured worker return to work following the injury?</label>
                <div class="position-relative">
                    @foreach([1 => 'Yes', 0 => 'No'] as $value => $label)
                        <div class="form-check form-check-inline">
                            <input
                                name="is_return_work"
                                class="form-check-input"
                                type="radio"
                                id="isReturnWorkCheckbox{{ $value }}"
                                value="{{ $value }}"
                                {{ old('is_return_work', $row->is_return_work ?? '') == $value ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="isReturnWorkCheckbox{{ $value }}">{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="mb-3">
                <label for="return_work_description" class="form-label">Please provide details</label>
                <div class="position-relative">
                    <textarea name="return_work_description" id="return_work_description" class="form-control">{{ old('return_work_description', $row->return_work_description ?? '')}}</textarea>
                </div>
            </div>
        </div>
        <h5 class="text-primary fs-16">Any additional details to upload?</h5>
        <div class="col-md-12">
            <div class="mb-3">
                <label for="attachments" class="form-label">Upload Files</label>
                <input name="attachments[]" multiple id="attachments" type="file" class="form-control" >
                <div class="files">
                    @if(isset($row->attachments))
                        @foreach($row->attachments as $attachment)
                            @php
                                $filetypeParts = explode('/', $attachment->filetype);
                                $extension = strtolower(end($filetypeParts));
                                $fileData = $fileTypes[$extension] ?? $fileTypes['default'];
                            @endphp
                            <div class="file-item">
                                <div class="alert {{ $fileData['color'] }} alert-dismissible fade show mt-3" role="alert">
                                    <i class="fa fa-xl {{ $fileData['icon'] }}"></i>
                                    <a href="{{ Storage::url($attachment->path) }}" target="_blank">{{ $attachment->filename }}</a>
                                    <a class="btn-close remove-file" data-bs-url="{{ $routeDeleteAttachment }}"  data-bs-id="{{ $attachment->id }}" aria-label="Close"></a>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
