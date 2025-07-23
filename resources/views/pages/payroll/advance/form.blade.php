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
    @if( empty(!(($isAdmin === true || auth()->user()->can('payroll-salary-advance-list-other') === true)) ))
        @can( 'payroll-salary-advance-create-other' )
            <div class="col-md-12">
                <div class="mb-3">
                    <label class="form-label">Apply For</label>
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
    @endif

    <div class="col-md-12">
        <div class="mb-3">
            <label for="notes" class="form-label">Reason</label>
            <textarea name="notes" id="notes" class="form-control" rows="3" required>{{ old('notes', $row->notes ?? '') }}</textarea>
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
