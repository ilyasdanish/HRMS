<div class="row">
    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">Policy Name</label>
            <input type="text" name="name" id="name" value="{{ old('name',  $row->name ?? '') }}" placeholder="Policy name" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Policy For</label>
            <select name="employee_id[]" class="form-select select2 basic-select2" id="employee_id12" multiple>
                <option value="">All</option>
                @foreach( $employees as $employee )
                    <option
                        value="{{ $employee->id }}"
                        data-department="{{ $employee->department_id ?? '' }}"
                        data-position="{{ $employee->position_id ?? '' }}"
                        {{ in_array($employee->id, isset($row) && $row->employees ? $row->employees->pluck('id')->toArray() : []) ?  'selected' : ''}}
                    >
                        {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="department_id" class="form-label">Specific Department?</label>
            <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                 data-bs-ajax-method="GET">
                @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'department_id', 'multiple' => true, 'selected_value' => isset($row) && $row->departments ? $row->departments->pluck('id')->toArray() : []])
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="region_id" class="form-label">Specific Region?</label>
            <div class="selectBoxDropdown">
                @include('partials.selectbox', ['values' => $groupedRegions, 'select_name' => 'region_id', 'multiple' => true, 'selected_value' => isset($row) && $row->regions ? $row->regions->pluck('id')->toArray() : []])
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="position_id" class="form-label">Specific Designation?</label>
            <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                 data-bs-ajax-method="GET">
                @include('partials.selectbox', ['values' => $groupedPositions, 'select_name' => 'position_id', 'multiple' => true, 'selected_value' => isset($row) && $row->positions ? $row->positions->pluck('id')->toArray() : []])
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="attachments" class="form-label">Upload</label>
            <div class="position-relative">
                <input name="attachments[]" id="attachments" type="file" class="form-control" multiple>
            </div>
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
                                <a href="{{ URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]) }}" target="_blank">{{ $attachment->filename }}</a>
                                <a class="btn-close remove-file" data-bs-url="{{ $routeDeleteAttachment }}"  data-bs-id="{{ $attachment->id }}" aria-label="Close"></a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
