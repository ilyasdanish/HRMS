@php
    $sectionTitle ='Pay & Compensation Details';
@endphp
<fieldset class="card mt-4" style="display: none;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="text-primary mb-0 fs-16">{{ $sectionTitle }}</h5>
        <div class="employee-form-buttons">
            <button type="button" class="btn btn-primary btn-next float-end">Next</button>
            @if( $isUpdate )
                <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="3">
                    Update & Next
                </button>
            @endif
            <button type="button" class="me-2 btn btn-previous float-end btn-primary-soft">Back</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-5 show_hide_field" data-field="shift_id">
                <div class="mb-3">
                    <label for="field_shift_id" class="form-label">Working Shift<span class="text-danger required-star"> *</span></label>
                    <select name="shift_id" id="field_shift_id" class="form-select"
                            >
                        @foreach( $shifts as $shift)
                            <option
                                value="{{ $shift->id }}" {{ $shift->id == old('shift_id', $row->shift_id ?? '') ? 'selected' : ''}}>{{ $shift->name }}</option>
                        @endforeach
                    </select>

                </div>
            </div>
            <div class="col-md-5 show_hide_field" data-field="working_days">
                <div class="mb-3">
                    <label for="field_working_days" class="form-label">Working Days<span class="text-danger required-star"> *</span></label>
                    <select name="working_days[]" id="field_working_days" class="form-select required-field select2 basic-select2" multiple >
                        @php
                            $days = [
                                0 => 'Sunday',
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday',
                            ];
                            $selectedDays = old('working_days', json_decode($row->working_days ?? '[]', true));
                        @endphp

                        @foreach($days as $key => $day)
                            <option value="{{ $key }}" {{ in_array($key, $selectedDays) ? 'selected' : '' }}>
                                {{ $day }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 text-center show_hide_field" data-field="overtime_calculated">
                <div class="mb-3">
                    <label for="field_overtime_calculated" class="form-label">Calculate Overtime? <span class="text-danger required-star"> *</span></label>
                    <div class="toggle-status">
                        <input type="checkbox"
                               name="overtime_calculated"
                               id="overtime_calculated"
                               data-height="35"
                               {{ isset($row) && old('overtime_calculated',  $row->overtime_calculated ?? '') ? 'checked' : '' }}
                               data-width="50"
                               data-toggle="toggle"
                               data-onvalue="1"
                               data-offvalue="0"
                               data-onlabel="Yes"
                               data-offlabel="No"
                               data-onstyle="success"
                               data-offstyle="danger"
                               data-size="sm"
                        />
                    </div>

                </div>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-md-6 mb-3 show_hide_field" data-field="gross_salary">
                <label for="field_gross_salary" class="col-form-label ps-0 label_gross_salary">
                    Gross salary

                    <span class="text-danger required-star">*</span>
                </label>
                <input type="number" name="gross_salary" id="field_gross_salary" min="0" step="0.01"
                       value="{{ $row->gross_salary ??  old('gross_salary') }}" placeholder="Gross salary "
                       class="form-control  gross_salary calculate-salary" aria-describedby="emailHelp"
                       autocomplete="off">
            </div>
            <div class="order-5 order-md-1 col-md-6 mb-3 show_hide_field" data-field="paid_currency">
                <label for="paid_currency" class="col-sm-3 col-form-label ps-0">Currency?</label>
                <select name="paid_currency" id="paid_currency" class="form-select">
                    @foreach( $currencies as $key => $pCurrency )
                        <option value="{{ $key }}" {{ old('paid_currency', $row->paid_currency ?? '') == $key ? 'selected' : '' }}> {{ $pCurrency }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="row mb-2">

            <div class="order-2 col mb-3 show_hide_field" data-field="basic_salary">
                <label for="field_basic_salary" class="col-form-label ps-0 label_basic_salary">
                    Basic salary

                    <span class="text-danger required-star">*</span>
                </label>
                <input type="number" name="basic_salary" id="field_basic_salary" min="0" step="0.01"
                       value="{{ old('basic_salary', $row->basic_salary ??  '') }}" placeholder="Basic salary "
                       class="form-control  basic_salary calculate-salary"
                       aria-describedby="emailHelp" autocomplete="off" readonly>
            </div>
            <div class="order-3 col mb-3 show_hide_field" data-field="housing_allowance">
                <label for="field_housing_allowance" class="col-form-label ps-0 label_housing_allowance">
                    Housing allowance

                    <span class="text-danger required-star">*</span>
                </label>
                <input type="number" name="housing_allowance" id="field_housing_allowance" min="0" step="0.01"
                       value="{{ old('housing_allowance', $row->housing_allowance ??  '') }}"
                       placeholder="Housing allowance "
                       class="form-control  housing_allowance calculate-salary"
                       aria-describedby="emailHelp" autocomplete="off">
            </div>
            <div class="order-4 col mb-3 show_hide_field" data-field="transport_allowance">
                <label for="field_transport_allowance" class="col-form-label ps-0 label_transport_allowance">
                    Transport allowance
                    <span class="text-danger required-star">*</span>
                </label>
                <input type="number" name="transport_allowance" id="field_transport_allowance" min="0" step="0.01"
                       value="{{ old('transport_allowance', $row->transport_allowance ??  '') }}"
                       placeholder="Transport allowance"
                       class="form-control transport_allowance calculate-salary" aria-describedby="emailHelp"
                       autocomplete="off">
            </div>
            <div class="order-4 col mb-3 show_hide_field" data-field="other_allowance">
                <label for="field_other_allowance" class="col-form-label ps-0 label_other_allowance">
                    Other allowance
                    <span class="text-danger required-star">*</span>
                </label>
                <input type="number" name="other_allowance" id="field_other_allowance" min="0" step="0.01"
                       value="{{ old('other_allowance', $row->other_allowance ??  '') }}"
                       placeholder="Other allowance, if any "
                       class="form-control other_allowance calculate-salary" aria-describedby="emailHelp"
                       autocomplete="off">
            </div>
        </div>
        <div class="row mb-2 show_hide_field" data-field="superannuation_rate">
            <h5 class="mb-3 text-primary fs-16">Compensations (specific per region)</h5>
            <div class="col-md-6 mb-3">
                <label for="superannuation_rate" class="col-form-label ps-0 label_superannuation_rate">
                    Superannuation Rate <span class="text-danger required-star">*</span>
                </label>
                <input type="number" name="superannuation_rate" id="superannuation_rate" min="0" step="0.01"
                       value="{{ old('superannuation_rate', $row->superannuation_rate ??  '') }}"
                       placeholder="Edit text..."
                       class="form-control" aria-describedby="emailHelp"
                       autocomplete="off">
            </div>
        </div>
        <div class="row">
            <h5 class="mb-3 text-primary fs-16">Bank Details</h5>
            <div class="col-md-6 mb-3 show_hide_field" data-field="bank_id">
                <label for="bank_id" class="col-form-label ps-0 label_bank_name">
                    Bank name <span class="text-danger required-star">*</span>

                </label>
                <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                     data-bs-ajax-method="GET">
                    <select name="bank_id" class="form-select select2" id="bank_id">
                    </select>
                </div>
                <input type="text" name="custom_bank_name" id="custom_bank_name" class="form-control" placeholder="Enter bank name manually" style="display: none;">
            </div>
            <div class="col-md-6 mb-3 show_hide_field" data-field="account_number">
                <label for="account_number" class="col-form-label ps-0 label_account_number">
                    Account number <span class="text-danger required-star">*</span>

                </label>
                <input type="text" name="account_number" id="field_account_number"
                       value="{{ $row->account_number ??  old('account_number') }}"
                       placeholder="Account number " class="form-control  " aria-describedby="emailHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-6 mb-3 show_hide_field" data-field="branch_address">
                <label for="branch_address" class="col-form-label ps-0 label_branch_address">
                    Branch address <span class="text-danger required-star">*</span>

                </label>
                <input type="text" name="branch_address" id="field_branch_address"
                       value="{{ $row->branch_address ??  old('branch_address') }}"
                       placeholder="Branch address " class="form-control  " aria-describedby="emailHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-4 mb-3 show_hide_field" data-field="iban_num">
                <label for="field_iban_num" class="col-form-label ps-0 label_iban_num">
                    IBAN <span class="text-danger required-star">*</span>

                </label>
                <input type="text" name="iban_num" id="field_iban_num"
                       value="{{ $row->iban_num ??  old('iban_num') }}" placeholder="AE460090000000123456789"
                       class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
            <div class="col-md-2 mb-3 show_hide_field" data-field="swift_code">
                <label for="field_swift_code" class="col-form-label ps-0 label_iban_num">
                    SWIFT/BIC <span class="text-danger required-star">*</span>
                </label>
                <input type="text" name="swift_code" id="field_iban_num"
                       value="{{ $row->swift_code ??  old('swift_code') }}" placeholder="ADINAEAAXXX"
                       class="form-control  " aria-describedby="swift_codeHelp" autocomplete="off">
            </div>
        </div>
    </div>
    <div class="f1-buttons card-footer clearfix">
        <h5 class="float-start mt-2 text-primary fs-16">
            {{ $sectionTitle }}
        </h5>
        <button type="button" class="btn btn-primary btn-next float-end text-white">Next</button>
        @if( $isUpdate )
            <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="3">
                Update & Next
            </button>
        @endif
        <button type="button" class="me-2 btn btn-previous float-end btn-primary-soft">Back</button>
    </div>
</fieldset>
