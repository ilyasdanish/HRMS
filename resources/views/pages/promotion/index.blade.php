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
                        @can( $permissionCreate )
                            <a class="btn btn-success btn-sm addPopupButton" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                               data-bs-row-id=""
                               data-bs-from-department=""
                               data-bs-to-department=""
                               data-bs-from-position=""
                               data-bs-to-position=""
                               data-bs-date=""
                               data-bs-employee=""
                               data-bs-salary=""
                               data-bs-status="1"
                               data-bs-attachments=""
                               href="{{ e($routeCreate) }}"
                            >
                                <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table id="dataTable" class="table table-hover table-bordered  align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>Promoted Employee</th>
                    <th>Department From</th>
                    <th>Department To</th>
                    <th>Designation From</th>
                    <th>Designation To</th>
                    <th>Salary Increment</th>
                    <th>Promotion Date</th>
{{--                    <th>Submited by</th>--}}
{{--                    <th>Approved by</th>--}}
                    <th>Status</th>
                    <th>Attachments?</th>
                    <th width="120px" class="text-center">Action</th>
                </tr>
                </thead>
            </table>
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
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Promotion For</label>
                                    <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" required>
                                        <option value="">All</option>
                                        @foreach( $employees as $employee )
                                            <option value="{{ $employee->id }}" data-department="{{ $employee->department_id ?? '' }}" data-position="{{ $employee->position_id ?? '' }}">
                                                {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="from_department_id" class="form-label">From Department</label>
                                    <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                                         data-bs-ajax-method="GET">
                                        @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'from_department_id'])
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="to_department_id" class="form-label">To Department</label>
                                    <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                                         data-bs-ajax-method="GET">
                                        @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'to_department_id'])
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="from_position_id" class="form-label">Promotion From</label>
                                    <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                                         data-bs-ajax-method="GET">
                                        @include('partials.selectbox', ['values' => $groupedPositions, 'select_name' => 'from_position_id'])
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="to_position_id" class="form-label">Promotion To</label>
                                    <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                                         data-bs-ajax-method="GET">
                                        @include('partials.selectbox', ['values' => $groupedPositions, 'select_name' => 'to_position_id'])
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="salary_increment" class="form-label">Salary Increment</label>
                                    <div class="position-relative">
                                        <input name="salary_increment" id="salary_increment" type="number" class="form-control" placeholder="0.00">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="promotion_date" class="form-label">Promotion Date</label>
                                    <div class="position-relative">
                                        <input name="promotion_date" id="promotion_date" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="promotion_date" class="form-label">Upload</label>
                                    <div class="position-relative">
                                        <input name="attachments[]" id="attachments" type="file" class="form-control" multiple>
                                    </div>
                                    <div class="files"></div>
                                </div>
                            </div>
                            @if( $canApprove )
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <div class="position-relative toggle-status">
                                            <input type="checkbox"
                                                   name="status"
                                                   id="status"
                                                   data-height="35"
                                                   data-width="90"
                                                   data-toggle="toggle"
                                                   data-onvalue="1"
                                                   data-offvalue="0"
                                                   data-onlabel="Approved"
                                                   data-offlabel="Pending"
                                                   data-onstyle="success"
                                                   data-offstyle="danger"
                                                   data-size="sm"
                                            />
                                        </div>
                                    </div>
                                </div>
                            @endif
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

