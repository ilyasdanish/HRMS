@php
    $sectionTitle ='Official Documents';
@endphp
<fieldset class="card mt-4" style="display: none;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="text-primary mb-0 fs-16">{{ $sectionTitle }}</h5>
        <div class="employee-form-buttons">
            <button type="submit" class="btn btn-primary float-end">{{ $isUpdate ? "Update" : "Submit"}}</button>
            <button type="button" class="me-2 btn btn-previous float-end btn-primary-soft">Back</button>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-2 border-bottom ">
            <h5 class="fs-14 text-primary my-2">Passport Details</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="passport_no">
                <label for="passport_no" class="col-form-label">
                    Passport Number<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="passport_no" id="passport_no"
                       value="{{ old('passport_no', $row->passport_no ??  '') }}"
                       placeholder="AG-XXXXXXXX" class="form-control" aria-describedby="passportNumberHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="passport_issue">
                <label for="passport_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="passport_issue" id="passport_issue"
                       value="{{ old('passport_issue', $row->passport_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control" aria-describedby="passportIssueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="passport_expiry">
                <label for="passport_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="passport_expiry" id="passport_expiry"
                       value="{{ old('passport_expiry', $row->passport_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control" aria-describedby="passportExpiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="passport_copy">
                <div class="file-upload">
                    <div class="col-form-label">
                       Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center">
                        <label for="passport_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="passport_copy" id="passport_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        @if( $row && $row->passport_copy )
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->passport_copy)]) }}" target="_blank"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View Passport Copy">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="row mb-2 border-bottom ">
            <h5 class="text-primary mb-0 fs-14">ID Card Details</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="national_id_no">
                <label for="national_id_no" class="col-form-label">
                    Card Number<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="national_id_no" id="national_id_no"
                       value="{{ old('national_id_no', $row->national_id_no ??  '') }}"
                       placeholder="XXX-XXXXXXXX-XXX" class="form-control  " aria-describedby="nidNumberHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="national_id_issue">
                <label for="national_id_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="national_id_issue" id="national_id_issue"
                       value="{{ old('national_id_issue', $row->national_id_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control" aria-describedby="nationalIdIssueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="national_id_expiry">
                <label for="national_id_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="national_id_expiry" id="national_id_expiry"
                       value="{{ old('national_id_expiry', $row->passport_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="nidExpiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="national_id_copy">
                <div class="file-upload">
                    <div class="col-form-label">
                        Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center">
                        <label for="national_id_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="national_id_copy" id="national_id_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        @if( $row && $row->national_id_copy )
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->national_id_copy)]) }}" target="_blank"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View ID Copy">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="row mb-2 border-bottom ">
            <h5 class="text-primary mb-0 fs-14">Visa Details</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="visa_no">
                <label for="visa_no" class="col-form-label">
                    Visa Number<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="visa_no" id="visa_no"
                       value="{{ old('visa_no', $row->visa_no ??  '') }}"
                       placeholder="XXX-XXXXXXXX-XXX" class="form-control  " aria-describedby="visa_noHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="visa_issue">
                <label for="visa_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="visa_issue" id="visa_issue"
                       value="{{ old('visa_issue', $row->visa_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control" aria-describedby="visa_issueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="visa_expiry">
                <label for="visa_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="visa_expiry" id="visa_expiry"
                       value="{{ old('visa_expiry', $row->visa_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="visa_expiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="visa_copy">
                <div class="file-upload">
                    <div class="col-form-label">
                        Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center">
                        <label for="visa_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="visa_copy" id="visa_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        @if( $row && $row->visa_copy )
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->visa_copy)]) }}" target="_blank"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View Visa Copy">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="row mb-2 border-bottom ">
            <h5 class="text-primary mb-0 fs-14">Labour Card</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_card_no">
                <label for="labour_card_no" class="col-form-label">
                    Card Number<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="labour_card_no" id="labour_card_no"
                       value="{{ old('labour_card_no', $row->labour_card_no ??  '') }}"
                       placeholder="XXX-XXXXXXXX-XXX" class="form-control  " aria-describedby="labourCardNumberHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_card_issue">
                <label for="labour_card_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="labour_card_issue" id="labour_card_issue"
                       value="{{ old('labour_card_issue', $row->labour_card_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="labourCardIssueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_card_expiry">
                <label for="labour_card_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="labour_card_expiry" id="labour_card_expiry"
                       value="{{ old('labour_card_expiry', $row->labour_card_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="labourCardExpiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_card_copy">
                <div class="file-upload">
                    <div class="col-form-label">
                        Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center">
                        <label for="labour_card_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="labour_card_copy" id="labour_card_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        @if( $row && $row->labour_card_copy )
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->labour_card_copy)]) }}" target="_blank"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View Copy">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        <div class="row mb-2 border-bottom ">
            <h5 class="text-primary mb-0 fs-14">Labour Contract</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_contract_profession">
                <label for="labour_contract_profession" class="col-form-label">
                    Profession<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="labour_contract_profession" id="labour_contract_profession"
                       value="{{ old('labour_contract_profession', $row->labour_contract_profession ??  '') }}"
                       placeholder="Manager" class="form-control  " aria-describedby="labour_contract_professionHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_contract_issue">
                <label for="labour_contract_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="labour_contract_issue" id="labour_contract_issue"
                       value="{{ old('labour_contract_issue', $row->labour_contract_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="labour_contract_issueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_contract_expiry">
                <label for="labour_contract_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="labour_contract_expiry" id="labour_contract_expiry"
                       value="{{ old('labour_contract_expiry', $row->labour_contract_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="labour_contract_expiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="labour_contract_copy">
                @php
                    $contractCopies = isset($row->labour_contract_old_copies) ? json_decode($row->labour_contract_old_copies, true) : [];
                    if($row && $row->labour_contract_copy && !in_array($row->labour_contract_copy, $contractCopies))
                        $contractCopies = array_merge([$row->labour_contract_copy], $contractCopies)
                @endphp
                <div class="file-upload">
                    <div class="col-form-label">
                        Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center {!! count($contractCopies) > 1 ? 'flex-wrap' : '' !!}">
                        <label for="labour_contract_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="labour_contract_copy" id="labour_contract_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        <div class="copyHistory {!! count($contractCopies) > 1 ? 'mt-2 w-100' : '' !!}">
                            @foreach( $contractCopies as $key => $copy )
                                <div class="copyRow mb-2" id="copy_id_{{ $key }}">
                                    <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($copy)]) }}" target="_blank"
                                       class="btn btn-primary-soft btn-sm me-1"
                                       data-bs-toggle="tooltip"
                                       data-bs-placement="top"
                                       title="View Copy">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @if( $row->labour_contract_copy !== $copy )
                                        <btn
                                            class="btn btn-danger-soft btn-sm me-1 delete_copy"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Delete Copy">
                                            <i class="fa fa-trash"></i>
                                        </btn>
                                    @endif
                                    <span class="text-muted">{{ $row->labour_contract_copy == $copy ? 'Current' : 'Old' }}</span>
                                    <input type="hidden" name="labour_contract_old_copies[{{ $key }}]" value="{{  $copy }}">
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="row mb-2 border-bottom">
            <h5 class="text-primary mb-0 fs-14">Medical Insurance</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="policy_no">
                <label for="policy_no" class="col-form-label">
                    Policy Number<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="policy_no" id="policy_no"
                       value="{{ old('policy_no', $row->policy_no ??  '') }}"
                       placeholder="XXXXXX" class="form-control  " aria-describedby="policy_noHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="policy_issue">
                <label for="policy_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="policy_issue" id="policy_issue"
                       value="{{ old('policy_issue', $row->policy_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="policy_issueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="policy_expiry">
                <label for="policy_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="policy_expiry" id="policy_expiry"
                       value="{{ old('policy_expiry', $row->policy_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="policy_expiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="policy_copy">
                <div class="file-upload">
                    <div class="col-form-label">
                        Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center">
                        <label for="policy_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="policy_copy" id="policy_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        @if( $row && $row->policy_copy )
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->policy_copy)]) }}" target="_blank"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View Insurance Policy">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <div class="row mb-2 border-bottom">
            <h5 class="text-primary mb-0 fs-14">License Details</h5>
            <div class="col-md-3 mb-3 show_hide_field" data-field="license_no">
                <label for="license_no" class="col-form-label">
                    License Number<span class="text-danger required-star"> *</span>
                </label>
                <input type="text" name="license_no" id="license_no"
                       value="{{ old('license_no', $row->license_no ??  '') }}"
                       placeholder="XXXXXX" class="form-control  " aria-describedby="licenseNumberHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="license_issue">
                <label for="license_issue" class="col-form-label">
                    Issue<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="license_issue" id="license_issue"
                       value="{{ old('license_issue', $row->license_issue ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="license_issueHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="license_expiry">
                <label for="license_expiry" class="col-form-label">
                    Expiry<span class="text-danger required-star"> *</span>
                </label>
                <input type="date" name="license_expiry" id="license_expiry"
                       value="{{ old('license_expiry', $row->license_expiry ??  '') }}"
                       placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="licenseExpiryHelp"
                       autocomplete="off">
            </div>
            <div class="col-md-3 mb-3 show_hide_field" data-field="license_copy">
                <div class="file-upload">
                    <div class="col-form-label">
                        Upload Copy<span class="text-danger required-star"> *</span>
                    </div>
                    <div class="file-uploader d-flex align-items-center">
                        <label for="license_copy" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                            <i class="fa fa-upload"></i> Upload
                            <input type="file" style="width:1px;"  name="license_copy" id="license_copy" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                        </label>
                        <span class="status" ></span>
                        @if( $row && $row->license_copy )
                            <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($row->license_copy)]) }}" target="_blank"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="View ID Copy">
                                <i class="fa fa-eye"></i>

                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        <div class="multi_row_container">
            <h5 class="text-primary mb-0 fs-14">Others (Optional)</h5>
            @php
                $otherDocsArr = isset($row->other_docs) ? json_decode($row->other_docs, true) : [];
            @endphp
            @if( !empty( $otherDocsArr ) )
                @foreach( $otherDocsArr as $key => $doc)
                    <div class="row mb-2 border-bottom range" id="row_id_{{ $key }}">
                        <div class="col-md-4 mb-3">
                            <label for="other_doc_name{{ $key }}" class="col-form-label">
                                Doc title
                            </label>
                            <input type="text" name="other_docs[{{ $key }}][name]" id="other_doc_name{{ $key }}"
                                   value="{{ $doc['name'] ?? '' }}"
                                   placeholder="" class="form-control  " aria-describedby="other_doc_name{{ $key }}Help"
                                   autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="other_doc_expiry{{ $key }}" class="col-form-label">
                                Expiry
                            </label>
                            <input type="date" name="other_docs[{{ $key }}][expiry]" id="other_doc_expiry{{ $key }}"
                                   value="{{ $doc['expiry'] ??  '' }}"
                                   placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="other_doc_expiry{{ $key }}Help"
                                   autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="file-upload">
                                <div class="col-form-label">
                                    Upload Copy
                                </div>
                                <div class="file-uploader d-flex align-items-center">
                                    <label for="other_doc_copy{{ $key }}" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                                        <i class="fa fa-upload"></i> Upload
                                        <input type="file" style="width:1px;"  name="other_docs[{{ $key }}][copy]" id="other_doc_copy{{ $key }}" class="form-control image-sign sr-only" accept="image/*,application/pdf">
                                    </label>
                                    <span class="status" ></span>
                                    @if( $doc && !empty($doc['copy']))
                                        <a href="{{ URL::signedRoute('secure.download.direct', ['path' => encrypt($doc['copy'])]) }}" target="_blank"
                                           class="btn btn-primary-soft btn-sm me-1"
                                           data-bs-toggle="tooltip"
                                           data-bs-placement="top"
                                           title="View Copy">
                                            <i class="fa fa-eye"></i>

                                        </a>
                                        <input type="hidden" name="other_docs[{{ $key }}][old_copy]" value="{{  $doc['copy'] }}">
                                    @endif
                                    <button type="button" class="btn btn-danger btn-sm me-2 delete_row_button" data-id="{{ $key }}"
                                            @if(count($otherDocsArr) <= 1) style="display: none;" @endif>
                                        <i class="fa fa-trash"></i>
                                    </button>

                                    <button type="button" class="btn btn-primary-soft btn-sm me-2 add_row_button"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Add more"
                                            @if(!$loop->last) style="display: none;" @endif>
                                        <i class="fa fa-plus"></i>
                                    </button>
                                    <span class="status"></span>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="row mb-2 border-bottom range" id="doc_row_0">
                    <div class="col-md-4 mb-3">
                        <label for="other_doc_name0" class="col-form-label">
                            Doc Title
                        </label>
                        <input type="text" name="other_docs[0][name]" id="other_doc_name0"
                               value=""
                               placeholder="" class="form-control  markRequired" aria-describedby="other_doc_name0Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="other_doc_expiry0" class="col-form-label">
                            Expiry
                        </label>
                        <input type="date" name="other_docs[0][expiry]" id="other_doc_expiry0"
                               value=""
                               placeholder="MM/DD/YYYY" class="form-control  " aria-describedby="other_doc_expiry0Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="file-upload">
                            <div class="col-form-label">Upload Copy </div>
                            <div class="file-uploader d-flex align-items-center">
                                <label for="other_doc_copy0" class="drag-upload-btn btn btn-sm btn-primary-soft me-2">
                                    <i class="fa fa-upload"></i> Upload
                                    <input type="file" style="width:1px;"  name="other_docs[0][copy]" id="other_doc_copy0" class="form-control image-sign sr-only markRequired" accept="image/*,application/pdf">
                                </label>
                                <button type="button" class="btn btn-danger btn-sm me-2 delete_row_button" data-id="0" style="display: none;"><i class="fa fa-trash"></i></button>
                                <button type="button" class="btn btn-primary-soft btn-sm me-2 add_row_button"  data-bs-toggle="tooltip" data-bs-placement="top" title="Add more"><i class="fa fa-plus"></i></button>
                                <span class="status"></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
    <div class="f1-buttons card-footer clearfix">
        <h5 class="float-start mt-2 text-primary fs-16">
            {{ $sectionTitle }}
        </h5>
        <button type="submit" class="btn btn-primary float-end text-white">{{ $isUpdate ? "Update" : "Submit"}}</button>
        @if( $isUpdate )
            <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="4">
                Update & Next
            </button>
        @endif
        <button type="button" class="me-2 btn btn-previous float-end btn-primary-soft">Back</button>
    </div>
</fieldset>
