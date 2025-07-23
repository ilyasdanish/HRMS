<input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
<div class="row">
    <div class="col-md-12">
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount',  $row->amount ?? '') }}" placeholder="Amount" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="month" class="form-label">Includes In</label>
            <input type="month" name="month" id="month" value="{{ old('month',  $row->month ?? '') }}" placeholder="Apply on Month" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Item For</label>
            <select name="employee_id" class="form-select select2 basic-select2" id="employee_id">
                <option value="">All</option>
                @foreach( $employees as $employee )
                    <option
                        value="{{ $employee->id }}"
                        {{ $employee->id == old('employee_id',  $row->employee_id ?? '') ? 'selected' : ''}} }}
                    >
                        {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" class="form-select select2 basic-select2" id="type">
                <option value="">All</option>
                @foreach( ['Addition', 'Deduction', 'Overtime'] as $type )
                    <option
                        value="{{ $type }}"
                        {{ $type == old('type',  $row->type ?? 'Addition') ? 'selected' : ''}}
                    >
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="reason" class="form-label">Reason</label>
            <input type="text" name="reason" id="reason" value="{{ old('reason',  $row->reason ?? '') }}" placeholder="Any reason" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off">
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
