@if(!empty($currentEmployee->emergency_contact_person) && (!empty($currentEmployee->emergency_contact) || !empty($currentEmployee->emergency_home_phone)))
    <div class="p-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="d-inline-flex align-items-center">
                    Primary
                </span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $currentEmployee->emergency_contact_person }}
                    <span class="d-inline-flex mx-1">
                        <i class="ti ti-point-filled text-danger"></i>
                    </span>
                    {{ $currentEmployee->emergency_contact_relationship ?? 'N/A' }}
                </h6>
            </div>
            <div>
                <p class="text-dark">{{ $currentEmployee->emergency_contact ?? 'N/A'}}</p>
                @if( $currentEmployee && !empty($currentEmployee->emergency_home_phone) )
                    <p class="text-dark">{{ $currentEmployee->emergency_home_phone}}</p>
                @endif
            </div>
        </div>
    </div>
@endif
@if(!empty($currentEmployee->emergency_contact2_person) && (!empty($currentEmployee->emergency_contact2) || !empty($currentEmployee->emergency_contact2_home_phone)))
    <div class="p-3 border-top">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="d-inline-flex align-items-center">
                    Secondary
                </span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $currentEmployee->emergency_contact2_person }}
                    <span class="d-inline-flex mx-1">
                        <i class="ti ti-point-filled text-danger"></i>
                    </span>
                    {{ $currentEmployee->emergency_contact2_relationship ?? 'N/A' }}
                </h6>
            </div>
            <div>
                <p class="text-dark">{{ $currentEmployee->emergency_contact2 ?? 'N/A'}}</p>
                @if( $currentEmployee && !empty($currentEmployee->emergency_home_phone2) )
                    <p class="text-dark">{{ $currentEmployee->emergency_contact2_home_phone}}</p>
                @endif
            </div>
        </div>
    </div>
@endif

<!-- Edit Emergency Contact -->
<div class="modal fade" id="edit_emergency">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Emergency Contact Details</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                        aria-label="Close">
                </button>
            </div>
            <form method="POST" action="{{ route('employee.update.emergency.contact', [$currentEmployee->id]) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="title" value="Emergency Contacts">
                <div class="modal-body pb-0">
                    <div class="border-bottom mb-3 ">
                        <div class="row">
                            <h5 class="mb-3">Primary Contact Details</h5>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="field_emergency_contact_person" class="form-label">Name <span
                                            class="text-danger"> *</span></label>
                                    <input type="text" name="emergency_contact_person"
                                           id="field_emergency_contact_person"
                                           value="{{ $currentEmployee->emergency_contact_person ??  '' }}"
                                           placeholder="Emergency contact person " class="form-control  "
                                           aria-describedby="emailHelp" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="field_emergency_contact_relationship" class="form-label">Relationship </label>
                                    <input type="text" name="emergency_contact_relationship"
                                           id="field_emergency_contact_relationship"
                                           value="{{ $currentEmployee->emergency_contact_relationship ??  old('emergency_contact_relationship') }}"
                                           placeholder="Emergency contact relationship " class="form-control  "
                                           aria-describedby="emailHelp" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="field_emergency_contact" class="form-label">Phone No 1 <span
                                            class="text-danger"> *</span></label>
                                    <input type="tel" name="emergency_contact" id="field_emergency_contact"
                                           value="{{ $currentEmployee->emergency_contact ??  old('emergency_contact') }}"
                                           class="form-control  " aria-describedby="emailHelp"
                                           autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="emergency_home_phone" class="form-label">Phone No 2 </label>
                                    <input type="tel" name="emergency_home_phone"
                                           id="field_emergency_home_phone"
                                           value="{{ $currentEmployee->emergency_home_phone ??  old('emergency_home_phone') }}"
                                           class="form-control  " aria-describedby="emailHelp"
                                           autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <h5 class="mb-3">Secondary Contact Details</h5>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="field_emergency_contact2_person" class="form-label">Name <span
                                        class="text-danger"> *</span></label>
                                <input type="text" name="emergency_contact2_person"
                                       id="field_emergency_contact2_person"
                                       value="{{ $currentEmployee->emergency_contact2_person ??  old('emergency_contact2_person') }}"
                                       placeholder="Emergency contact2 person " class="form-control  "
                                       aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="field_emergency_contact2_relationship" class="form-label">Relationship </label>
                                <input type="text" name="emergency_contact2_relationship"
                                       id="field_emergency_contact2_relationship"
                                       value="{{ $currentEmployee->emergency_contact2_relationship ??  old('emergency_contact2_relationship') }}"
                                       placeholder="Emergency contact2 relationship " class="form-control  "
                                       aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="field_emergency_contact2" class="form-label">Phone No 1 <span
                                        class="text-danger"> *</span></label>
                                <input type="tel" name="emergency_contact2" id="field_emergency_contact2"
                                       value="{{ $currentEmployee->emergency_contact2 ??  old('emergency_contact2') }}"
                                       class="form-control  " aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="field_emergency_contact2_home_phone" class="form-label">Phone No
                                    2 </label>
                                <input type="tel" name="emergency_contact2_home_phone"
                                       id="field_emergency_contact2_home_phone"
                                       value="{{ $currentEmployee->emergency_contact2_home_phone ??  old('emergency_contact2_home_phone') }}"
                                       class="form-control  " aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-white border me-2" data-bs-dismiss="modal">Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- /Edit Emergency Contact -->
