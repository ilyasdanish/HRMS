@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">
                @can($permissionCreate)
                    <a class="btn btn-primary btn-sm create-leave" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                       data-bs-row-id=""
                       data-bs-from=""
                       data-bs-to=""
                       data-bs-duration=""
                       data-bs-employee="{{ $isSelf ? $currentEmployee->id : '' }}"
                       data-bs-type=""
                       data-bs-reason=""
                       data-bs-days=""
                       data-bs-attachments=""
                       href="{{ e($routeCreate) }}"
                    >
                        <i class="fa-sharp fa-solid fa-paper-plane"></i> Apply for leave
                    </a>
                @endcan
            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link resizeWindow {{ !$isCalendar ? 'active' : '' }}" id="nav-leaves-tab" data-bs-toggle="tab" data-bs-target="#leaves" type="button" role="tab" aria-controls="nav-leaves" aria-selected="true">Overview</button>
            <button class="nav-link resizeWindow {{ $isCalendar ? 'active' : '' }}" id="nav-leave-calendar-tab" data-bs-toggle="tab" data-bs-target="#leave-calendar" type="button" role="tab" aria-controls="nav-leave-calendar" aria-selected="true">Leave Calendar</button>

            <a href="{{ route('holidays.employee', ['employee']) }}" class="nav-link" id="nav-holidays-tab"  type="button" role="tab" aria-controls="nav-holidays" aria-selected="true">Holidays</a>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade {{ !$isCalendar ? 'show active' : '' }} " id="leaves" role="tabpanel" aria-labelledby="nav-leaves-tab">
            <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th width="50px">No</th>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>Submit On</th>
                    <th>From</th>
                    <th>To</th>
                    <th>No of Days</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th>Attachment?</th>

                    <th style="max-width: 150px;">Action</th>
                </tr>
                </thead>
            </table>

        </div>
        <div class="tab-pane fade {{ $isCalendar ? 'show active' : '' }} pt-4" id="leave-calendar" role="tabpanel" aria-labelledby="nav-leave-calendar-tab">
            <div class="calendar w-100 h-100" data-url="{{ route('calendar.leaves') }}" data-title="{{ $currentEmployee->department?->name }}" ></div>
        </div>
    </div>

    <div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
        <form method="POST" action="{{ e($routeSave) }}" enctype="multipart/form-data"  class="needs-validation">
            <input name="row_id" type="hidden">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12 {{ $isSelf ? 'sr-only2' : '' }}">
                                <div class="mb-3">
                                    <label class="form-label">Employee Name</label>
                                    <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" required>
                                        <option value="">All</option>
                                        @foreach( $employees as $employee )
                                            <option value="{{ $employee->id }}" data-joinDate="{{ $employee->meta_fields['joining_date'] }}" data-region-id="{{ $employee->meta_fields['region_id'] }}">
                                                {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Leave Type</label>
                                    <select name="leave_type_id" class="form-select select2 basic-select2" id="leave_type_id" required>
                                        <option value="">All</option>
                                        @foreach( $types as $type )
                                            <option
                                                data-medical="{{ $type->conditions->first()?->medical_certificate_required  }}"
                                                data-allocation="{{ $type->allocation  }}"
                                                value="{{ $type->id }}"
                                            >
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="join_date" class="form-label">Join Date </label>
                                    <div class="position-relative">
                                        <input name="join_date" id="join_date" value="{{ $isSelf ?  $currentEmployee->meta_fields['joining_date'] : '' }}" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 leaves">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="balance" class="form-label">Balance</label>
                                        <div class="position-relative">
                                            <input name="balance" id="balance" type="text" class="form-control" placeholder="0" disabled>
                                        </div>

                                    </div>
                                    <div class="col-6">
                                        <label for="taken" class="form-label">Taken</label>
                                        <div class="position-relative">

                                            <input name="taken" id="taken" type="text" class="form-control" placeholder="0" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">From </label>
                                    <div class="position-relative">
                                        <input name="start_date" id="start_date" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">To </label>
                                    <div class="position-relative">
                                        <input name="end_date" id="end_date" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="position-relative">
                                        <input name="request_days" id="request_days" type="text" class="form-control" value="0" disabled="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <select name="duration" id="duration" class="form-select" >
                                        <option value="">Select</option>
                                        <option value="full_day">Full Day</option>
                                        <option value="half_day">Half Day</option>
                                        {{--                                        <option value="first_half">First Half</option>--}}
                                        {{--                                        <option value="second_half">Second Half</option>--}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 is_medical_certificate_required d-none">
                                <div class="mb-3">
                                    <label for="attachments" class="form-label">Medical certificate (if any)</label>
                                    <input type="file" class="form-control" name="attachments[]" id="attachments" multiple/>
                                    <div class="files"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="reason" class="form-label">Reason</label>
                                    <textarea name="reason" id="reason" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

    <?php $__env->startSection('custom-scripts-tail'); ?>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        const typesJson = @json( $types ); // loaded from controller
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const dataTableEl = $('#dataTable');
            const dataTable = dataTableEl.DataTable({
                processing: true,
                serverSide: true,
                search: {
                    return: true,
                },
                layout: {
                    topEnd: {
                        search: {
                            placeholder: 'Type search here...'
                        }
                    },
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Leave Overview'
                        }
                    },
                },

                paging: true,
                info: true,
                ordering:  true,
                ajax: function (data, callback, settings) {
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ e($routeGetData) }}',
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
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'employee', name: 'employee', visible: {{ $isSelf ? 'false' : 'true' }}},
                    { data: 'type', name: 'type'},
                    { data: 'submit_date', name: 'submit_date' },
                    { data: 'from', name: 'from' },
                    { data: 'to', name: 'to'},
                    { data: 'days', name: 'days'},
                    { data: 'balance', name: 'balance', orderable: false, searchable: false },
                    { data: 'status', name: 'status'},
                    { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: "text-end"}
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableEl.closest('.dt-container').find('.dt-length');

                    // Check if pagination is needed (i.e., more records than the items per page)
                    if (Math.ceil(settings._iRecordsDisplay / settings._iDisplayLength) < 2) {
                        // Hide pagination if only 1 page of records exists
                        dtPagination.hide();
                    }else{
                        dtPagination.show();
                    }

                    if (settings._iRecordsTotal <= settings._iDisplayLength) {
                        // Hide Info if only 1 page of records exists
                        //dtInfo.hide();
                        dtLength.hide();
                    }else{
                        dtInfo.show();
                        dtLength.show();
                    }

                    // Add column visibility button if it doesn't already exist
                    const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const filters = layoutEnd.find('.leave-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.leave-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-leave');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-leave').show());
                    }
                },
                error: function (xhr, error, thrown) {
                    console.error('DataTables AJAX Error:', {
                        status: xhr.status,
                        message: xhr.responseText,
                        error,
                        thrown
                    });
                    //alert('Failed to load data. Check console for details.');
                    showToast('Failed to load data. Check console for details.', 'error');
                },
            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');

            });


            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });

            @if( !empty($newForm))
            hideBootstrapModel(addEditFormModal, 'show');
            @endif
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const button = event.relatedTarget;
                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const employee = button.getAttribute('data-bs-employee');
                const type = button.getAttribute('data-bs-type');
                const from = button.getAttribute('data-bs-from');
                const to = button.getAttribute('data-bs-to');
                const duration = button.getAttribute('data-bs-duration');
                const reason = button.getAttribute('data-bs-reason');
                const days = button.getAttribute('data-bs-days');
                const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments

                // Select modal elements
                const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputEmployee = addEditFormModal.querySelector('select[name="employee_id"]');
                const modalBodyInputType = addEditFormModal.querySelector('select[name="leave_type_id"]');
                const modalBodyInputFrom = addEditFormModal.querySelector('input[name="start_date"]');
                const modalBodyInputTo = addEditFormModal.querySelector('input[name="end_date"]');
                const modalBodyInputDuration = addEditFormModal.querySelector('select[name="duration"]');
                const modalBodyInputReason = addEditFormModal.querySelector('textarea[name="reason"]');
                const modalBodyInputRequestDays = addEditFormModal.querySelector('input[name="request_days"]');
                const modalBodyInputAttachments = addEditFormModal.querySelector('input[name="attachments[]"]');
                const joinDateEl = addEditFormModal.querySelector('input[name="join_date"]');
                const modalBodyFilesDiv = addEditFormModal.querySelector('.files');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputType.value = type ?? "";
                modalBodyInputFrom.value = from ?? "";
                modalBodyInputTo.value = to ?? "";
                modalBodyInputDuration.value = duration ?? "";
                modalBodyInputReason.value = reason ?? "";
                modalBodyInputRequestDays.value = days ?? "";
                modalBodyInputAttachments.value = null;

                // Trigger change events for select2
                $(modalBodyInputEmployee).trigger('change');
                $(modalBodyInputType).trigger('change');

                const selectedOption = $(modalBodyInputType).find('option:selected')[0];
                const medical = selectedOption ? selectedOption.getAttribute('data-medical') : null;

                // Show or hide the medical certificate input
                if (parseInt(medical)) {
                    $('.is_medical_certificate_required').removeClass('d-none');
                } else {
                    $('.is_medical_certificate_required').addClass('d-none');
                }



                const selectedEmployeeOption = $(modalBodyInputEmployee).find('option:selected')[0];
                let regionId = selectedEmployeeOption ? modalBodyInputEmployee.getAttribute('data-region-id') : null;

                if(!regionId)
                    regionId = '{{ $currentRegion }}';

                const joinDate = selectedEmployeeOption.getAttribute('data-joinDate');
                if(joinDate != ''){
                    joinDateEl.value = joinDate
                }else{
                    selectedEmployeeOption.value = '';
                }

                loadTypesForRegion(regionId, type);


                // Enable submit button
                submitButton.disabled = false;

                $(modalBodyInputEmployee).trigger('change');
                $(modalBodyInputType).trigger('change');

                // Handle file attachments
                modalBodyFilesDiv.innerHTML = ""; // Clear previous files
                if (attachments) {
                    try {
                        const files = JSON.parse(attachments); // Parse JSON string
                        // Define a mapping of file extensions to Font Awesome icons
                        // Define a mapping of file extensions to Font Awesome icons and Bootstrap alert colors
                        const fileTypes = {
                            'pdf': { icon: 'fa-file-pdf', color: 'alert-danger' },
                            'doc': { icon: 'fa-file-word', color: 'alert-primary' },
                            'docx': { icon: 'fa-file-word', color: 'alert-primary' },
                            'xls': { icon: 'fa-file-excel', color: 'alert-success' },
                            'xlsx': { icon: 'fa-file-excel', color: 'alert-success' },
                            'ppt': { icon: 'fa-file-powerpoint', color: 'alert-warning' },
                            'pptx': { icon: 'fa-file-powerpoint', color: 'alert-warning' },
                            'txt': { icon: 'fa-file-alt', color: 'alert-secondary' },
                            'jpg': { icon: 'fa-file-image', color: 'alert-info' },
                            'jpeg': { icon: 'fa-file-image', color: 'alert-info' },
                            'png': { icon: 'fa-file-image', color: 'alert-info' },
                            'gif': { icon: 'fa-file-image', color: 'alert-info' },
                            'zip': { icon: 'fa-file-archive', color: 'alert-dark' },
                            'rar': { icon: 'fa-file-archive', color: 'alert-dark' },
                            'mp3': { icon: 'fa-file-audio', color: 'alert-light' },
                            'wav': { icon: 'fa-file-audio', color: 'alert-light' },
                            'mp4': { icon: 'fa-file-video', color: 'alert-success' },
                            'avi': { icon: 'fa-file-video', color: 'alert-success' },
                            'mov': { icon: 'fa-file-video', color: 'alert-success' },
                            'default': { icon: 'fa-file', color: 'alert-secondary' } // Default icon and color
                        };

                        files.forEach((file, index) => {
                            const fileUrl = `${file.path}`; // Adjust if your file storage path is different
                            const fileName = file.filename;
                            const fileId = file.id;
                            const fileType = file.filetype.toLowerCase(); // Convert to lowercase for consistency

                            // Get the Font Awesome icon and alert color based on the file extension
                            const fileData = fileTypes[fileType] || fileTypes['default'];

                            const fileItem = document.createElement("div");
                            fileItem.classList.add("file-item");
                            fileItem.innerHTML = `
                                <div class="alert ${fileData.color} alert-dismissible fade show mt-3" role="alert">
                                    <i class="fa fa-xl ${fileData.icon}"></i> <!-- Dynamic FontAwesome icon -->
                                    <a href="${fileUrl}" target="_blank">${fileName}</a>
                                    <a class="btn-close remove-file" data-bs-id="${fileId}" aria-label="Close"></a>
                                </div>
                            `;

                            modalBodyFilesDiv.appendChild(fileItem);
                        });


                    } catch (error) {
                        console.error("Error parsing attachments:", error);
                    }
                }

                // Event delegation for removing files
                $(document).on("click", '.remove-file', function (event) {
                    if (event.target.classList.contains("remove-file")) {
                        const fileItem = event.target.closest(".file-item");
                        const fileId = event.target.getAttribute("data-bs-id");

                        // Remove the file from the UI
                        fileItem.remove();
                        const url = '{{ $routeDeleteAttachment }}'.replace('attachment_id', fileId);
                        var method = 'DELETE';
                        var formData = [];
                        ajaxCall(formData, method, url)
                            .done((response) => {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                    dataTable.ajax.reload();
                                } else {
                                    showToast(response.message, 'error');
                                }
                            })
                            .fail((xhr, status, error) => {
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


            const startDateInput = document.getElementById("start_date");
            const endDateInput = document.getElementById("end_date");
            const leaveTypeId = document.getElementById("leave_type_id");
            const employeeIdEl = document.getElementById("employee_id");
            const joinDateEl = document.getElementById("join_date");
            const balanceEl = document.getElementById("balance");
            const takenEl = document.getElementById("taken");
            const balanceLabel = document.querySelector('label[for="balance"]');

            function calculateDaysBetween() {
                const startDateInput = document.getElementById("start_date");
                const endDateInput = document.getElementById("end_date");
                const requestDaysInput = document.getElementById("request_days");

                const startDate = new Date(startDateInput.value);
                const endDate = new Date(endDateInput.value);

                if (!isNaN(startDate) && !isNaN(endDate)) {
                    let daysDifference = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)); // Convert ms to days

                    // Ensure the minimum leave duration is 1 day
                    requestDaysInput.value = daysDifference >= 0 ? daysDifference + 1 : 1;
                }
            }

            startDateInput.addEventListener("change", calculateDaysBetween);
            endDateInput.addEventListener("change", calculateDaysBetween);

            $(leaveTypeId).on('select2:select', function (e) {
                const selectedOption = e.params.data.element;
                const medical = selectedOption.getAttribute('data-medical');
                if(parseInt(medical)){
                    $('.is_medical_certificate_required').removeClass('d-none');
                }else{
                    $('.is_medical_certificate_required').addClass('d-none');
                }
                changeLeaveType();
            });

            $(employeeIdEl).on('select2:select', function (e) {
                const selectedOption = e.params.data.element;
                const joinDate = selectedOption.getAttribute('data-joinDate');
                const regionId = selectedOption.getAttribute('data-region-id');
                if(joinDate != ''){
                    joinDateEl.value = joinDate
                }else{
                    joinDateEl.value = '';
                }

                changeLeaveType();
                loadTypesForRegion(regionId);
            });

            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                console.log('Form submitted');
                submitButton.disabled = true;
                $('html').addClass('loader');
                var selectBoxDropdown = modalForm.querySelector('.selectBoxDropdown');
                var url = modalForm.getAttribute('action');

                // Create a FormData object
                var formData = new FormData(modalForm);
                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            dataTable.ajax.reload();
                            // select2Initialize();
                            console.log(addEditFormModal);
                            hideBootstrapModel(addEditFormModal, 'hide');
                            submitButton.disabled = false;
                            modalForm.reset();
                            modalForm.classList.remove('was-validated');
                        } else {
                            showToast(response.message, 'error');
                            submitButton.disabled = false;
                        }
                    })
                    .fail((xhr, status, error) => {
                        $('html').removeClass('loader');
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
                        submitButton.disabled = false;
                    });
            }); // form closed
            function changeLeaveType(){
                if(!employeeIdEl.value || !leaveTypeId.value) {
                    return;
                }

                const url = '{{ $routeCheckBalance }}';

                // Create a FormData object
                const formData = {
                    'employee_id': employeeIdEl.value,
                    'leave_type_id': leaveTypeId.value
                };
                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.status) {
                            takenEl.value = response.taken;
                            if(response.remaining_full_pay_days || response.remaining_half_pay_days || response.remaining_no_pay_days){
                                if(response.remaining_full_pay_days) {
                                    balanceEl.value = response.remaining_full_pay_days;
                                    balanceLabel.innerText = 'Balance';
                                }else if(response.remaining_half_pay_days) {
                                    balanceEl.value = response.remaining_half_pay_days;
                                    balanceLabel.innerText = 'Half Pay Balance';
                                }else if(response.remaining_no_pay_days) {
                                    balanceEl.value = response.remaining_no_pay_days;
                                    balanceLabel.innerText = 'No Pay Balance';
                                }else
                                    balanceEl.value = 0;
                            }else{
                                balanceLabel.innerText = 'Balance';
                                balanceEl.value = response.balance;
                            }

                        } else {
                            showToast(response.message, 'error');
                            submitButton.disabled = false;
                        }
                    })
                    .fail((xhr, status, error) => {
                        $('html').removeClass('loader');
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
                        submitButton.disabled = false;
                    });
            }
            function loadTypesForRegion(regionId, currentTypeId = '') {

                const $typeSelect = $(leaveTypeId);
                $typeSelect.empty().append('<option value="">Select a Type</option>');

                const matchingTypes = typesJson.filter(type => {
                    if (!type.conditions || type.conditions.length === 0) return true;

                    const hasGlobalCondition = type.conditions.some(condition =>
                        !condition.regions || condition.regions.length === 0
                    );

                    const hasRegionMatch = type.conditions.some(condition =>
                        condition.regions && condition.regions.some(region => region.id === regionId)
                    );

                    return hasGlobalCondition || hasRegionMatch;
                });

                if (matchingTypes.length > 0) {
                    matchingTypes.forEach(type => {
                        const selected = type.id === currentTypeId ? 'selected' : '';

                        // Safely get values
                        const allocation = type.allocation ?? '';
                        const medical = type.conditions?.[0]?.medical_certificate_required ?? '';

                        // Build option HTML
                        const optionHtml = `
                                            <option
                                                value="${type.id}"
                                                data-allocation="${allocation}"
                                                data-medical="${medical}"
                                                ${selected}
                                            >
                                                ${type.name}
                                            </option>`;

                        $typeSelect.append(optionHtml);
                    });

                    $typeSelect.select2().trigger('change');
                } else {
                    $typeSelect.val('').trigger('change');
                }
            }

            // Select all elements with class 'resizeWindow'
            document.querySelectorAll('.resizeWindow').forEach(el => {
                el.addEventListener('click', () => {
                    // Dispatch the window resize event
                    window.dispatchEvent(new Event('resize'));
                });
            });


        });
    });
</script>
@endsection
