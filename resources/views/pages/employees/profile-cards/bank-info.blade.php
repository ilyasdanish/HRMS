@if( !empty( $currentEmployee->bank_id ) )
    <div>
        <div class="mb-3">
            <div
                class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                        Bank Name
                    </h6>
                </div>
                <p class="text-dark">{{ $currentEmployee->bank->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="mb-3">
            <div
                class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                        Bank A/C
                    </h6>
                </div>
                <p class="text-dark">{{ $currentEmployee->account_number ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="mb-3">
            <div
                class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                        IFSC Code / IBAN
                    </h6>
                </div>
                <p class="text-dark">{{ $currentEmployee->iban_num ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="mb-3">
            <div
                class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                        SWIFT/BIC
                    </h6>
                </div>
                <p class="text-dark">{{ $currentEmployee->swift_code ?? 'N/A' }}</p>
            </div>
        </div>
        <div>
            <div
                class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                        Branch
                    </h6>
                </div>
                <p class="text-dark">{{ $currentEmployee->branch_address ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
@else
    <p class="d-flex align-items-center justify-content-between">No
        information found.</p>
@endif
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
                                    @include('partials.selectbox', ['values' => $banks, 'select_name' => 'bank_id', 'selected_value' => $currentEmployee->region_id])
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
