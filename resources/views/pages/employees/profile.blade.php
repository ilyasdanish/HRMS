@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle ?? 'My Profile' }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">

            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-onboarding-tab" data-bs-toggle="tab" data-bs-target="#onboarding" type="button" role="tab" aria-controls="nav-onboarding" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="onboarding" role="tabpanel" aria-labelledby="nav-onboarding-tab">
            <div class="row mt-3">
                <div class="col-12 col-sm-4 col-lg-5">
                    <div class="card mb-4">
                        <div class="card-body">
                            @include('pages.employees.profile-cards.profile-image', ['imageSize' => 'xxxl'])
                            @include('pages.employees.profile-cards.employee-info')
                        </div>
                    </div>
                </div>
{{--                <div class="col-12 col-sm-8 col-lg-5">--}}
{{--                    <div class="card mb-4">--}}
{{--                        <div class="card-body">--}}
{{--                            @include('pages.employees.profile-cards.employee-info')--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

                <div class="col-7">
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h6 class="fs-14 mb-0"
                                data-bs-toggle="collapse" data-bs-target="#employeeBasicInfo"
                                aria-expanded="true" aria-controls="employeeBasicInfo">Basic information</h6>
                            <div class="d-flex">
                                <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                   data-bs-target="#edit_employee"><i class="ti ti-edit"></i></a>
                                <a href="#"
                                   class="d-flex align-items-center collapse-arrow text-dark"
                                   data-bs-toggle="collapse" data-bs-target="#employeeBasicInfo"
                                   aria-expanded="true" aria-controls="employeeBasicInfo">
                                    <i class="ti ti-chevron-down fs-18"></i>
                                </a>
                            </div>

                        </div>
                        <div class="card-body collapse show" id="employeeBasicInfo">
                            @include('pages.employees.profile-cards.basic-info')
                        </div>
                        @include('pages.employees.profile-cards.edit-basic-info')
                    </div>
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h6 class="fs-14 mb-0" data-bs-toggle="collapse" data-bs-target="#employeeBankInfo"
                                aria-expanded="true" aria-controls="employeeBankInfo">Bank information</h6>
                            <div class="d-flex">
                                <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                   data-bs-target="#edit_bank"><i class="ti ti-edit"></i></a>
                                <a href="#"
                                   class="d-flex align-items-center collapse-arrow text-dark"
                                   data-bs-toggle="collapse" data-bs-target="#employeeBankInfo"
                                   aria-expanded="true" aria-controls="employeeBankInfo">
                                    <i class="ti ti-chevron-down fs-18"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body collapse " id="employeeBankInfo">
                            @include('pages.employees.profile-cards.bank-info')
                        </div>
                        @include('pages.employees.profile-cards.edit-bank-info')
                    </div>
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h6 class="fs-14 mb-0" data-bs-toggle="collapse" data-bs-target="#emergenctContactInfo"
                                aria-expanded="true" aria-controls="emergenctContactInfo">Emergency Contact</h6>
                            <div class="d-flex">
                                <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                   data-bs-target="#edit_emergency"><i class="ti ti-edit"></i></a>
                                <a href="#"
                                   class="d-flex align-items-center collapse-arrow text-dark"
                                   data-bs-toggle="collapse" data-bs-target="#emergenctContactInfo"
                                   aria-expanded="true" aria-controls="emergenctContactInfo">
                                    <i class="ti ti-chevron-down fs-18"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body collapse " id="emergenctContactInfo">
                            @include('pages.employees.profile-cards.emergency-contact')
                        </div>
                        @include('pages.employees.profile-cards.edit-emergency-contact')
                    </div>
                </div>

            </div>
            <!-- Onboarding Documents -->

        </div>
    </div>
@endsection
@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            $(document).ready(function () {
                $('#profile_image').on('change', function () {
                    let file = this.files[0];
                    let formData = new FormData();
                    formData.append('profile_image', file);

                    if (file) {
                        // Validate file type
                        let allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                        if (!allowedTypes.includes(file.type)) {
                            $('.profile-upload .image-status').removeClass('text-success').addClass('text-danger').text('Invalid file type. Please upload an image (JPG, PNG, GIF, WebP).');
                            $('#profile_image').val('');
                            return;
                        }

                        // Validate file size (max 1MB)
                        if (file.size > 1 * 1024 * 1024) {
                            $('.profile-upload .image-status').removeClass('text-success').addClass('text-danger').text('File is too large. Please upload a file below 1MB.');
                            return;
                        }

                        let reader = new FileReader();
                        reader.onload = function (e) {
                            $('.avatar img').attr('src', e.target.result);
                        };
                        reader.readAsDataURL(file);


                        // AJAX Upload
                        $.ajax({
                            url: '{{ route('employee.update.profile.image', [$currentEmployee->id]) }}', // Change this to your upload endpoint
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}, // For Laravel CSRF protection
                            beforeSend: function () {
                                $('.profile-upload .image-status').text('Uploading...');
                            },
                            success: function (response) {
                                $('.profile-upload .image-status').addClass('text-success').removeClass('text-danger').html('Upload successful!');
                            },
                            error: function () {
                                $('.profile-upload .image-status').removeClass('text-success').addClass('text-danger').html('Upload failed. Please try again.');
                            }
                        });
                    }
                });


            });
        }); // DOMContentLoaded
    </script>
@endsection
