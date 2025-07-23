<div class="basic-info">
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Phone
        </div>
        <div class="col-8">{{ $currentEmployee->phone ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Personal Email
        </div>
        <div class="col-8">{{ $currentEmployee->email ?? 'N/A' }}</div>
    </div>
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Birdthday
        </div>
        <div class="col-8">{{ date('jS M Y', strtotime($currentEmployee->date_of_birth)) }}</div>
    </div>
    <div class="row align-items-center mb-3 border-bottom pb-2">
        <div class="col-4 fw-semibold">
            Home Address
        </div>
        <div class="col-8">{{ $currentEmployee->home_address ?? 'N/A'  }}</div>
    </div>
    <div class="row align-items-center mb-3">
        <div class="col-4 fw-semibold">
            Current Address
        </div>
        <div class="col-8">{{ $currentEmployee->current_address ?? 'N/A' }}</div>
    </div>
</div>
<!-- Edit Employee -->
<div class="modal fade" id="edit_employee">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <h4 class="modal-title me-2 fs-16">Add/Edit Basic Information</h4>
                </div>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                        aria-label="Close">

                </button>
            </div>
            <form method="POST" action="{{ route('employee.update.info', [$currentEmployee->id]) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="title" value="Basic Information">
                <div class="modal-body pb-0 ">
                    <div class="row">
                        <div class="col-md-12">
                            <div
                                class="d-flex align-items-center flex-wrap row-gap-3 bg-light w-100 rounded p-3 mb-4">
                                <div id="preview-container"
                                     class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    @if( $currentEmployee && $currentEmployee->profile_image )
                                        <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($currentEmployee->profile_image)]) }}" class="img-fluid rounded-circle"
                                             alt="{{ $currentEmployee->full_name ?? '' }}"/>
                                    @else
                                        <img class="admin-img me-1 me-sm-2 rounded-circle"
                                             src="{{ Vite::image('avatar.jpg') }}"
                                             alt="Profile picture">
                                    @endif
                                </div>
                                <div class="profile-upload">
                                    <div class="mb-2">
                                        <h6 class="mb-1">Upload Profile Image</h6>
                                        <p class="fs-12 image-status">Image should be below 1 mb</p>
                                    </div>
                                    <div class="profile-uploader d-flex align-items-center">
                                        <label for="profile_image"
                                               class="drag-upload-btn btn btn-sm btn-primary me-2">
                                            Upload
                                            <input type="file" id="profile_image"
                                                   class="form-control image-sign sr-only" accept="image/*">
                                        </label>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender <span
                                        class="text-danger"> *</span></label>
                                <select name="gender" id="gender" class="form-select required-field"
                                        required="">
                                    @foreach( ['Select gender', 'Male', 'Female', 'Other'] as $gender )
                                        <option
                                            value="{{ strtolower($gender) }}" {{ old('gender', $currentEmployee->gender ?? '') == strtolower($gender) ? 'selected' : '' }}>{{ $gender }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="email" class="form-label">Personal Email <span class="text-danger"> *</span></label>
                                <input type="email" name="email" id="email"
                                       value="{{ $currentEmployee->email ?? old('email') }}" placeholder="Email "
                                       class="form-control  required-field" aria-describedby="emailHelp"
                                       autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_phone" class="form-label">Phone Number <span
                                        class="text-danger"> *</span></label>
                                <input type="tel" name="phone" id="field_phone"
                                       value="{{ $currentEmployee->phone ?? old('phone') }}"
                                       class="form-control  required-field" aria-describedby="emailHelp"
                                       autocomplete="off">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_home_address" class="form-label">Home Country Address <span
                                        class="text-danger"> *</span></label>
                                <textarea name="home_address" id="field_home_address" class="form-control  "
                                          aria-describedby="emailHelp"
                                          autocomplete="off">{{  old('home_address', $currentEmployee->home_address ?? '') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="field_current_address" class="form-label">Current Address <span
                                        class="text-danger"> *</span></label>
                                <textarea name="current_address" id="field_current_address"
                                          class="form-control  " aria-describedby="emailHelp"
                                          autocomplete="off">{{  old('current_address', $currentEmployee->current_address ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary-soft border me-2" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /Edit Employee -->
