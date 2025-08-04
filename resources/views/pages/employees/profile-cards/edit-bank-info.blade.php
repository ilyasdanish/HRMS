
<!-- Edit Bank -->
<div class="modal fade" id="edit_bank">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Bank Details</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>
            <form method="POST" action="{{ route('employee.update.bank', [$currentEmployee->id]) }}">
                @csrf
                @method('PUT')
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="bank_id" class="form-label">Bank Details <span class="text-danger"> *</span></label>
                                <div class="selectBoxDropdown"
                                     data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                                     data-bs-ajax-method="GET">
                                    @include('partials.selectbox', ['values' => $banks, 'select_name' => 'bank_id', 'selected_value' => $currentEmployee->bank_id])
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_account_number" class="form-label">Bank account No <span
                                        class="text-danger"> *</span></label>
                                <input type="text" name="account_number" id="field_account_number"
                                       value="{{ $currentEmployee->account_number ??  old('account_number') }}"
                                       placeholder="Account number " class="form-control  "
                                       aria-describedby="emailHelp" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_iban_num" class="form-label">IFSC Code/IBAN <span
                                        class="text-danger"> *</span></label>
                                <input type="text" name="iban_num" id="field_iban_num"
                                       value="{{ $currentEmployee->iban_num ??  old('iban_num') }}"
                                       placeholder="AE460090000000123456789" class="form-control  "
                                       aria-describedby="emailHelp" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_branch_address" class="form-label">Branch Address <span
                                        class="text-danger"> *</span></label>
                                <input type="text" name="branch_address" id="field_branch_address"
                                       value="{{ $currentEmployee->branch_address ??  old('branch_address') }}"
                                       placeholder="Branch address " class="form-control"
                                       aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_branch_address" class="form-label">SWIFT/BIC <span
                                        class="text-danger"> *</span></label>
                                <input type="text" name="swift_code" id="field_swift_code"
                                       value="{{ $currentEmployee->swift_code ??  old('swift_code') }}"
                                       placeholder="ADINAEAAXXX" class="form-control"
                                       aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Edit Bank -->
