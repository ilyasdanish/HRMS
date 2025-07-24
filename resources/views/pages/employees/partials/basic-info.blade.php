@php
    $sectionTitle ='Basic information';
@endphp

@if(!$isUpdate)
    <!-- Modal -->
    <div class="modal fade" id="regionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="regionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                   <div class="row">
                       <div class="col-md-12">
                           <div class="mb-3">
                               <label for="region_id" class="form-label">Employer (Office)<span class="text-danger required-star"> *</span></label>
                               <select class="form-select select2 basic-select2 required-field" id="region_id" name="region_id" placeholder="Choose office">
                                   <option value="">Select as option</option>
                                   @foreach ( $regions as $region )
                                       <option
                                           data-name="{{ $region->name }}"
                                           value="{{ $region->id }}" {{ $region->id == old('region_id', $row->region_id ?? $currentRegion) ? 'selected' : ''}}>
                                           {{ $region->name }}
                                       </option>
                                   @endforeach
                               </select>

                           </div>
                       </div>
                   </div>
                </div>
            </div>
        </div>
    </div>

@endif

<fieldset class="card  mt-4" style="display: block;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="text-primary mb-0 fs-16">{{ $sectionTitle }}</h5>
        <div class="employee-form-buttons">
            <button type="button" class="btn btn-primary btn-next float-end text-white">Next</button>
            @if( $isUpdate )
                <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="1">
                    Update & Next
                </button>
            @endif
        </div>
    </div>
    <div class="card-body">
        <div class="row ">
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="employment_id" class="form-label">Employee Id <span class="text-danger required-star"> *</span></label>
                    <input type="text" name="employment_id" id="field_employment_id"
                           value="{{  old('employment_id', $row->employment_id ?? $nextEmploymentId ?? '') }}" placeholder="EMP-0001"
                           class="form-control  required-field">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="field_first_name" class="form-label">First Name<span class="text-danger required-star"> *</span></label>
                    <input type="text" name="first_name" id="field_first_name"
                           value="{{ old('first_name', $row->first_name ?? '') }}" placeholder="First name "
                           class="form-control  required-field" aria-describedby="firstNameHelp" autocomplete="off">
                </div>
            </div>
            <div class="col-md-4 show_hide_field" data-field="middle_name">
                <div class="mb-3">
                    <label for="field_middle_name" class="form-label">Middle Name<span class="text-danger required-star"> *</span></label>
                    <input type="text" name="middle_name" id="field_middle_name"
                           value="{{ old('middle_name', $row->middle_name ?? '') }}" placeholder="Middle name "
                           class="form-control" aria-describedby="middleNameHelp" autocomplete="off">

                </div>
            </div>
            <div class="col-md-4 show_hide_field" data-field="last_name">
                <div class="mb-3">
                    <label for="field_last_name" class="form-label">Surname<span class="text-danger required-star"> *</span></label>
                    <input type="text" name="last_name" id="field_last_name"
                           value="{{ old('last_name', $row->last_name ?? '') }}" placeholder="Last name "

                           class="form-control" aria-describedby="lastNameHelp" autocomplete="off">

                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="preferred_name">
                <div class="mb-3">
                    <label for="field_preferred_name" class="form-label">Preferred name<span class="text-danger required-star"> *</span></label>
                    <input type="text" name="preferred_name" id="field_preferred_name" value="{{ old('preferred_name', $row->preferred_name ?? '') }}"
                           placeholder="Preferred name" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="email">
                <div class="mb-3">
                    <label for="field_email" class="form-label">Personal Email<span class="text-danger required-star"> *</span></label>
                    <input type="email" name="email" id="field_email" value="{{ old('email', $row->email ?? '') }}"
                           placeholder="Personal email" class="form-control" >
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="phone">
                <div class="mb-3">
                    <label for="field_phone" class="form-label">Phone Number<span class="text-danger required-star"> *</span></label>
                    <input type="tel" name="phone" id="field_phone"  value="{{ old('phone', $row->phone ?? '') }}" class="form-control" aria-describedby="emailHelp" autocomplete="off">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 show_hide_field" data-field="date_of_birth">
                <div class="mb-3">
                    <label for="field_date_of_birth" class="form-label">Date of Birth<span class="text-danger required-star"> *</span></label>
                    <input type="date" name="date_of_birth" id="field_date_of_birth"
                           value="{{ old('date_of_birth', $row->date_of_birth ??  '') }}" placeholder="mm/dd/yy"
                           class="form-control"  autocomplete="off">
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="gender">
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender<span class="text-danger required-star"> *</span></label>
                    <select name="gender" id="gender" class="form-select select2 basic-select2" >
                        <option value="">Select as option</option>
                        @foreach( ['Select gender', 'Male', 'Female', 'Other'] as $gender )
                            <option value="{{ strtolower($gender) }}" {{ old('gender', $row->gender ?? '') == strtolower($gender) ? 'selected' : '' }}>{{ $gender }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="marital_status">
                <div class="mb-3">
                    <label for="marital_status" class="form-label">Marital status<span class="text-danger required-star"> *</span></label>
                    <select name="marital_status" id="marital_status" class="form-select select2 basic-select2" >
                        <option value="">Select as option</option>
                        @foreach( ['Select marital status ', 'Single', 'Married', 'Divorced', 'Widowed', 'Other'] as $mStatus )
                            <option
                                value="{{ $mStatus }}" {{ old('marital_status', $row->marital_status ?? '') == $mStatus ? 'selected' : '' }}>{{ $mStatus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="country">
                <div class="mb-3">
                    <label for="country" class="form-label">Nationality<span class="text-danger required-star"> *</span></label>
                    <select class="form-select select2 basic-select2" id="country"
                            name="country">
                        <option value="">Select as option</option>
                        @foreach ( $groupedCountries as $key => $country )
                            <option
                                value="{{ $key }}" {{ $key == old('country', $row->country ?? '') ? 'selected' : ''}}>
                                {{ $country }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-12 show_hide_field" data-field="religion">
                <div class="mb-3">
                    <label for="religion" class="form-label">Religion<span class="text-danger required-star"> *</span></label>
                    <select name="religion" id="religion" class="form-select select2 basic-select2" >
                        <option value="">Select as option</option>
                        @foreach( $religions as $religion )
                            <option
                                value="{{ $religion }}" {{ old('religion', $row->religion ?? '') == $religion ? 'selected' : '' }}>{{ $religion }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="home_address">
                <div class="mb-3">
                    <label for="field_home_address" class="form-label">Home Country Address<span class="text-danger required-star"> *</span></label>
                    <textarea name="home_address" id="field_home_address"  class="form-control  " aria-describedby="addressHelp" autocomplete="off">{{  old('home_address', $row->home_address ?? '') }}</textarea>
                </div>
            </div>
            <div class="col-md-6 show_hide_field" data-field="current_address">
                <div class="mb-3">
                    <label for="field_current_address" class="form-label">Current Address<span class="text-danger required-star"> *</span></label>
                    <textarea name="current_address" id="field_current_address"   class="form-control  " aria-describedby="addressHelp" autocomplete="off">{{  old('current_address', $row->current_address ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="col-md-12 show_hide_field" data-field="profile_image" >
            <div class="d-flex align-items-center flex-wrap row-gap-3 bg-transparent w-100 rounded p-3 mb-4">
                <div id="preview-container" class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                    @if( $row && $row->profile_image )

                        <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($row->profile_image)]) }}"
                             class="img-fluid rounded-circle" alt="{{ $row->full_name }}">
                    @else
                        <img class="admin-img rounded-circle" src="{{ Vite::image('avatar.jpg') }}"
                             alt="Profile picture">
                    @endif
                </div>
                <div class="profile-upload">
                    <div class="mb-2">
                        <h6 class="mb-1">Upload Profile Image</h6>
                        <p class="fs-12 image-status">Image should be below 1 mb</p>
                    </div>
                    <div class="profile-uploader d-flex align-items-center">
                        <label for="profile_image" class="drag-upload-btn btn btn-sm btn-primary me-2">
                            Upload
                            <input type="file" id="profile_image" name="profile_image" class="form-control image-sign sr-only" accept="image/*">
                        </label>
                    </div>

                </div>
            </div>
        </div>

        @include('pages.employees.partials.emergency-contact-info')

{{--        @include('pages.employees.partials.education-info')--}}
{{--        @include('pages.employees.partials.work-experience-info')--}}
        </div>
    <div class="employee-form-buttons card-footer clearfix">
        <h5 class="float-start mt-2 text-primary fs-16">
            {{ $sectionTitle }}
        </h5>
        <button type="button" class="btn btn-primary btn-next float-end text-white">Next</button>
        @if( $isUpdate )
            <button type="submit" class="me-2 btn btn-primary-soft btn-update-next float-end" data-section="1">
                Update & Next
            </button>
        @endif
    </div>
</fieldset>
