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

