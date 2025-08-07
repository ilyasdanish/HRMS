@extends('layouts.app')

@section('main-content')
    <div class="mb-4">
        <div class="row" style="transform: none;">
            <div class="col-xl-4 theiaStickySidebar"
                 style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">
                <div class="theiaStickySidebar"
                     style="padding-top: 0px; padding-bottom: 1px; position: static; transform: none; top: 0px; left: 276px;">
                    <div class="card card-bg-1 mb-4">
                        <div class="card-body p-0">
                            @if( !empty($row->profile_image) )
                                <span
                                    class="avatar avatar-xl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                                    <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($row->profile_image)]) }}" class="img-fluid"
                                         alt="{{ $row->full_name ?? '' }}"/>
                                </span>
                            @else
                                <span
                                    class="avatar avatar-xl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                                    <img class="admin-img" src="{{ Vite::image('avatar.jpg') }}"
                                         alt="Profile picture">
                                </span>
                            @endif
                            <div class="text-center px-3 pb-3 border-bottom">
                                <div class="mb-3">
                                    <h5 class="d-flex align-items-center justify-content-center mb-1">{{ $row->full_name ?? '' }}
                                        <i class="fa fa-discount-check-filled text-success ms-1"></i></h5>
                                    <span class="badge bg-secondary text-dark bg-opacity-50  fw-medium me-2">
                                            <i class="ti ti-point-filled me-1"></i>{{ $row->position->name ?? 'N/A' }}
                                        </span>
                                    <span class="badge  bg-light text-dark fw-medium">{{ $row->years_experience  ?? '0 ' }}  years of Experience </span>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-id me-2"></i>
												Employment ID
											</span>
                                        <p class="text-dark">{{ $row->employment_id ?? 'EMP-0000' }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-star me-2"></i>
												Position
											</span>
                                        <p class="text-dark">{{ $row->position->name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-star me-2"></i>
												Department
											</span>
                                        <p class="text-dark">{{ $row->department->name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-calendar-check me-2"></i>
												Date of Join
											</span>
                                        <p class="text-dark">{{ date('jS M Y', strtotime($row->joining_date)) ?? 'N/A'  }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-clock me-2"></i>
												Probation Period
											</span>
                                        <p class="text-dark">{{ $row->probation_period ?? '6' }} {{ $row->probation_period == 1 ? 'Month' : "Months" }}</p>
                                    </div>
                                    @if( $row && !empty($row->report_to) )
                                        <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-user me-2"></i>
												Report To
											</span>
                                            <div class="d-flex align-items-center">
                                                @if( $row->reportEmployee->profile_image )
                                                    <span
                                                        class="avatar avatar-sm avatar-rounded mx-1 me-2 m-auto d-flex">
                                                                <img src="{{ $row->reportEmployee->profile_image }}"
                                                                     class="img-fluid"
                                                                     alt="{{ $row->reportEmployee->full_name ?? '' }}"/>
                                                            </span>
                                                @else
                                                    <span
                                                        class="avatar avatar-sm avatar-rounded mx-1 me-2 m-auto d-flex">
                                                                <img class="admin-img"
                                                                     src="{{ Vite::image('avatar.jpg') }}"
                                                                     alt="Profile picture"/>
                                                    </span>
                                                @endif
                                                <p class="text-gray-9 mb-0">{{ $row->reportEmployee->full_name ?? '' }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    {{--                                    <div class="row gx-2 mt-3">--}}
                                    {{--                                        <div class="col-6">--}}
                                    {{--                                            <div>--}}
                                    {{--                                                <a href="#" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#edit_employee"><i class="ti ti-edit me-1"></i>Edit Info</a>--}}
                                    {{--                                            </div>--}}
                                    {{--                                        </div>--}}
                                    {{--                                        <div class="col-6">--}}
                                    {{--                                            <div>--}}
                                    {{--                                                <a href="chat.html" class="btn btn-primary w-100"><i class="ti ti-message-heart me-1"></i>Message</a>--}}
                                    {{--                                            </div>--}}
                                    {{--                                        </div>--}}
                                    {{--                                    </div>--}}
                                </div>
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6>Basic information</h6>
                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                       data-bs-target="#edit_employee"><i class="ti ti-edit"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-phone me-2"></i>
											Phone
										</span>
                                    <p class="text-dark">{{ $row->phone ?? 'N/A' }}</p>
                                </div>
                                @if( !empty($row->alternate_phone))
                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-phone me-2"></i>
											Alternate Phone
										</span>
                                        <p class="text-dark">{{ $row->alternate_phone  }}</p>
                                    </div>
                                @endif

                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-mail-check me-2"></i>
											Personal Email
										</span>
                                    <a href="javascript:void(0);"
                                       class="text-info d-inline-flex align-items-center">{{ $row->email ?? 'N/A' }}<i
                                            class="ti ti-copy text-dark ms-2"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-mail-check me-2"></i>
											Company Email
										</span>
                                    <a href="javascript:void(0);"
                                       class="text-info d-inline-flex align-items-center">{{ $row->company_email ?? 'N/A' }}
                                        <i class="ti ti-copy text-dark ms-2"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-gender-male me-2"></i>
											Gender
										</span>
                                    <p class="text-dark text-end text-capitalize">{{ $row->gender ?? 'N/A' }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-cake me-2"></i>
											Birdthday
										</span>
                                    <p class="text-dark text-end">{{ date('jS M Y', strtotime($row->date_of_birth)) }}</p>
                                </div>
                                @if( !empty($row->home_address))
                                    <div class="d-flex align-items-center justify-content-between">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-map-pin-check me-2"></i>
											Home Address
										</span>
                                        <p class="text-dark text-end">{{ $row->home_address  }}</p>
                                    </div>
                                @endif
                                @if( !empty($row->current_address))
                                    <div class="d-flex align-items-center justify-content-between">
                                            <span class="d-inline-flex align-items-center">
                                                <i class="ti ti-map-pin-check me-2"></i>
                                                Current Address
                                            </span>
                                        <p class="text-dark text-end">{{ $row->current_address }}</p>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6>Personal Information</h6>
                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"
                                       data-bs-target="#edit_personal"><i class="ti ti-edit"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-id me-2"></i>
											ID Card No
										</span>
                                    <p class="text-dark">{{ $row->national_id_no ?? 'N/A' }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-e-passport me-2"></i>
											Passport No
										</span>
                                    <p class="text-dark">{{ $row->passport_no ?? 'N/A' }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-calendar-x me-2"></i>
											Passport Exp Date
										</span>
                                    <p class="text-dark text-end">{{ date('m/d/Y', strtotime($row->passport_expiry)) }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-gender-male me-2"></i>
											Nationality
										</span>
                                    <p class="text-dark text-end">{{ isset($row->country) ? $groupedCountries[$row->country] : 'N/A' }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-bookmark-plus me-2"></i>
											Religion
										</span>
                                    <p class="text-dark text-end">{{ $row->religion ?? 'N/A' }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-hotel-service me-2"></i>
											Marital status
										</span>
                                    <p class="text-dark text-end"> {{ $row->marital_status ?? 'N/A' }}</p>
                                </div>
                                {{--                                <div class="d-flex align-items-center justify-content-between mb-2">--}}
                                {{--										<span class="d-inline-flex align-items-center">--}}
                                {{--											<i class="ti ti-briefcase-2 me-2"></i>--}}
                                {{--											Employment of spouse--}}
                                {{--										</span>--}}
                                {{--                                    <p class="text-dark text-end">No</p>--}}
                                {{--                                </div>--}}
                                {{--                                <div class="d-flex align-items-center justify-content-between">--}}
                                {{--										<span class="d-inline-flex align-items-center">--}}
                                {{--											<i class="ti ti-baby-bottle me-2"></i>--}}
                                {{--											No. of children--}}
                                {{--										</span>--}}
                                {{--                                    <p class="text-dark text-end">2</p>--}}
                                {{--                                </div>--}}
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fs-16">Emergency Contact Number</h5>
                        <a href="#" class="btn btn-sm btn-icon ms-auto" data-bs-toggle="modal"
                           data-bs-target="#edit_emergency"><i class="ti ti-edit"></i></a>
                    </div>
                    <div class="card">
                        <div class="card-body p-0">
                            @if(!empty($row->emergency_contact_person) && (!empty($row->emergency_contact) || !empty($row->emergency_home_phone)))
                                <div class="p-3 border-bottom">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="d-inline-flex align-items-center">
                                                Primary
                                            </span>
                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                {{ $row->emergency_contact_person }}
                                                <span class="d-inline-flex mx-1">
                                                    <i class="ti ti-point-filled text-danger"></i>
                                                </span>
                                                {{ $row->emergency_contact_relationship ?? 'N/A' }}
                                            </h6>
                                        </div>
                                        <div>
                                            <p class="text-dark">{{ $row->emergency_contact ?? 'N/A'}}</p>
                                            @if( $row && !empty($row->emergency_home_phone) )
                                                <p class="text-dark">{{ $row->emergency_home_phone}}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                                @if(!empty($row->emergency_contact2_person) && (!empty($row->emergency_contact2) || !empty($row->emergency_contact2_home_phone)))
                                <div class="p-3 border-bottom">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                        <span class="d-inline-flex align-items-center">
                                            Secondary
                                        </span>
                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                {{ $row->emergency_contact2_person }}
                                                <span class="d-inline-flex mx-1">
                                                <i class="ti ti-point-filled text-danger"></i>
                                            </span>
                                                {{ $row->emergency_contact2_relationship ?? 'N/A' }}
                                            </h6>
                                        </div>
                                        <div>
                                            <p class="text-dark">{{ $row->emergency_contact2 ?? 'N/A'}}</p>
                                            @if( $row && !empty($row->emergency_home_phone2) )
                                                <p class="text-dark">{{ $row->emergency_contact2_home_phone}}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div>
                    <div class="tab-content custom-accordion-items">
                        <div class="tab-pane active show" id="bottom-justified-tab1" role="tabpanel">
                            <div class="accordion accordions-items-seperate" id="accordionExample">
                                <div class="accordion-item">
                                    <div class="accordion-header" id="headingJD">
                                        <div class="accordion-button">
                                            <div class="d-flex align-items-center flex-fill">
                                                <h5 class="fs-16">Job Description</h5>
                                                @can( $permissionEdit )
                                                    <a href="{{ route("{$routeName}.edit", $row->id) }}" class="btn btn-sm btn-icon ms-auto"><i class="ti ti-edit"></i></a>
                                                @endcan
                                                <a href="#" class="d-flex align-items-center collapse-arrow text-dark"
                                                   data-bs-toggle="collapse" data-bs-target="#jobDescriptionInfo"
                                                   aria-expanded="true" aria-controls="jobDescriptionInfo">
                                                    <i class="ti ti-chevron-down fs-18"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="jobDescriptionInfo" class="accordion-collapse collapse show"
                                         aria-labelledby="headingJD" style="">
                                        <div class="accordion-body mt-2">
                                            {!! $row->job_description ?? '' !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header" id="headingDocuments">
                                        <div class="accordion-button">
                                            <div class="d-flex align-items-center flex-fill">
                                                <h5 class="fs-16">Official Documents</h5>
                                                @can( $permissionEdit )
                                                    <a href="{{ route("{$routeName}.edit", $row->id) }}" class="btn btn-sm btn-icon ms-auto"><i class="ti ti-edit"></i></a>
                                                @endcan
                                                <a href="#" class="d-flex align-items-center collapse-arrow text-dark"
                                                   data-bs-toggle="collapse" data-bs-target="#documentsInfo"
                                                   aria-expanded="true" aria-controls="documentsInfo">
                                                    <i class="ti ti-chevron-down fs-18"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="documentsInfo" class="accordion-collapse collapse show"
                                         aria-labelledby="headingDocuments" style="">
                                        <div class="accordion-body mt-2">
                                            <h6>Passport Details</h6>
                                            <div class="row mb-2 border-bottom">
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Passport Number
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->passport_no ?? 'N/A' }}</h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Issue
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->passport_issue ?? 'N/A' }}</h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Expiry
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->passport_expiry ?? 'N/A'}}</h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Uploaded Copy
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                        @if( $row && $row->passport_copy )
                                                            <a href="{{ $row->passport_copy}}" target="_blank"
                                                               class=""
                                                               data-bs-toggle="tooltip"
                                                               data-bs-placement="top"
                                                               title="View Passport Copy">
                                                                View file <i class="fa fa-eye"></i>
                                                            </a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </h6>
                                                </div>

                                            </div>
                                            <h6 class="mt-3">ID Card Details</h6>
                                            <div class="row mb-2 border-bottom">
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Card Number
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->national_id_no ?? 'N/A' }}</h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Issue
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->national_id_issue ?? 'N/A' }}</h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Expiry
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->passport_expiry ?? 'N/A'}}</h6>
                                                </div>
                                                <div class="col-md-3">
                                                    <span class="d-inline-flex align-items-center">
                                                        Uploaded Copy
                                                    </span>
                                                    <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                        @if( $row && $row->national_id_copy )
                                                            <a href="{{ $row->national_id_copy}}" target="_blank"
                                                               class=""
                                                               data-bs-toggle="tooltip"
                                                               data-bs-placement="top"
                                                               title="View ID Copy">
                                                                View file <i class="fa fa-eye"></i>

                                                            </a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </h6>
                                                </div>
                                            </div>
                                            @if( !empty( $row->visa_no ) ||  !empty( $row->visa_copy ))
                                                <h6 class="mt-3">Visa Details</h6>
                                                <div class="row mb-2 border-bottom">
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Visa Number
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->visa_no ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Issue
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->visa_issue ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Expiry
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->visa_expiry ?? 'N/A'}}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Uploaded Copy
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                            @if( $row && $row->visa_copy )
                                                                <a href="{{ $row->visa_copy}}" target="_blank"
                                                                   class=""
                                                                   data-bs-toggle="tooltip"
                                                                   data-bs-placement="top"
                                                                   title="View Visa Copy">
                                                                    View file <i class="fa fa-eye"></i>

                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </h6>
                                                    </div>
                                                </div>
                                            @endif
                                            @if( !empty( $row->labour_card_no ) ||  !empty( $row->labour_card_copy ))
                                                <h6 class="mt-3">Labour Card</h6>
                                                <div class="row mb-2 border-bottom">
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Card Number
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->labour_card_no ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Issue
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->labour_card_issue ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Expiry
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->labour_card_expiry ?? 'N/A'}}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Uploaded Copy
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                            @if( $row && $row->labour_card_copy )
                                                                <a href="{{ $row->labour_card_copy}}" target="_blank"
                                                                   class=""
                                                                   data-bs-toggle="tooltip"
                                                                   data-bs-placement="top"
                                                                   title="View Copy">
                                                                    View file <i class="fa fa-eye"></i>

                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </h6>
                                                    </div>
                                                </div>
                                            @endif
                                            @if( !empty( $row->labour_contract_profession ) ||  !empty( $row->labour_contract_copy ))
                                                <h6 class="mt-3">Labour Contract</h6>
                                                <div class="row mb-2 border-bottom">
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Profession
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->labour_contract_profession ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Issue
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->labour_contract_issue ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Expiry
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->labour_contract_expiry ?? 'N/A'}}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Uploaded Copy
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                            @if( $row && $row->labour_contract_copy )
                                                                <a href="{{ $row->labour_contract_copy}}" target="_blank"
                                                                   class=""
                                                                   data-bs-toggle="tooltip"
                                                                   data-bs-placement="top"
                                                                   title="View Copy">
                                                                    View file <i class="fa fa-eye"></i>

                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </h6>
                                                    </div>

                                                </div>
                                            @endif
                                            @if( !empty( $row->policy_no ) )
                                                <h6 class="mt-3">Medical Insurance</h6>
                                                <div class="row mb-2 border-bottom">
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Policy Number
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->policy_no  }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Issue
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->policy_issue ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Expiry
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->policy_expiry ?? 'N/A'}}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Uploaded Copy
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                            @if( $row && $row->policy_copy )
                                                                <a href="{{ $row->policy_copy}}" target="_blank"
                                                                   class=""
                                                                   data-bs-toggle="tooltip"
                                                                   data-bs-placement="top"
                                                                   title="View Copy">
                                                                    View file <i class="fa fa-eye"></i>

                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </h6>
                                                    </div>

                                                </div>
                                            @endif
                                            @if( !empty( $row->license_no ) )
                                                <h6 class="mt-3">License Details</h6>
                                                <div class="row mb-2 border-bottom">
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            License Number
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->license_no  }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Issue
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->license_issue ?? 'N/A' }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Expiry
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $row->license_expiry ?? 'N/A'}}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <span class="d-inline-flex align-items-center">
                                                            Uploaded Copy
                                                        </span>
                                                        <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                            @if( $row && $row->license_copy )
                                                                <a href="{{ $row->license_copy}}" target="_blank"
                                                                   class=""
                                                                   data-bs-toggle="tooltip"
                                                                   data-bs-placement="top"
                                                                   title="View Copy">
                                                                    View file <i class="fa fa-eye"></i>

                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </h6>
                                                    </div>

                                                </div>
                                            @endif
                                            @php
                                                $otherDocsArr = isset($row->other_docs) ? json_decode($row->other_docs, true) : [];
                                            @endphp
                                            @if( !empty( $otherDocsArr ) )
                                                <h6 class="mt-3">Others</h6>
                                                @foreach( $otherDocsArr as $key => $doc)
                                                    <div class="row mb-2">
                                                        <div class="col-md-6">
                                                            <span class="d-inline-flex align-items-center">
                                                                Doc Title
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $doc['name'] ?? 'N/A' }}</h6>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Expiry
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">{{ $doc['expiry'] ?? 'N/A'}}</h6>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Uploaded Copy
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium fs-14 mt-1">
                                                                @if( $doc && !empty($doc['copy']))
                                                                    <a href="{{ Storage::url($doc['copy']) }}" target="_blank"
                                                                       class=""
                                                                       data-bs-toggle="tooltip"
                                                                       data-bs-placement="top"
                                                                       title="View Copy">
                                                                        View file <i class="fa fa-eye"></i>

                                                                    </a>
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </h6>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="accordion-item">
                                            <div class="accordion-header" id="headingTwo">
                                                <div class="accordion-button">
                                                    <div class="d-flex align-items-center flex-fill">
                                                        <h5 class="fs-16">Bank Information</h5>
                                                        <a href="#" class="btn btn-sm btn-icon ms-auto"
                                                           data-bs-toggle="modal"
                                                           data-bs-target="#edit_bank"><i class="ti ti-edit"></i></a>
                                                        <a href="#"
                                                           class="d-flex align-items-center collapse-arrow text-dark"
                                                           data-bs-toggle="collapse" data-bs-target="#primaryBorderTwo"
                                                           aria-expanded="true" aria-controls="primaryBorderTwo">
                                                            <i class="ti ti-chevron-down fs-18"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="primaryBorderTwo" class="accordion-collapse collapse show"
                                                 aria-labelledby="headingTwo">
                                                <div class="accordion-body">
                                                    @if( !empty( $row->bank_id ) )
                                                        <div>
                                                            <div class="mb-3">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                            Bank Name
                                                                        </h6>
                                                                    </div>
                                                                    <p class="text-dark">{{ $row->bank->name ?? 'N/A' }}</p>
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
                                                                    <p class="text-dark">{{ $row->account_number ?? 'N/A' }}</p>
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
                                                                    <p class="text-dark">{{ $row->iban_num ?? 'N/A' }}</p>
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
                                                                    <p class="text-dark">{{ $row->swift_code ?? 'N/A' }}</p>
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
                                                                    <p class="text-dark">{{ $row->branch_address ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p class="d-flex align-items-center justify-content-between">No
                                                            information found.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="accordion-item">
                                            <div class="accordion-header" id="headingTwo">
                                                <div class="accordion-button">
                                                    <div class="d-flex align-items-center flex-fill">
                                                        <h5 class="fs-16">Salary Information</h5>
                                                        <a href="#"
                                                           class="d-flex align-items-center collapse-arrow ms-auto text-dark"
                                                           data-bs-toggle="collapse" data-bs-target="#salaryInfo"
                                                           aria-expanded="true" aria-controls="salaryInfo">
                                                            <i class="ti ti-chevron-down fs-18"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="salaryInfo" class="accordion-collapse collapse show"
                                                 aria-labelledby="headingTwo">
                                                <div class="accordion-body">
                                                    @if( !empty( $row->gross_salary ) )
                                                        <div>
                                                            <div class="mb-3">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                            Basic Salary
                                                                        </h6>
                                                                    </div>
                                                                    <p class="text-dark">{{ $row->paid_currency ?? ''}} {{ $row->basic_salary ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                            Transport allowance
                                                                        </h6>
                                                                    </div>
                                                                    <p class="text-dark">{{ $row->paid_currency ?? ''}} {{ $row->transport_allowance ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                            Housing allowance
                                                                        </h6>
                                                                    </div>
                                                                    <p class="text-dark">{{ $row->paid_currency ?? ''}} {{ $row->housing_allowance ?? 'N/A' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                            Other allowances
                                                                        </h6>
                                                                    </div>
                                                                    <p class="text-dark">{{ $row->paid_currency ?? ''}} {{ $row->other_allowance ?? 0 }}</p>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div
                                                                    class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                            Gross Salary
                                                                        </h6>
                                                                    </div>
                                                                    <p class="text-dark fw-medium fs-18">{{ $row->paid_currency ?? ''}} {{ $row->gross_salary }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <p class="d-flex align-items-center justify-content-between">No
                                                            information found.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="accordion-item">
                                            <div class="accordion-header" id="headingEducation">
                                                <div class="accordion-button">
                                                    <div class="d-flex align-items-center flex-fill">
                                                        <h5 class="fs-16">Education Details</h5>
                                                        @can( $permissionEdit )
                                                            <a href="{{ route("{$routeName}.edit", $row->id) }}" class="btn btn-sm btn-icon ms-auto"><i class="ti ti-edit"></i></a>
                                                        @endcan
                                                        <a href="#"
                                                           class="d-flex align-items-center collapse-arrow text-dark"
                                                           data-bs-toggle="collapse" data-bs-target="#educationInfo"
                                                           aria-expanded="true" aria-controls="educationInfo">
                                                            <i class="ti ti-chevron-down fs-18"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="educationInfo" class="accordion-collapse collapse show"
                                                 aria-labelledby="headingEducation">
                                                <div class="accordion-body">
                                                    @php
                                                        $educationsArr = isset($row->educations) ? json_decode($row->educations , true) : [];
                                                    @endphp
                                                    @if( !empty( $educationsArr ) )
                                                        <div>
                                                            @foreach( $educationsArr as $key => $edu)
                                                                <div class="mb-3">
                                                                    <div
                                                                        class="d-flex align-items-start justify-content-between">
                                                                        <div>
                                                                            <span
                                                                                class="d-inline-flex align-items-center fw-normal">
																				{{ $edu['institute']  ?? '' }}
																			</span>
                                                                            <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                                {{ $edu['type']  ?? '' }}
                                                                            </h6>
                                                                        </div>
                                                                        <div>
                                                                            <p class="d-inline-flex align-items-center text-dark text-end"
                                                                               style="min-width: 70px;">{{ $edu['year']  ??  '' }}</p>
                                                                            @if( $edu && !empty($edu['copy']))
                                                                                <a href="{{ Storage::url($edu['copy']) }}"
                                                                                   target="_blank"
                                                                                   class=" d-inline-flex align-items-center me-1 mt-2"
                                                                                   data-bs-toggle="tooltip"
                                                                                   data-bs-placement="top"
                                                                                   title="View Copy">
                                                                                    View File
                                                                                </a>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <p class="d-flex align-items-center justify-content-between">No
                                                            information found.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="accordion-item">
                                            <div class="accordion-header" id="headingExperience">
                                                <div class="accordion-button">
                                                    <div class="d-flex align-items-center flex-fill">
                                                        <h5 class="fs-16">Experience</h5>
                                                        @can( $permissionEdit )
                                                            <a href="{{ route("{$routeName}.edit", $row->id) }}" class="btn btn-sm btn-icon ms-auto"><i class="ti ti-edit"></i></a>
                                                        @endcan
                                                        <a href="#"
                                                           class="d-flex align-items-center collapse-arrow text-dark"
                                                           data-bs-toggle="collapse" data-bs-target="#experienceInfo"
                                                           aria-expanded="true" aria-controls="experienceInfo">
                                                            <i class="ti ti-chevron-down fs-18"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="experienceInfo" class="accordion-collapse collapse show"
                                                 aria-labelledby="headingExperience">
                                                <div class="accordion-body">
                                                    @php
                                                        $workExperienceArr = isset($row->work_experience) ? json_decode($row->work_experience, true): [];
                                                    @endphp
                                                    @if( !empty( $workExperienceArr ) )
                                                        <div>
                                                            @foreach( $workExperienceArr as $key => $exp)
                                                                <div class="mb-3">
                                                                    <div
                                                                        class="d-flex align-items-start justify-content-between">
                                                                        <div>
                                                                            <h6 class="d-inline-flex align-items-center fs-14 fw-medium">
                                                                                {{ $exp['company']  ?? '' }}
                                                                            </h6>
                                                                            <span
                                                                                class="d-flex align-items-center text-dark bg-light mt-1 badge">
                                                                                <i class="ti ti-point-filled me-1"></i>{{ $exp['designation']  ?? '' }}
                                                                            </span>

                                                                        </div>
                                                                        <p class="text-dark text-end"
                                                                           style="min-width: 70px;">
                                                                            {{ $exp['start_date'] ? date('M Y', strtotime($exp['start_date'])) : '' }}
                                                                            -
                                                                            {{ $exp['end_date'] ? date('M Y', strtotime($exp['end_date'])) : '' }}
                                                                        </p>

                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <p class="d-flex align-items-center justify-content-between">No
                                                            information found.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Edit Employee -->
        <div class="modal fade" id="edit_employee">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="d-flex align-items-center">
                            <h4 class="modal-title me-2">Edit Basic Information</h4>
                        </div>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                                aria-label="Close">

                        </button>
                    </div>
                    <form method="POST" action="{{ route('employee.update.info', [$row->id]) }}">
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
                                            @if( $row && $row->profile_image )
                                                <img src="{{ $row->profile_image }}" class="img-fluid rounded-circle"
                                                     alt="{{ $row->full_name ?? '' }}"/>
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
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="gender" class="form-label">Gender <span
                                                class="text-danger"> *</span></label>
                                        <select name="gender" id="gender" class="form-select required-field"
                                                required="">
                                            @foreach( ['Select gender', 'Male', 'Female', 'Other'] as $gender )
                                                <option
                                                    value="{{ strtolower($gender) }}" {{ old('gender', $row->gender ?? '') == strtolower($gender) ? 'selected' : '' }}>{{ $gender }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Personal Email <span class="text-danger"> *</span></label>
                                        <input type="email" name="email" id="email"
                                               value="{{ $row->email ?? old('email') }}" placeholder="Email "
                                               class="form-control  required-field" aria-describedby="emailHelp"
                                               autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_phone" class="form-label">Phone Number <span
                                                class="text-danger"> *</span></label>
                                        <input type="tel" name="phone" id="field_phone"
                                               value="{{ $row->phone ?? old('phone') }}"
                                               class="form-control  required-field" aria-describedby="emailHelp"
                                               autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_alternate_phone" class="form-label">Alternate Phone<span
                                                class="text-danger"> *</span></label>
                                        <input type="tel" name="alternate_phone" id="field_alternate_phone"
                                               value="{{ $row->alternate_phone ??  old('alternate_phone') }}"
                                               class="form-control  " aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_home_address" class="form-label">Home Country Address <span
                                                class="text-danger"> *</span></label>
                                        <textarea name="home_address" id="field_home_address" class="form-control  "
                                                  aria-describedby="emailHelp"
                                                  autocomplete="off">{{  old('home_address', $row->home_address ?? '') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_current_address" class="form-label">Current Address <span
                                                class="text-danger"> *</span></label>
                                        <textarea name="current_address" id="field_current_address"
                                                  class="form-control  " aria-describedby="emailHelp"
                                                  autocomplete="off">{{  old('current_address', $row->current_address ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-light border me-2" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- /Edit Employee -->

        <!-- Edit Personal -->
        <div class="modal fade" id="edit_personal">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Personal Info</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                                aria-label="Close">
                        </button>
                    </div>
                    <form method="POST" action="{{ route('employee.update.info', [$row->id]) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="title" value="Personal Information">
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_national_id_no" class="form-label">National Id <span
                                                class="text-danger"> *</span></label>
                                        <input type="text" name="national_id_no" id="field_national_id_no"
                                               value="{{ $row->national_id_no ??  old('national_id_no') }}"
                                               placeholder="National id no " class="form-control  "
                                               aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_passport_no" class="form-label">Passport No <span
                                                class="text-danger"> *</span></label>
                                        <input type="text" name="passport_no" id="field_passport_no"
                                               value="{{ $row->passport_no ??  old('passport_no') }}"
                                               placeholder="Passport no " class="form-control  "
                                               aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="passport_expiry" class="form-label">Passport Expiry Date <span
                                                class="text-danger"> *</span></label>
                                        <div class="position-relative">
                                            <input type="date" name="passport_expiry" id="passport_expiry"
                                                   value="{{ $row->passport_expiry ??  old('passport_expiry') }}"
                                                   placeholder="dd/mm/yyyy" class="form-control "
                                                   aria-describedby="emailHelp" autocomplete="off">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="country_23222" class="form-label">Nationality <span
                                                class="text-danger"> *</span></label>
                                        <div class="selectBoxDropdown">
                                            <select class="form-select select2 basic-select2" id="country_23222"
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
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_religion" class="form-label">Religion</label>
                                        <select name="religion" id="field_religion"
                                                class="form-select select2 basic-select2">
                                            <option value="">Select an option</option>
                                            @foreach( $religions as $religion )
                                                <option
                                                    value="{{ $religion }}" {{ old('religion', $row->religion ?? '') == $religion ? 'selected' : '' }}>{{ $religion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_marital_status" class="form-label">Marital status <span
                                                class="text-danger"> *</span></label>
                                        <select name="marital_status" id="field_marital_status" class="form-select">
                                            @foreach( ['Select marital status ', 'Single', 'Married', 'Divorced', 'Widowed', 'Other'] as $mStatus )
                                                <option
                                                    value="{{ $mStatus }}" {{ old('marital_status', $row->marital_status ?? '') == $mStatus ? 'selected' : '' }}>{{ $mStatus }}</option>
                                            @endforeach
                                        </select>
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
        <!-- /Edit Personal -->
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
                    <form method="POST" action="{{ route('employee.update.emergency.contact', [$row->id]) }}">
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
                                                   value="{{ $row->emergency_contact_person ??  '' }}"
                                                   placeholder="Emergency contact person " class="form-control  "
                                                   aria-describedby="emailHelp" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="field_emergency_contact_relationship" class="form-label">Relationship </label>
                                            <input type="text" name="emergency_contact_relationship"
                                                   id="field_emergency_contact_relationship"
                                                   value="{{ $row->emergency_contact_relationship ??  old('emergency_contact_relationship') }}"
                                                   placeholder="Emergency contact relationship " class="form-control  "
                                                   aria-describedby="emailHelp" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="field_emergency_contact" class="form-label">Phone No 1 <span
                                                    class="text-danger"> *</span></label>
                                            <input type="tel" name="emergency_contact" id="field_emergency_contact"
                                                   value="{{ $row->emergency_contact ??  old('emergency_contact') }}"
                                                   class="form-control  " aria-describedby="emailHelp"
                                                   autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="emergency_home_phone" class="form-label">Phone No 2 </label>
                                            <input type="tel" name="emergency_home_phone"
                                                   id="field_emergency_home_phone"
                                                   value="{{ $row->emergency_home_phone ??  old('emergency_home_phone') }}"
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
                                               value="{{ $row->emergency_contact2_person ??  old('emergency_contact2_person') }}"
                                               placeholder="Emergency contact2 person " class="form-control  "
                                               aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_emergency_contact2_relationship" class="form-label">Relationship </label>
                                        <input type="text" name="emergency_contact2_relationship"
                                               id="field_emergency_contact2_relationship"
                                               value="{{ $row->emergency_contact2_relationship ??  old('emergency_contact2_relationship') }}"
                                               placeholder="Emergency contact2 relationship " class="form-control  "
                                               aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_emergency_contact2" class="form-label">Phone No 1 <span
                                                class="text-danger"> *</span></label>
                                        <input type="tel" name="emergency_contact2" id="field_emergency_contact2"
                                               value="{{ $row->emergency_contact2 ??  old('emergency_contact2') }}"
                                               class="form-control  " aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="field_emergency_contact2_home_phone" class="form-label">Phone No
                                            2 </label>
                                        <input type="tel" name="emergency_contact2_home_phone"
                                               id="field_emergency_contact2_home_phone"
                                               value="{{ $row->emergency_contact2_home_phone ??  old('emergency_contact2_home_phone') }}"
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
        <!-- Edit Bank -->
        <div class="modal fade" id="edit_bank">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Bank Details</h4>
                        <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"
                                aria-label="Close">
                        </button>
                    </div>
                    <form method="POST" action="{{ route('employee.update.bank', [$row->id]) }}">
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
                                            @include('partials.selectbox', ['values' => $groupedBanks, 'select_name' => 'bank_id'])
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="field_account_number" class="form-label">Bank account No <span
                                                class="text-danger"> *</span></label>
                                        <input type="text" name="account_number" id="field_account_number"
                                               value="{{ $row->account_number ??  old('account_number') }}"
                                               placeholder="Account number " class="form-control  "
                                               aria-describedby="emailHelp" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="field_iban_num" class="form-label">IFSC Code/IBAN <span
                                                class="text-danger"> *</span></label>
                                        <input type="text" name="iban_num" id="field_iban_num"
                                               value="{{ $row->iban_num ??  old('iban_num') }}"
                                               placeholder="AE460090000000123456789" class="form-control  "
                                               aria-describedby="emailHelp" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="field_branch_address" class="form-label">Branch Address <span
                                                class="text-danger"> *</span></label>
                                        <input type="text" name="branch_address" id="field_branch_address"
                                               value="{{ $row->branch_address ??  old('branch_address') }}"
                                               placeholder="Branch address " class="form-control  "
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
                                    url: '{{ route('employee.update.profile.image', [$row->id]) }}', // Change this to your upload endpoint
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
