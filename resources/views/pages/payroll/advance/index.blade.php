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
                        @canany( [$permissionCreate, $permissionOtherCreate] )
                            <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                               data-bs-row-id=""
                               data-bs-notes=""
                               data-bs-month=""
                               data-bs-amount=""
                               data-bs-employee="{{ $isSelfCreate ? $currentEmployee->id : '' }}"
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
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Approved on</th>
                    <th>Status</th>
                    <th>Attachments?</th>
                    <th width="170px" class="text-center">Action</th>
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
                        @include('pages.payroll.advance.form')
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
                            _: 'advance salaries',
                            1: 'advance salary'
                        }
                    },
                    ajax: '{{ e($routeGetData) }}',
                    columns: [
                        { data: 'employee_id', name: 'employee_id', visible: {{ $isSelf ? 'false' : 'true' }}},
                        { data: 'month', name: 'month'},
                        { data: 'amount', name: 'amount'},
                        { data: 'approved_on', name: 'approved_on'},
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
                    const reason = button.getAttribute('data-bs-notes');
                    const month = button.getAttribute('data-bs-month');
                    const amount = button.getAttribute('data-bs-amount');
                    const record_status = button.getAttribute('data-bs-status');
                    const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments


                    // Select modal elements
                    const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                    const modalBodyInputEmployee = addEditFormModal.querySelector('select[name="employee_id"]');
                    const modalBodyInputReason = addEditFormModal.querySelector('textarea[name="notes"]');
                    const modalBodyInputAmount = addEditFormModal.querySelector('input[name="amount"]');
                    const modalBodyInputMonth = addEditFormModal.querySelector('input[name="month"]');
                    const modalBodyInputAttachments = addEditFormModal.querySelector('input[name="attachments[]"]');
                    const modalBodyFilesDiv = addEditFormModal.querySelector('.files');


                    // Set input values
                    if(modalBodyInputId)
                        modalBodyInputId.value = row_id ?? "";
                    if(modalBodyInputEmployee)
                        modalBodyInputEmployee.value = employee ?? "";
                    if(modalBodyInputReason)
                        modalBodyInputReason.value = reason ?? "";
                    if(modalBodyInputAttachments)
                        modalBodyInputAttachments.value = null;
                    if(modalBodyInputMonth)
                        modalBodyInputMonth.value = month ?? "";

                    if(modalBodyInputAmount)
                        modalBodyInputAmount.value = amount ?? "";

                    // if (record_status > 0 && modalBodyInputStatus) {
                    //     $(modalBodyInputStatus).prop('checked', true).change();
                    //     toggleCheckbox(modalBodyInputStatus)
                    // } else if(modalBodyInputStatus){
                    //     toggleCheckbox(modalBodyInputStatus, 'off')
                    //     $(modalBodyInputStatus).prop('checked', false).change();
                    // }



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
                            const fileTypes = {!! json_encode($fileTypes) !!};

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
                                .fail(handleAjaxError);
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
                                modalForm.reset();
                                modalForm.classList.remove('was-validated');
                            } else {
                                showToast(response.message, 'error');
                            }

                        })
                        .fail((xhr, status, error) => {
                            handleAjaxError(xhr, status, error);
                            submitButton.disabled = false; // ✅ Also re-enable on failure
                        });
                }); // form closed
            });
        });
    </script>
@endsection
