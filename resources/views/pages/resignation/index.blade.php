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
                            <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                               data-bs-row-id=""
                               data-bs-reason=""
                               data-bs-notice-date=""
                               data-bs-resignation-date=""
                               data-bs-employee=""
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
                    <th>Employee</th>
                    <th>Notice Date</th>
                    <th>Reason</th>
                    <th>Resignation Date</th>
                    {{--                    <th>Submited by</th>--}}
                    <th>Approved by</th>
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
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        @include('pages.resignation.form')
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
                            _: 'resignations',
                            1: 'resignation'
                        }
                    },
                    ajax: '{{ e($routeGetData) }}',
                    columns: [
                        { data: 'employee', name: 'employee', visible: {{ $isSelf ? 'false' : 'true' }}},
                        { data: 'notice_date', name: 'notice_date'},
                        { data: 'reason', name: 'reason'},
                        { data: 'resignation_date', name: 'resignation_date'},
                        { data: 'approver_id', name: 'approver_id'},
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
                    const reason = button.getAttribute('data-bs-reason');
                    const nDate = button.getAttribute('data-bs-notice-date');
                    const rDate = button.getAttribute('data-bs-resignation-date');
                    const record_status = button.getAttribute('data-bs-status');
                    const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments


                    // Select modal elements
                    const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                    const modalBodyInputEmployee = addEditFormModal.querySelector('select[name="employee_id"]');
                    const modalBodyInputNoticeDate = addEditFormModal.querySelector('input[name="notice_date"]');
                    const modalBodyInputResignationDate = addEditFormModal.querySelector('input[name="resignation_date"]');
                    const modalBodyInputReason = addEditFormModal.querySelector('textarea[name="reason"]');
                    const modalBodyInputStatus = addEditFormModal.querySelector('input[name="status"]');
                    const modalBodyInputAttachments = addEditFormModal.querySelector('input[name="attachments[]"]');
                    const modalBodyFilesDiv = addEditFormModal.querySelector('.files');


                    // Set input values
                    if(modalBodyInputId)
                        modalBodyInputId.value = row_id ?? "";
                    if(modalBodyInputEmployee)
                        modalBodyInputEmployee.value = employee ?? "";
                    if(modalBodyInputReason)
                        modalBodyInputReason.value = reason ?? "";
                    if(modalBodyInputNoticeDate)
                        modalBodyInputNoticeDate.value = nDate ?? "";
                    if(modalBodyInputResignationDate)
                        modalBodyInputResignationDate.value = rDate ?? "";
                    if(modalBodyInputAttachments)
                        modalBodyInputAttachments.value = null;


                    if (record_status > 0 && modalBodyInputStatus) {
                        $(modalBodyInputStatus).prop('checked', true).change();
                        toggleCheckbox(modalBodyInputStatus)
                    } else if(modalBodyInputStatus){
                        toggleCheckbox(modalBodyInputStatus, 'off')
                        $(modalBodyInputStatus).prop('checked', false).change();
                    }



                    // Trigger change events for select2
                    $(modalBodyInputEmployee).trigger('change');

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
            });
        });
    </script>
@endsection
