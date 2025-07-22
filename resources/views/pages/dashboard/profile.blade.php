@extends('layouts.app')

@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
                <div class="text-end">
                    <div class="actions">
                        <a class="btn btn-outline-secondary btn-sm mb-2"
                           href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
                                class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="transform: none;">
            <div class="col-xl-4 theiaStickySidebar" style="position: relative; overflow: visible; box-sizing: border-box; min-height: 1px;">



                <div class="theiaStickySidebar" style="padding-top: 0px; padding-bottom: 1px; position: static; transform: none; top: 0px; left: 276px;"><div class="card card-bg-1">
                        <div class="card-body p-0">
								<span class="avatar avatar-xl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
									<img src="assets/img/users/user-13.jpg" class="w-auto h-auto" alt="Img">
								</span>
                            <div class="text-center px-3 pb-3 border-bottom">
                                <div class="mb-3">
                                    <h5 class="d-flex align-items-center justify-content-center mb-1">Stephan Peralt<i class="ti ti-discount-check-filled text-success ms-1"></i></h5>
                                    <span class="badge badge-soft-dark fw-medium me-2">
                                            <i class="ti ti-point-filled me-1"></i>Software Developer
                                        </span>
                                    <span class="badge badge-soft-secondary fw-medium">10+ years of Experience</span>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-id me-2"></i>
												Client ID
											</span>
                                        <p class="text-dark">CLT-0024</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-star me-2"></i>
												Team
											</span>
                                        <p class="text-dark">UI/UX Design</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-calendar-check me-2"></i>
												Date Of Join
											</span>
                                        <p class="text-dark">1st Jan 2023</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-calendar-check me-2"></i>
												Report Office
											</span>
                                        <div class="d-flex align-items-center">
												<span class="avatar avatar-sm avatar-rounded me-2">
													<img src="assets/img/profiles/avatar-12.jpg" alt="Img">
												</span>
                                            <p class="text-gray-9 mb-0">Doglas Martini</p>
                                        </div>
                                    </div>
                                    <div class="row gx-2 mt-3">
                                        <div class="col-6">
                                            <div>
                                                <a href="#" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#edit_employee"><i class="ti ti-edit me-1"></i>Edit Info</a>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div>
                                                <a href="chat.html" class="btn btn-primary w-100"><i class="ti ti-message-heart me-1"></i>Message</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6>Basic information</h6>
                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#edit_employee"><i class="ti ti-edit"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-phone me-2"></i>
											Phone
										</span>
                                    <p class="text-dark">(163) 2459 315</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-mail-check me-2"></i>
											Email
										</span>
                                    <a href="javascript:void(0);" class="text-info d-inline-flex align-items-center">perralt12@example.com<i class="ti ti-copy text-dark ms-2"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-gender-male me-2"></i>
											Gender
										</span>
                                    <p class="text-dark text-end">Male</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-cake me-2"></i>
											Birdthday
										</span>
                                    <p class="text-dark text-end">24th July 2000</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-map-pin-check me-2"></i>
											Address
										</span>
                                    <p class="text-dark text-end">1861 Bayonne Ave, <br> Manchester, NJ, 08759</p>
                                </div>
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <h6>Personal Information</h6>
                                    <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#edit_personal"><i class="ti ti-edit"></i></a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-e-passport me-2"></i>
											Passport No
										</span>
                                    <p class="text-dark">QRET4566FGRT</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-calendar-x me-2"></i>
											Passport Exp Date
										</span>
                                    <p class="text-dark text-end">15 May 2029</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-gender-male me-2"></i>
											Nationality
										</span>
                                    <p class="text-dark text-end">Indian</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-bookmark-plus me-2"></i>
											Religion
										</span>
                                    <p class="text-dark text-end">Christianity</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-hotel-service me-2"></i>
											Marital status
										</span>
                                    <p class="text-dark text-end">Yes</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-briefcase-2 me-2"></i>
											Employment of spouse
										</span>
                                    <p class="text-dark text-end">No</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-baby-bottle me-2"></i>
											No. of children
										</span>
                                    <p class="text-dark text-end">2</p>
                                </div>
                            </div>
                        </div>
                    </div><div class="d-flex align-items-center justify-content-between mb-2">
                        <h6>Emergency Contact Number</h6>
                        <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#edit_emergency"><i class="ti ti-edit"></i></a>
                    </div><div class="card">
                        <div class="card-body p-0">
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                            <span class="d-inline-flex align-items-center">
                                                Primary
                                            </span>
                                        <h6 class="d-flex align-items-center fw-medium mt-1">Adrian Peralt <span class="d-inline-flex mx-1"><i class="ti ti-point-filled text-danger"></i></span>Father</h6>
                                    </div>
                                    <p class="text-dark">+1 127 2685 598</p>
                                </div>
                            </div>
                            <div class="p-3 border-bottom">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                            <span class="d-inline-flex align-items-center">
                                                Secondry
                                            </span>
                                        <h6 class="d-flex align-items-center fw-medium mt-1">Karen Wills <span class="d-inline-flex mx-1"><i class="ti ti-point-filled text-danger"></i></span>Mother</h6>
                                    </div>
                                    <p class="text-dark">+1 989 7774 787</p>
                                </div>
                            </div>
                        </div>
                    </div><div class="resize-sensor" style="position: absolute; inset: 0px; overflow: hidden; z-index: -1; visibility: hidden;"><div class="resize-sensor-expand" style="position: absolute; left: 0; top: 0; right: 0; bottom: 0; overflow: hidden; z-index: -1; visibility: hidden;"><div style="position: absolute; left: 0px; top: 0px; transition: all; width: 439px; height: 1139px;"></div></div><div class="resize-sensor-shrink" style="position: absolute; left: 0; top: 0; right: 0; bottom: 0; overflow: hidden; z-index: -1; visibility: hidden;"><div style="position: absolute; left: 0; top: 0; transition: 0s; width: 200%; height: 200%"></div></div></div></div></div>
            <div class="col-xl-8">
                <div>
                    <div class="tab-content custom-accordion-items">
                        <div class="tab-pane active show" id="bottom-justified-tab1" role="tabpanel">
                            <div class="accordion accordions-items-seperate" id="accordionExample">
                                <div class="accordion-item">
                                    <div class="accordion-header" id="headingOne">
                                        <div class="accordion-button">
                                            <div class="d-flex align-items-center flex-fill">
                                                <h5>About Employee</h5>
                                                <a href="#" class="btn btn-sm btn-icon ms-auto" data-bs-toggle="modal" data-bs-target="#edit_employee"><i class="ti ti-edit"></i></a>
                                                <a href="#" class="d-flex align-items-center collapse-arrow collapsed" data-bs-toggle="collapse" data-bs-target="#primaryBorderOne" aria-expanded="false" aria-controls="primaryBorderOne">
                                                    <i class="ti ti-chevron-down fs-18"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="primaryBorderOne" class="accordion-collapse border-top collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample" style="">
                                        <div class="accordion-body mt-2">
                                            As an award winning designer, I deliver exceptional quality work and bring value to your brand! With 10 years of experience and 350+ projects completed worldwide with satisfied customers, I developed the 360° brand approach, which helped me to create numerous brands that are relevant, meaningful and loved.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header" id="headingTwo">
                                        <div class="accordion-button">
                                            <div class="d-flex align-items-center flex-fill">
                                                <h5>Bank Information</h5>
                                                <a href="#" class="btn btn-sm btn-icon ms-auto" data-bs-toggle="modal" data-bs-target="#edit_bank"><i class="ti ti-edit"></i></a>
                                                <a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBorderTwo" aria-expanded="false" aria-controls="primaryBorderTwo">
                                                    <i class="ti ti-chevron-down fs-18"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="primaryBorderTwo" class="accordion-collapse collapse border-top" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Bank Name
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">Swiz Intenational Bank</h6>
                                                </div>
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Bank account no
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">159843014641</h6>
                                                </div>
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                IFSC Code
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">ICI24504</h6>
                                                </div>
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Branch
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">Alabama USA</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header" id="headingThree">
                                        <div class="accordion-button">
                                            <div class="d-flex align-items-center justify-content-between flex-fill">
                                                <h5>Family Information</h5>
                                                <div class="d-flex">
                                                    <a href="#" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#edit_familyinformation"><i class="ti ti-edit"></i></a>
                                                    <a href="#" class="d-flex align-items-center collapse-arrow collapsed" data-bs-toggle="collapse" data-bs-target="#primaryBorderThree" aria-expanded="false" aria-controls="primaryBorderThree">
                                                        <i class="ti ti-chevron-down fs-18"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="primaryBorderThree" class="accordion-collapse border-top collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample" style="">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Name
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">Hendry Peralt</h6>
                                                </div>
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Relationship
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">Brother</h6>
                                                </div>
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Date of birth
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">25 May 2014</h6>
                                                </div>
                                                <div class="col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Phone
                                                            </span>
                                                    <h6 class="d-flex align-items-center fw-medium mt-1">+1 265 6956 961</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="accordion-item">
                                            <div class="row">
                                                <div class="accordion-header" id="headingFour">
                                                    <div class="accordion-button">
                                                        <div class="d-flex align-items-center justify-content-between flex-fill">
                                                            <h5>Education Details</h5>
                                                            <div class="d-flex">
                                                                <a href="#" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#edit_education"><i class="ti ti-edit"></i></a>
                                                                <a href="#" class="d-flex align-items-center collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBorderFour" aria-expanded="true" aria-controls="primaryBorderFour">
                                                                    <i class="ti ti-chevron-down fs-18"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="primaryBorderFour" class="accordion-collapse border-top collapse show" aria-labelledby="headingFour" data-bs-parent="#accordionExample" style="">
                                                    <div class="accordion-body">
                                                        <div>
                                                            <div class="mb-3">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
																				<span class="d-inline-flex align-items-center fw-normal">
																					Oxford University
																				</span>
                                                                        <h6 class="d-flex align-items-center mt-1">Computer Science</h6>
                                                                    </div>
                                                                    <p class="text-dark">2020 - 2022</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
																				<span class="d-inline-flex align-items-center fw-normal">
																					Cambridge University
																				</span>
                                                                        <h6 class="d-flex align-items-center mt-1">Computer Network &amp; Systems</h6>
                                                                    </div>
                                                                    <p class="text-dark">2016- 2019</p>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
																				<span class="d-inline-flex align-items-center fw-normal">
																					Oxford School
																				</span>
                                                                        <h6 class="d-flex align-items-center mt-1">Grade X</h6>
                                                                    </div>
                                                                    <p class="text-dark">2012 - 2016</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="accordion-item">
                                            <div class="row">
                                                <div class="accordion-header" id="headingFive">
                                                    <div class="accordion-button collapsed">
                                                        <div class="d-flex align-items-center justify-content-between flex-fill">
                                                            <h5>Experience</h5>
                                                            <div class="d-flex">
                                                                <a href="#" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#edit_experience"><i class="ti ti-edit"></i></a>
                                                                <a href="#" class="d-flex align-items-center collapse-arrow collapsed" data-bs-toggle="collapse" data-bs-target="#primaryBorderFive" aria-expanded="false" aria-controls="primaryBorderFive">
                                                                    <i class="ti ti-chevron-down fs-18"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="primaryBorderFive" class="accordion-collapse border-top collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample" style="">
                                                    <div class="accordion-body">
                                                        <div>
                                                            <div class="mb-3">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fw-medium">
                                                                            Google
                                                                        </h6>
                                                                        <span class="d-flex align-items-center badge bg-secondary-transparent mt-1"><i class="ti ti-point-filled me-1"></i>UI/UX Developer</span>
                                                                    </div>
                                                                    <p class="text-dark">Jan 2013 - Present</p>
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fw-medium">
                                                                            Salesforce
                                                                        </h6>
                                                                        <span class="d-flex align-items-center badge bg-secondary-transparent mt-1"><i class="ti ti-point-filled me-1"></i>Web Developer</span>
                                                                    </div>
                                                                    <p class="text-dark">Dec 2012- Jan 2015</p>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="d-flex align-items-center justify-content-between">
                                                                    <div>
                                                                        <h6 class="d-inline-flex align-items-center fw-medium">
                                                                            HubSpot
                                                                        </h6>
                                                                        <span class="d-flex align-items-center badge bg-secondary-transparent mt-1"><i class="ti ti-point-filled me-1"></i>Software Developer</span>
                                                                    </div>
                                                                    <p class="text-dark">Dec 2011- Jan 2012</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="contact-grids-tab p-0 mb-3">
                                            <ul class="nav nav-underline" id="myTab" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="info-tab2" data-bs-toggle="tab" data-bs-target="#basic-info2" type="button" role="tab" aria-selected="true">Projects</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="address-tab2" data-bs-toggle="tab" data-bs-target="#address2" type="button" role="tab" aria-selected="false" tabindex="-1">Assets</button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="tab-content" id="myTabContent3">
                                            <div class="tab-pane fade show active" id="basic-info2" role="tabpanel" aria-labelledby="info-tab2" tabindex="0">
                                                <div class="row">
                                                    <div class="col-md-6 d-flex">
                                                        <div class="card flex-fill mb-4 mb-md-0">
                                                            <div class="card-body">
                                                                <div class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                                                    <a href="project-details.html" class="flex-shrink-0 me-2">
                                                                        <img src="assets/img/social/project-03.svg" alt="Img">
                                                                    </a>
                                                                    <div>
                                                                        <h6 class="mb-1"><a href="project-details.html">World Health</a></h6>
                                                                        <div class="d-flex align-items-center">
                                                                            <p class="mb-0 fs-13">8 tasks</p>
                                                                            <p class="fs-13"><span class="mx-1"><i class="ti ti-point-filled text-primary"></i></span>15 Completed</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div>
                                                                            <span class="mb-1 d-block">Deadline</span>
                                                                            <p class="text-dark">31 July 2025</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div>
                                                                            <span class="mb-1 d-block">Project Lead</span>
                                                                            <a href="#" class="fw-normal d-flex align-items-center">
                                                                                <img class="avatar avatar-sm rounded-circle me-2" src="assets/img/profiles/avatar-01.jpg" alt="Img">
                                                                                Leona
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 d-flex">
                                                        <div class="card flex-fill mb-0">
                                                            <div class="card-body">
                                                                <div class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                                                    <a href="project-details.html" class="flex-shrink-0 me-2">
                                                                        <img src="assets/img/social/project-01.svg" alt="Img">
                                                                    </a>
                                                                    <div>
                                                                        <h6 class="mb-1 text-truncate"><a href="project-details.html">Hospital Administration</a></h6>
                                                                        <div class="d-flex align-items-center">
                                                                            <p class="mb-0 fs-13">8 tasks</p>
                                                                            <p class="fs-13"><span class="mx-1"><i class="ti ti-point-filled text-primary"></i></span>15 Completed</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div>
                                                                            <span class="mb-1 d-block">Deadline</span>
                                                                            <p class="text-dark">31 July 2025</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div>
                                                                            <span class="mb-1 d-block">Project Lead</span>
                                                                            <a href="#" class="fw-normal d-flex align-items-center">
                                                                                <img class="avatar avatar-sm rounded-circle me-2" src="assets/img/profiles/avatar-01.jpg" alt="Img">
                                                                                Leona
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="address2" role="tabpanel" aria-labelledby="address-tab2" tabindex="0">
                                                <div class="row">
                                                    <div class="col-md-12 d-flex">
                                                        <div class="card flex-fill">
                                                            <div class="card-body">
                                                                <div class="row align-items-center">
                                                                    <div class="col-md-8">
                                                                        <div class="d-flex align-items-center">
                                                                            <a href="project-details.html" class="flex-shrink-0 me-2">
                                                                                <img src="assets/img/products/product-05.jpg" class="img-fluid rounded-circle" alt="img">
                                                                            </a>
                                                                            <div>
                                                                                <h6 class="mb-1"><a href="project-details.html">Dell Laptop - #343556656</a></h6>
                                                                                <div class="d-flex align-items-center">
                                                                                    <p><span class="text-primary">AST - 001<i class="ti ti-point-filled text-primary mx-1"></i></span>Assigned on 22 Nov, 2022 10:32AM </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div>
                                                                            <span class="mb-1 d-block">Assigned by</span>
                                                                            <a href="#" class="fw-normal d-flex align-items-center">
                                                                                <img class="avatar avatar-sm rounded-circle me-2" src="assets/img/profiles/avatar-01.jpg" alt="Img">
                                                                                Andrew Symon
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="dropdown ms-2">
                                                                            <a href="javascript:void(0);" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                <i class="ti ti-dots-vertical"></i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                                                                <li>
                                                                                    <a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#asset_info">View Info</a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#refuse_msg">Raise Issue </a>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 d-flex">
                                                        <div class="card flex-fill mb-0">
                                                            <div class="card-body">
                                                                <div class="row align-items-center">
                                                                    <div class="col-md-8">
                                                                        <div class="d-flex align-items-center">
                                                                            <a href="project-details.html" class="flex-shrink-0 me-2">
                                                                                <img src="assets/img/products/product-06.jpg" class="img-fluid rounded-circle" alt="img">
                                                                            </a>
                                                                            <div>
                                                                                <h6 class="mb-1"><a href="project-details.html">Bluetooth Mouse  - #478878</a></h6>
                                                                                <div class="d-flex align-items-center">
                                                                                    <p><span class="text-primary">AST - 001<i class="ti ti-point-filled text-primary mx-1"></i></span>Assigned on 22 Nov, 2022 10:32AM </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <div>
                                                                            <span class="mb-1 d-block">Assigned by</span>
                                                                            <a href="#" class="fw-normal d-flex align-items-center">
                                                                                <img class="avatar avatar-sm rounded-circle me-2" src="assets/img/profiles/avatar-01.jpg" alt="Img">
                                                                                Andrew Symon
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="dropdown ms-2">
                                                                            <a href="javascript:void(0);" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                <i class="ti ti-dots-vertical"></i>
                                                                            </a>
                                                                            <ul class="dropdown-menu dropdown-menu-end p-3">
                                                                                <li>
                                                                                    <a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#asset_info">View Info</a>
                                                                                </li>
                                                                                <li>
                                                                                    <a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#refuse_msg">Raise Issue </a>
                                                                                </li>
                                                                            </ul>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            function scroll_to_class(element_class, removed_height) {
                var scroll_to = $(element_class).offset().top - removed_height;
                if ($(window).scrollTop() !== scroll_to) {
                    $("html, body").stop().animate({ scrollTop: scroll_to }, 0);
                }
            }

            function bar_progress(progress_line_object, direction) {
                var number_of_steps = progress_line_object.data("number-of-steps");
                var now_value = progress_line_object.data("now-value");
                var new_value = 0;
                if (direction === "right") {
                    new_value = now_value + 100 / number_of_steps;
                } else if (direction === "left") {
                    new_value = now_value - 100 / number_of_steps;
                }
                progress_line_object
                    .attr("style", "width: " + new_value + "%;")
                    .data("now-value", new_value);
            }


            jQuery(document).ready(function () {
                // calculate basic + transport_allowance = gross
                $(".calculate-salary").on("keyup", function () {
                    var basic = $(".basic_salary").val() || 0;
                    var transport_allowance = $(".transport_allowance").val() || 0;
                    var housing_allowance = $(".housing_allowance").val() || 0;
                    var other_allowance = $(".other_allowance").val() || 0;
                    var gross = parseFloat(basic) + parseFloat(transport_allowance) + parseFloat(housing_allowance) + parseFloat(other_allowance);
                    $(".gross_salary").val(gross);
                });

                // Form

                $(".employee-form fieldset:first").fadeIn("slow");

                $(".employee-form .required-field").on("focus", function () {
                    $(this).removeClass("input-error");
                });



                $(".employee-form-step").on("click", function () {
                    var $this = $(this);

                    // Get the step index that was clicked
                    var clicked_step_index = $this.index() - 1;
                    // Get the current active step index
                    var current_active_step = $(".employee-form-step.active");
                    var current_active_step_index = current_active_step.index() - 1;


                    // Get the corresponding fieldset based on the clicked step index
                    var fieldset = $(".employee-form fieldset").eq(clicked_step_index);


                    // Fade out the current active fieldset and show the clicked step's fieldset
                    $(".employee-form fieldset:visible").fadeOut(400, function() {
                        fieldset.fadeIn(400);  // Show the clicked step's fieldset

                        // Change the step's icons
                        $(".employee-form-step").removeClass("active");
                        $this.addClass("active");

                        // Determine the direction for progress bar movement
                        var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");
                        var number_of_steps = progress_line.data("number-of-steps");

                        var new_value = 0;
                        var now_value = 100 / number_of_steps;
                        var jumpStep = 0;

                        // If clicked step index is greater than the current active step, move the progress bar left
                        // If clicked step index is less, move the progress bar right
                        if (clicked_step_index > current_active_step_index) {
                            jumpStep = clicked_step_index - 1;
                            new_value = ( now_value * jumpStep ) + 100 / number_of_steps;
                            progress_line.data("now-value", new_value);
                            bar_progress(progress_line, "right");
                        } else if (clicked_step_index < current_active_step_index) {
                            jumpStep = clicked_step_index + 1 ;
                            new_value = ( now_value * jumpStep ) + 100 / number_of_steps;
                            progress_line.data("now-value", new_value);
                            bar_progress(progress_line, "left");
                        }

                        // Scroll to the form's start
                        scroll_to_class($("body"), 0);
                    });
                });


                // next step
                $(".employee-form .btn-next").on("click", function () {
                    var parent_fieldset = $(this).parents("fieldset");
                    var next_step = true;
                    // navigation steps / progress steps
                    var current_active_step = $(this)
                        .parents(".employee-form")
                        .find(".employee-form-step.active");
                    var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");
                    if (parent_fieldset.find("input[name=basic_salary]").length) {
                        let basic_salary = $("input[name=basic_salary]").val();
                        if (
                            basic_salary == "" ||
                            basic_salary == 0 ||
                            basic_salary == 0.0
                        ) {
                            $(this).addClass("input-error");
                            next_step = false;
                        }
                    }
                    // basic salary validation

                    // fields validation
                    parent_fieldset.find(".required-field").each(function () {
                        if ($(this).val() === "") {
                            $(this).addClass("input-error");
                            next_step = false;
                        } else {
                            $(this).removeClass("input-error");
                        }
                    });
                    // fields validation

                    if (next_step) {
                        parent_fieldset.fadeOut(400, function () {
                            // change icons
                            current_active_step
                                .removeClass("active")
                                .addClass("activated")
                                .next()
                                .addClass("active");
                            // progress bar
                            bar_progress(progress_line, "right");
                            // show next step
                            $(this).next().fadeIn();
                            // scroll window to beginning of the form
                            scroll_to_class($("body"), 0);
                        });
                    }
                });

                // previous step
                $(".employee-form .btn-previous").on("click", function () {
                    // navigation steps / progress steps
                    var current_active_step = $(this)
                        .parents(".employee-form")
                        .find(".employee-form-step.active");
                    var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");

                    $(this)
                        .parents("fieldset")
                        .fadeOut(400, function () {
                            // change icons
                            current_active_step
                                .removeClass("active")
                                .prev()
                                .removeClass("activated")
                                .addClass("active");
                            // progress bar
                            bar_progress(progress_line, "left");
                            // show previous step
                            $(this).prev().fadeIn();
                            // scroll window to beginning of the form
                            scroll_to_class($("body"), 0);
                        });
                });

                // submit
                $(".employee-form").on("submit", function (e) {
                    // fields validation
                    var valid = false;
                    var submitButton = this.querySelector('button[type="submit"], input[type="submit"]');
                    if (submitButton) {
                        submitButton.disabled = true;
                    }
                    $(this)
                        .find(".required-field")
                        .each(function () {
                            if ($(this).val() === "") {
                                e.preventDefault();
                                $(this).addClass("input-error");
                                valid = true;
                            } else {
                                $(this).removeClass("input-error");
                            }
                        });
                    // fields validation

                    if(valid){
                        showToast('Error: Please fill the required field first', 'error');
                        if (submitButton) {
                            submitButton.disabled = false;
                        }
                    }
                });

                //show and hide disability input
                $(".disabilities_desc").parent().closest(".cust_border").hide();
                if ($("input[type=radio][name=is_disable]").val() == 1) {
                    $(".disabilities_desc").parent().closest(".cust_border").show();
                } else {
                    $(".disabilities_desc").parent().closest(".cust_border").hide();
                }
                $("input[type=radio][name=is_disable]").change(function () {
                    if (this.value == 1) {
                        $(".disabilities_desc").parent().closest(".cust_border").show();
                    } else if (this.value == 0) {
                        $(".disabilities_desc").parent().closest(".cust_border").hide();
                    }
                });

                //js for salary calculation on employee create
                $("#gross, .deductions, #tax").keyup(function (event) {
                    let gross_amount = $("#gross").val() ? $("#gross").val() : 0;
                    let basic_percent = $("#basic").data("amount");
                    if (basic_percent) {
                        let basic_amount = ((gross_amount * basic_percent) / 100).toFixed(
                            2
                        );
                        $("#basic").val(basic_amount);
                    }

                    $(".allowances").each(function () {
                        let percent = $(this).data("amount");
                        if (percent > 0) {
                            let amount = ((gross_amount * percent) / 100).toFixed(2);
                            $(this).val(amount);
                        }
                    });

                    var deduction_amount = 0;
                    $(".deductions").each(function () {
                        let percent = $(this).data("amount");
                        if (percent > 0) {
                            let amount = ((gross_amount * percent) / 100).toFixed(2);
                            $(this).val(amount);
                        }
                        deduction_amount =
                            parseInt(deduction_amount) + parseInt($(this).val());
                    });

                    let tax = $("#tax").data("amount");
                    if (tax) {
                        let tax_amount = ((gross_amount * tax) / 100).toFixed(2);
                        $("#tax").val(tax_amount);
                    }

                    var net_amount = (
                        parseInt(gross_amount) -
                        (deduction_amount + parseInt($("#tax").val()))
                    ).toFixed(2);
                    $("#net_salary").val(net_amount);
                });

                var duty_type = $("#duty_type").find(":selected").val();
                if (duty_type == 3) {
                    $(".contractual").parent().parent().show();
                } else {
                    $(".contractual").parent().parent().hide();
                }
                $("#duty_type").on("change", function () {
                    if (this.value == 3) {
                        $(".contractual").parent().parent().show();
                    } else {
                        $("input.contractual").val("");
                        $(".contractual").parent().parent().hide();
                    }
                });

                // Event listener for changes in the voltage
                $(document).on('change', 'select[name="region_id"]', function () {
                    if ($(this).val() === '') return;
                    let $thisForm = $(this).parents('form');
                    $thisForm = $($thisForm);
                    var url = "{!! $routeGetShiftsRoute !!}";
                    var data = {
                        'region_id': $('select[name="region_id"]', $thisForm).val()
                    };

                    // Get the select element
                    var shiftSelect = $('select[name="shift_id"]', $thisForm);

                    // Disable the select box and show a loading option
                    shiftSelect.prop('disabled', true);
                    shiftSelect.html('<option>Loading...</option>');

                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(data, method, url)
                        .done(function (response) {
                        if (response.success && response.data) {
                            // Clear any previous options except the "Choose variant" option
                            shiftSelect.html('<option value=""> Choose shift </option>');

                            // Loop through the response values and append them as options
                            $.each(response.data, function (key, value) {
                                if (value) {
                                    console.log(value);
                                    shiftSelect.append($('<option>', {
                                        value: value.id, // You can set this as key or value as needed
                                        text: value.name
                                    }));
                                }
                            });

                            // Enable the dropdown
                            shiftSelect.prop('disabled', false);
                        } else {
                            console.log('No values found');
                            shiftSelect.html('<option value=""> No shifts available </option>'); // Show no voltage message
                        }
                    }).fail(function (xhr, status, error) {
                        if (xhr.status === 422) {
                            // Validation error
                            var errors = xhr.responseJSON.errors;
                            for (var field in errors) {
                                console.error('Error: ', errors[field].join(", "));
                                showToast('Error: ' + errors[field].join(", "), 'error');
                            }
                        } else {
                            console.error('Error: ', error);
                            showToast('Something went wrong!', 'error');
                        }
                    });
                });


            }); // Jquery Ready

        }); // DOMContentLoaded
    </script>
@endsection