@section('custom-scripts-tail')
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const dataTableEl = $('#dataTable');
            const dataTable = dataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                language: {
                    searchBuilder: {
                        title: false,
                        add: 'Filter +',
                    },
                    entries: {
                        _: 'promotions',
                        1: 'promotion'
                    }
                },
                ajax: '{{ e($routeGetData) }}',
                columns: [
                    { data: 'employee', name: 'employee'},
                    { data: 'fromDepartment', name: 'fromDepartment'},
                    { data: 'toDepartment', name: 'toDepartment' },
                    { data: 'fromPosition', name: 'fromPosition' },
                    { data: 'toPosition', name: 'toPosition'},
                    { data: 'salaryIncrement', name: 'salaryIncrement'},
                    { data: 'date', name: 'date'},
                    { data: 'status', name: 'status'},
                    { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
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
                },

            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
                // dataTable.columns().every(function() {
                //
                //     var column = this;
                //     var allEmpty = column
                //         .data()
                //         .toArray()
                //         .every(function(value) {
                //             return value === null || value === "" || value === undefined;
                //         });
                //
                //     if (allEmpty) {
                //         column.visible(false);
                //     }else{
                //         column.visible(true);
                //     }
                // });


            });



            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const employee = button.getAttribute('data-bs-employee');
                const fromDept = button.getAttribute('data-bs-from-department');
                const toDept = button.getAttribute('data-bs-to-department');
                const fromPos = button.getAttribute('data-bs-from-position');
                const toPos = button.getAttribute('data-bs-to-position');
                const pDate = button.getAttribute('data-bs-date');
                const sInc = button.getAttribute('data-bs-salary');
                const record_status = button.getAttribute('data-bs-status');
                const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments

                // Select modal elements
                const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputEmployee = addEditFormModal.querySelector('select[name="employee_id"]');
                const modalBodyInputFromDept = addEditFormModal.querySelector('select[name="from_department_id"]');
                const modalBodyInputToDept = addEditFormModal.querySelector('select[name="to_department_id"]');
                const modalBodyInputFromPos = addEditFormModal.querySelector('select[name="from_position_id"]');
                const modalBodyInputToPos = addEditFormModal.querySelector('select[name="to_position_id"]');
                const modalBodyInputDate = addEditFormModal.querySelector('input[name="promotion_date"]');
                const modalBodyInputStatus = addEditFormModal.querySelector('input[name="status"]');
                const modalBodyInputSalary = addEditFormModal.querySelector('input[name="salary_increment"]');
                const modalBodyInputAttachments = addEditFormModal.querySelector('input[name="attachments[]"]');
                const modalBodyFilesDiv = addEditFormModal.querySelector('.files');


                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputFromDept.value = fromDept ?? "";
                modalBodyInputToDept.value = toDept ?? "";
                modalBodyInputFromPos.value = fromPos ?? "";
                modalBodyInputToPos.value = toPos ?? "";
                modalBodyInputDate.value = pDate ?? "";
                modalBodyInputSalary.value = sInc ?? "";
                modalBodyInputAttachments.value = null;

                if ((record_status > 0 ) && modalBodyInputStatus) {
                    $(modalBodyInputStatus).prop('checked', true).change();
                    toggleCheckbox(modalBodyInputStatus)
                } else if(modalBodyInputStatus){
                    toggleCheckbox(modalBodyInputStatus, 'off')
                    $(modalBodyInputStatus).prop('checked', false).change();
                }



                // Trigger change events for select2
                $(modalBodyInputEmployee).trigger('change');
                $(modalBodyInputFromDept).trigger('change');
                $(modalBodyInputToDept).trigger('change');
                $(modalBodyInputFromPos).trigger('change');
                $(modalBodyInputToPos).trigger('change');

                const selectedOption = $(modalBodyInputEmployee).find('option:selected')[0];
                const department = selectedOption ? selectedOption.getAttribute('data-department') : null;
                const position = selectedOption ? selectedOption.getAttribute('data-position') : null;

                if(fromDept.trim() === ''){
                    modalBodyInputFromDept.value = department ?? "";
                }

                if(fromPos.trim() === ''){
                    modalBodyInputFromPos.value = position ?? "";
                }

                $(modalBodyInputEmployee).on('select2:select', function (e) {
                    const selectedOption = e.params.data.element;
                    const department = selectedOption ? selectedOption.getAttribute('data-department') : null;
                    const position = selectedOption ? selectedOption.getAttribute('data-position') : null;
                    if(department.trim() !== ''){
                        modalBodyInputFromDept.value = department ?? "";
                    }

                    if(position.trim() !== ''){
                        modalBodyInputFromPos.value = position ?? "";
                    }

                    // Trigger change events for select2
                    $(modalBodyInputFromDept).trigger('change');
                    $(modalBodyInputFromPos).trigger('change');
                });

                // Enable submit button
                submitButton.disabled = false;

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
                            const fileUrl = `/storage/${file.path}`; // Adjust if your file storage path is different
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




            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                console.log('Form submitted');
                submitButton.disabled = true;
                $('html').addClass('loader');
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

        }); // jQuery ready closed
    }); // Domloaded closed
</script>
@endsection
