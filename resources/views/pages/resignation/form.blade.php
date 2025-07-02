<input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
<div class="row">
    @if( empty($isSelf ))
        @can( $permissionOtherCreate )
            <div class="col-md-12">
                <div class="mb-3">
                    <label class="form-label">Resignation For</label>
                    <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" required>
                        <option value="">All</option>
                        @foreach( $employees as $employee )
                            <option value="{{ $employee->id }}" {{ old('employee_id', $row->employee_id ?? '') ==  $employee->id ? 'selected' : ''}}>
                                {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endcan
        <div class="col-md-6">
            <div class="mb-3">
                <label for="resignation_date" class="form-label">Resignation Date</label>
                <input name="resignation_date" id="resignation_date" type="date" value="{{ old('resignation_date', $row->resignation_date ?? '') }}" class="form-control" required>
            </div>
        </div>
    @endif
    <div class="col-md-6">
        <div class="mb-3">
            <label for="notice_date" class="form-label">Notice Date</label>
            <input name="notice_date" id="notice_date" type="date" value="{{ old('notice_date', $row->notice_date ?? date('Y-m-d')) }}" class="form-control" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <textarea name="reason" id="reason" class="form-control" rows="3" required>{{ old('reason', $row->reason ?? '') }}</textarea>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="attachments" class="form-label">Upload</label>
            <input name="attachments[]" id="attachments" type="file" class="form-control" multiple>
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
                                <a class="btn-close remove-file" data-bs-id="{{ $attachment->id }}" aria-label="Close"></a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    @if( $canApprove )
        <div class="col-md-6">
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <div class="position-relative toggle-status">
                    <input type="checkbox"
                           {{ (isset($row->status) && $row->status) || !isset($row) ? "checked" : "" }}
                           name="status"
                           id="status"
                           data-height="35"
                           data-width="90"
                           data-toggle="toggle"
                           data-onvalue="1"
                           data-offvalue="0"
                           data-onlabel="Approved"
                           data-offlabel="Pending"
                           data-onstyle="success"
                           data-offstyle="danger"
                           data-size="sm"
                    />
                </div>
            </div>
        </div>
    @endif
</div>
