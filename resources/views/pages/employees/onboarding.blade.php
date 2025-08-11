@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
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
                <div class="col-12 col-sm-4 col-lg-3">
                    <div class="card mb-4">
                        <div class="card-body">
                            @include('pages.employees.profile-cards.profile-image', ['imageSize' => 'xxxl'])
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-8 col-lg-5">
                    <div class="card mb-4">
                        <div class="card-body">
                            @include('pages.employees.profile-cards.employee-info')
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    @include('pages.employees.profile-cards.checklist')
                </div>
{{--                <div class="col-7">--}}
{{--                    <div class="card mb-4">--}}
{{--                        <div class="card-header d-flex align-items-center justify-content-between">--}}
{{--                            <h6 class="fs-14 mb-0">Basic information</h6>--}}
{{--                            <div class="d-flex">--}}
{{--                                <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"--}}
{{--                                   data-bs-target="#edit_employee"><i class="ti ti-edit"></i></a>--}}
{{--                                <a href="#"--}}
{{--                                   class="d-flex align-items-center collapse-arrow text-dark"--}}
{{--                                   data-bs-toggle="collapse" data-bs-target="#employeeBasicInfo"--}}
{{--                                   aria-expanded="true" aria-controls="employeeBasicInfo">--}}
{{--                                    <i class="ti ti-chevron-down fs-18"></i>--}}
{{--                                </a>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                        <div class="card-body collapse show" id="employeeBasicInfo">--}}
{{--                            @include('pages.employees.profile-cards.basic-info')--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-5">--}}
{{--                    <div class="card mb-4">--}}
{{--                        <div class="card-header d-flex align-items-center justify-content-between">--}}
{{--                            <h6 class="fs-14 mb-0">Bank information</h6>--}}
{{--                            <div class="d-flex">--}}
{{--                                <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"--}}
{{--                                   data-bs-target="#edit_bank"><i class="ti ti-edit"></i></a>--}}
{{--                                <a href="#"--}}
{{--                                   class="d-flex align-items-center collapse-arrow text-dark"--}}
{{--                                   data-bs-toggle="collapse" data-bs-target="#employeeBankInfo"--}}
{{--                                   aria-expanded="true" aria-controls="employeeBankInfo">--}}
{{--                                    <i class="ti ti-chevron-down fs-18"></i>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="card-body collapse show" id="employeeBankInfo">--}}
{{--                            @include('pages.employees.profile-cards.bank-info')--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="card mb-4">--}}
{{--                        <div class="card-header d-flex align-items-center justify-content-between">--}}
{{--                            <h6 class="fs-14 mb-0">Emergency Contact</h6>--}}
{{--                            <div class="d-flex">--}}
{{--                                <a href="javascript:void(0);" class="btn btn-icon btn-sm" data-bs-toggle="modal"--}}
{{--                                   data-bs-target="#edit_emergency"><i class="ti ti-edit"></i></a>--}}
{{--                                <a href="#"--}}
{{--                                   class="d-flex align-items-center collapse-arrow text-dark"--}}
{{--                                   data-bs-toggle="collapse" data-bs-target="#emergenctContactInfo"--}}
{{--                                   aria-expanded="true" aria-controls="emergenctContactInfo">--}}
{{--                                    <i class="ti ti-chevron-down fs-18"></i>--}}
{{--                                </a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="card-body collapse show" id="emergenctContactInfo">--}}
{{--                            @include('pages.employees.profile-cards.emergency-contact')--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>
            <!-- Onboarding Documents -->
            <div class="row mb-3">
                <div class="col-12">
                    <table id="obDataTable" class="table nowrap table-hover  align-middle dataTable no-footer">
                        <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Signed Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <h4 class="fs-16 mb-3">About ENTTEC</h4>
            <div class="row row-cols-1 row-cols-sm-3 row-cols-md-2 row-cols-lg-3 g-4 g-lg-4">
                <div class="col ">
                    <div class="position-relative rounded">
                        <img src="{{ Vite::image('how_to-thumb.png') }}" alt="How to Navigate" class="img-fluid rounded border">
                        <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                            <div class="d-flex justify-content-between px-4">
                                <div class="ms-2 ">
                                    <p class="mb-0 text-white">How to navigate the HR portal</p>
                                    <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y')  }}</span>
                                </div>
                                <div class="flex-grow-1 text-end"><a href="https://cdn.enttec.com/pdf/hr_portal/HR_Portal_Guide.pdf" target="_blank" class="btn btn-primary btn-sm">View</a></div>

                            </div>
                        </div>

                    </div>
                </div>
                <div class="col ">
                    <div class="position-relative rounded">
                        <img src="{{ Vite::image('company_brochure-cover-hd.png') }}" alt="Company Brochure" class="img-fluid rounded border">
                        <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                            <div class="d-flex justify-content-between px-4">
                                <div class="ms-2 ">
                                    <p class="mb-0 text-white">Company Brochure</p>
                                    <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y')  }}</span>
                                </div>
                                <div class="flex-grow-1 text-end"><a href="https://www.enttec.com/brochure" class="btn btn-primary btn-sm">View</a></div>

                            </div>
                        </div>
                        <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                    </div>
                </div>
                <div class="col ">
                    <div class="position-relative rounded">
                        <img src="{{ Vite::image('company_mission_vision-thumb.png') }}" alt="Company Mission & Vision" class="img-fluid rounded border">
                        <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                            <div class="d-flex justify-content-between px-4">
                                <div class="ms-2 ">
                                    <p class="mb-0 text-white">Company Mission & Vision</p>
                                    <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y')  }}</span>
                                </div>
                                <div class="flex-grow-1 text-end"><a href="https://cdn.enttec.com/pdf/hr_portal/ENTTEC_Company_Mission_Vision.pdf" class="btn btn-primary btn-sm">View</a></div>

                            </div>
                        </div>
                        <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                    </div>
                </div>
                <div class="col ">
                    <div class="position-relative rounded">
                        <img src="{{ Vite::image('company_policies-thumb.png') }}" alt="Company Policies" class="img-fluid rounded border">
                        <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                            <div class="d-flex justify-content-between px-4">
                                <div class="ms-2 ">
                                    <p class="mb-0 text-white">Company Policies</p>
                                    <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y')  }}</span>
                                </div>
                                <div class="flex-grow-1 text-end"><a href="{{ route('policy.list') }}" class="btn btn-primary btn-sm">View</a></div>

                            </div>
                        </div>
                        <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                    </div>
                </div>
                <div class="col ">
                    <div class="position-relative rounded">
                        <img src="{{ Vite::image('employee_directory-thumb.png') }}" alt="Employee Directory" class="img-fluid rounded border">
                        <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                            <div class="d-flex justify-content-between px-4">
                                <div class="ms-2 ">
                                    <p class="mb-0 text-white">Employee Directory</p>
                                    <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y')  }}</span>
                                </div>
                                <div class="flex-grow-1 text-end"><a href="{{ route('employee.directory') }}" class="btn btn-primary btn-sm">View</a></div>

                            </div>
                        </div>
                        <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                    </div>
                </div>
                <div class="col ">
                    <div class="position-relative rounded">
                        <img src="{{ Vite::image('uae_company_chart-thumb.png') }}" alt="Company Chart" class="img-fluid rounded border">
                        <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                            <div class="d-flex justify-content-between px-4">
                                <div class="ms-2 ">
                                    <p class="mb-0 text-white">Company Chart</p>
                                    <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y')  }}</span>
                                </div>
                                <div class="flex-grow-1 text-end"><a href="{{ route('employee.directory') }}" class="btn btn-primary btn-sm">View</a></div>

                            </div>
                        </div>
                        <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('custom-scripts-tail')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                function reindexTodos(container) {
                    container.find('.checklist-item').each(function (index) {
                        const group = container.data('group') || 'todos';

                        $(this).find('input[name$="[question]"]')
                            .attr('name', `${group}[${index}][question]`);

                        $(this).find('input[name$="[menu_order]"]')
                            .attr('name', `${group}[${index}][menu_order]`)
                            .val(index);

                        $(this).find('input[name$="[checked]"]')
                            .attr('name', `${group}[${index}][checked]`)
                            .val(index);
                    });
                }

                $('.edit-checklist').on('click', function () {
                    const $input = $(this).closest('form').find('input[name="title"]');
                    $input.addClass('bg-white').focus();

                    // Ensure focusout handler is not added multiple times
                    $input.off('focusout').on('focusout', function () {
                        $(this).removeClass('bg-white');
                    });
                });

                $('.card-title input[name="name"]').on('click', function () {
                    const $input = $(this);
                    $input.addClass('bg-light px-2').focus();

                    // Ensure focusout handler is not added multiple times
                    $input.off('focusout').on('focusout', function () {
                        $(this).removeClass('bg-light px-2');
                    });
                });


                $('.add-checklist').on('click', function () {
                    const container = $(this).closest('.todo-wrapper').find('.sortable-todos');
                    console.log(container);
                    const group = container.data('group') || 'todos';
                    const count = container.find('.checklist-item').length;

                    const newChecklist = `
                                <div class="checklist-item d-flex mb-2 align-items-center">
                                    <div class="drag-handle me-2" style="cursor: move;">
                                        <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="text" name="${group}[${count}][question]" class="form-control me-2" placeholder="To-do list" required>
                                    <input type="hidden" name="${group}[${count}][menu_order]" value="${count}">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-checklist">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>`;
                    container.append(newChecklist);
                    reindexTodos(container);
                });

                $('.add-todos').on('click', function () {
                    const container = $(this).closest('.todo-wrapper').find('.sortable-todos');
                    const group = container.data('group') || 'todos';
                    const count = container.find('.checklist-item').length;

                    const newChecklist = `
                                <div class="checklist-item d-flex mb-2 align-items-center rounded border p-2">
                                    <div class="drag-handle me-2 d-flex" style="cursor: move;">
                                    <span class="fa fa-ellipsis-vertical me-1"></span>
                                    <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="checkbox" name="${group}[${count}][checked]" class="form-check-input mt-0 me-1" value="1" required>
                                    <input type="text" name="${group}[${count}][question]" class="form-control-plaintext me-2" placeholder="To-do list" required>
                                    <input type="hidden" name="${group}[${count}][menu_order]" value="${count}">
                                    <button type="button" class="btn btn p-0 remove-checklist">
                                        <i class="fa fa-trash text-danger"></i>
                                    </button>
                                </div>`;
                    container.append(newChecklist);
                    reindexTodos(container);
                });

                $(document).on('click', '.remove-checklist', function () {
                    const container = $(this).closest('.sortable-todos');
                    const $form = $(this).closest('form');
                    const $item = $(this).closest('.checklist-item');
                    let $inputValue = $item.find('input[type=text]').val();
                    $item.remove();
                    if($form.hasClass('auto-submit-form') && $inputValue !== '') {
                        autoSubmitForm($form);
                    }
                    reindexTodos(container);
                });

                // Initialize all sortable-todos
                $('.sortable-todos').each(function () {
                    const container = $(this);
                    new Sortable(this, {
                        animation: 150,
                        handle: '.drag-handle',
                        ghostClass: 'sortable-ghost',
                        onEnd: () => reindexTodos(container)
                    });
                });


                // Store separate timers per form to avoid cross-form conflicts
                const submitTimers = new Map();

                $(document).on('input', '.auto-submit-form input[type="text"], .auto-submit-form textarea', function () {
                    const $form = $(this).closest('form');
                    const formId = $form[0]; // use DOM element as key

                    // Clear any existing timer for this form
                    clearTimeout(submitTimers.get(formId));

                    // Set new timer for 800ms after typing stops
                    const timer = setTimeout(() => autoSubmitForm($form), 2000);
                    submitTimers.set(formId, timer);
                });

                // For checkboxes, selects etc., submit immediately on change
                $(document).on('change', '.auto-submit-form input:not([type="text"]), .auto-submit-form select', function () {
                    const $thisEl = $(this);
                    const $form = $thisEl.closest('form');

                    // Remove item after checkbox checked
                    const container = $thisEl.closest('.sortable-todos');
                    const $item = $thisEl.closest('.checklist-item');

                    // Check if the checkbox is checked before removing the item
                    if ($thisEl.prop('checked')) {
                        $item.addClass('sr-only');
                    }

                    autoSubmitForm($form);

                    reindexTodos(container);
                });

                function autoSubmitForm($form) {
                    const formData = new FormData($form[0]);

                    $.ajax({
                        url: $form.attr('action'),
                        method: $form.attr('method'),
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function () {
                            // Optional: show loading spinner or disable form
                            $form.addClass('loading');
                        },
                        success: function (response) {
                            // Optional: show success message or update DOM
                            console.log('Form saved successfully', response);
                            if(response.success)
                                showToast(response.message, 'success');
                            if(response.error)
                                showToast(response.message, 'error');
                        },
                        error: function (xhr) {
                            console.error('Error saving form:', xhr.responseText);
                        },
                        complete: function () {
                            $form.removeClass('loading');
                        }
                    });
                }

                // Onboarding documents
                const obDataTableEl = $('#obDataTable');
                let obDataTable = obDataTableEl.DataTable({
                    processing: true,
                    serverSide: true,
                    paging: true,
                    info: false,
                    ordering: true,
                    searching: true,
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Onboarding documents'
                            }
                        },
                    },

                    ajax: function (data, callback, settings) {
                        setTimeout(function () {
                            $.ajax({
                                url: '{{ route('onboarding.documents', ['onboarding-document']) }}',
                                method: 'GET',
                                data: data,
                                success: function (response) {
                                    callback(response);
                                },
                                error: function (xhr) {
                                    console.error('Error loading data:', xhr);
                                }
                            });
                        }, 1000);
                    },
                    columns: [
                        { data: 'name', name: 'name' },
                        { data: 'signed_date', name: 'signed_date' },
                        { data: 'status', name: 'status'},
                        { data: 'action', name: 'action', orderable: false, searchable: false },
                    ],
                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = obDataTableEl.closest('.dt-container').find('.dt-paging');
                        const dtInfo = obDataTableEl.closest('.dt-container').find('.dt-info');
                        const dtLength = obDataTableEl.closest('.dt-container').find('.dt-length');

                        // Check if pagination is needed (i.e., more records than the items per page)
                        if (Math.ceil(settings._iRecordsDisplay / settings._iDisplayLength) < 2) {
                            // Hide pagination if only 1 page of records exists
                            dtPagination.hide();
                        } else {
                            dtPagination.show();
                        }

                        if (settings._iRecordsTotal <= settings._iDisplayLength) {
                            // Hide Info if only 1 page of records exists
                            //dtInfo.hide();
                            dtLength.hide();
                        } else {
                            dtInfo.show();
                            dtLength.show();
                        }

                        // Add column visibility button if it doesn't already exist
                        const layoutEnd = obDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                        const createButton = layoutEnd.find('.create-ob-documents');
                        if (createButton.length === 0) {
                            $(layoutEnd).append($('.create-ob-documents').show());
                        }
                    },
                });

                $(document).on('change', 'input[type="file"]', function () {
                    const $el = $(this);
                    const $maxFileSize = $el.data('max-size') ?? 1;
                    let file = this.files[0];
                    if (file) {
                        // Validate file type
                        const allowedTypes = [
                            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
                            'application/pdf',
                            'application/msword', // .doc
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
                            'text/plain' // .txt
                        ];

                        // Validate file type
                        if (!allowedTypes.includes(file.type)) {
                            showToast('Invalid file type. Allowed: PDF, DOC, DOCX, TXT, images.', 'error');
                            $el.val('');
                            return;
                        }

                        // Validate file size
                        if (file.size > $maxFileSize * 1024 * 1024) {
                            showToast('File too large. Max size: ' + $maxFileSize + 'MB.', 'error');
                            return;
                        }

                        // Prepare AJAX upload
                        const formData = new FormData();
                        formData.append('attachment', file);

                        const uploadUrl = $el.data('url');

                        const method = 'POST';

                        ajaxCall(formData, method, uploadUrl)
                            .done(function (response) {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                    console.log(obDataTable);
                                    obDataTable.ajax.reload();
                                } else {
                                    showToast(response.message, 'error');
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
                    }
                });

            });
        });
    </script>

@endsection
