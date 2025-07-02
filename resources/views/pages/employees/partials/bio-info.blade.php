<fieldset class="card mt-4" style="display: none;">
    <div class="card-header">
        Personal Information
    </div>
    <div class="card-body">

        <div class="row border-bottom mb-4">
            <div class="col-md-12">
                <div class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                    <div id="preview-container" class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                        @if( $row && $row->profile_image )
                            <img src="{{ $row->profile_image }}" class="img-fluid rounded-circle"
                                 alt="{{ $row->full_name ?? '' }}"/>
                        @else
                            <img class="admin-img me-1 me-sm-2 rounded-circle" src="{{ Vite::image('avatar.jpg') }}"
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
                                <input type="file" id="profile_image" class="form-control image-sign sr-only" accept="image/*">
                            </label>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="field_date_of_birth" class="form-label">Date of Birth<span class="text-danger"> *</span></label>
                    <input type="date" name="date_of_birth" id="field_date_of_birth"
                           value="{{ old('date_of_birth', $row->date_of_birth ??  '') }}" placeholder="mm/dd/yy"
                           class="form-control  required-field" autocomplete="off">

                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender <span class="text-danger"> *</span></label>
                    <select name="gender" id="gender" class="form-select select2 basic-select2 required-field" required="">
                        <option value="">Select as option</option>
                        @foreach( ['Select gender', 'Male', 'Female', 'Other'] as $gender )
                            <option value="{{ strtolower($gender) }}" {{ old('gender', $row->gender ?? '') == strtolower($gender) ? 'selected' : '' }}>{{ $gender }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="marital_status" class="form-label">Marital status<span class="text-danger"> *</span></label>
                    <select name="marital_status" id="marital_status" class="form-select select2 basic-select2 required-field" required="">
                        <option value="">Select as option</option>
                        @foreach( ['Select marital status ', 'Single', 'Married', 'Divorced', 'Widowed', 'Other'] as $mStatus )
                            <option
                                value="{{ $mStatus }}" {{ old('marital_status', $row->marital_status ?? '') == $mStatus ? 'selected' : '' }}>{{ $mStatus }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="country" class="form-label">Nationality <span class="text-danger"> *</span></label>
                    <select class="form-select select2 basic-select2 required-field" id="country"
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
            <div class="col-md-12">
                <div class="mb-3">
                    <label for="religion" class="form-label">Religion</label>
                    <select name="religion" id="religion" class="form-select select2 basic-select2 required-field">
                        <option value="">Select as option</option>
                        @foreach( $religions as $religion )
                            <option
                                value="{{ $religion }}" {{ old('religion', $row->religion ?? '') == $religion ? 'selected' : '' }}>{{ $religion }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="field_home_address" class="form-label">Home Country Address <span class="text-danger"> *</span></label>
                    <textarea name="home_address" id="field_home_address"  class="form-control  " aria-describedby="addressHelp" autocomplete="off">{{  old('home_address', $row->home_address ?? '') }}</textarea>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="field_current_address" class="form-label">Current Address <span class="text-danger"> *</span></label>
                    <textarea name="current_address" id="field_current_address"  class="form-control  " aria-describedby="addressHelp" autocomplete="off">{{  old('current_address', $row->current_address ?? '') }}</textarea>
                </div>
            </div>
        </div>

        @include('pages.employees.partials.emergency-contact-info')
    </div>
    <div class="f1-buttons card-footer clearfix">
        <button type="button" class="btn btn-previous float-start btn-outline-dark">Previous</button>
        <button type="button" class="btn btn-success btn-next float-end">Next</button>
        @if( $isUpdate )
            <button type="submit" class="me-2 btn btn-secondary btn-update-next float-end" data-section="2">
                <i class="fa fa-save"></i> Update & Next
            </button>
        @endif
    </div>
</fieldset>
