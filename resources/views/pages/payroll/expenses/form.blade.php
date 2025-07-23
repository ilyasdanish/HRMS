
<div class="row">
    <div class="col-md-12 {{ !(($isAdmin === true || auth()->user()->can('expenses-list-other') === true)) ? 'sr-only' : '' }}">
        <div class="mb-3">
            <label class="form-label">Employee Name</label>
            <select name="employee_id" class="form-select select2 basic-select2" id="employee_id_expenses" required>
                <option value="">All</option>
                @foreach( $employees as $employee )
                    <option value="{{ $employee->id }}" data-joinDate="{{ $employee->meta_fields['joining_date'] }}" {{ ($row && $row->employee_id == $employee->id ) || (empty($row) && $currentEmployee->id == $employee->id )  ? "selected" : '' }}>
                        {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="date" class="form-label">Expense Date </label>
            <div class="position-relative">
                <input name="date" id="date" value="{{ $row->date ?? '' }}" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" >
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select select2 basic-select2" id="category_id" required>
                <option value="">All</option>
                @foreach( $expenseCategories as $category )
                    <option
                        value="{{ $category->id }}"
                        {{ $row && $row->category_id == $category->id ? "selected" : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="payment_mode" class="form-label">Payment Mode</label>
            <input type="text" name="payment_mode" id="payment_mode" value="{{ old('payment_mode',  $row->payment_mode ?? '') }}" placeholder="Cash/Company Card/Credit/Debit Card" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount',  $row->amount ?? '') }}" placeholder="Amount" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>

    <div class="col-md-12">
        <div class="mb-3">
            <label for="details" class="form-label">Extra Notes</label>
            <input type="text" name="details" id="details" value="{{ old('details',  $row->details ?? '') }}" placeholder="Any extra details" maxlength="300" class="form-control" aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="attachments" class="form-label">Upload Receipt (If Any)</label>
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
