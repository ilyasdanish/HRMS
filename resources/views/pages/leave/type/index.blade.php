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
{{--                        <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"--}}
{{--                           data-bs-row-id="" data-bs-name="" data-bs-allocation="" data-bs-status="1"  href="{{ $routeCreate  }}">--}}
{{--                            <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New--}}
{{--                        </a>--}}
                        <a class="btn btn-success btn-sm" href="{{ $routeCreate  }}">
                            <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
            <thead class="table-light">
            <tr>
                <th width="100px">No</th>
                <th>Name</th>
                <th>Description</th>
                <th>Allocation</th>
                <th>Renewal Period</th>
                <th>Carryover allowed?</th>
                <th>Paid?</th>
                <th>En-cashable?</th>
                <th>Status</th>
                <th width="100px">Action</th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
    <form method="POST" action="{{ $routeSave }}" class="needs-validation">
        <input name="row_id" type="hidden">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                        <div class="form-group">
                            <label for="name" class="col-form-label">Name:</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Casual Leave"/>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                        <div class="form-group">
                            <label for="short_name" class="col-form-label">Short Name:</label>
                            <input type="text" class="form-control" id="short_name" name="short_name" required placeholder="CL"/>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                        <div class="form-group">
                            <label for="days" class="col-form-label">Days Per Year:</label>
                            <input type="number" class="form-control" id="days" name="days" required />
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <div class="toggle-status">
                                <input type="checkbox"
                                       name="status"
                                       id="status"
                                       data-height="35"
                                       data-width="50"
                                       data-toggle="toggle"
                                       data-onvalue="1"
                                       data-offvalue="0"
                                       data-onlabel="On"
                                       data-offlabel="Off"
                                       data-onstyle="success"
                                       data-offstyle="danger"
                                       data-size="sm"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                serverSide: true,
                search: {
                    return: false,
                },
                layout: {
                    topEnd: {
                        search: {
                            placeholder: 'Type search here...'
                        }
                    },
                },
                paging: true,
                info: true,
                ordering:  true,
                ajax: '{{ $routeGetData }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description', orderable: false },
                    { data: 'allocation', name: 'allocation', orderable: false, className: 'text-center' },
                    { data: 'renewal_period', name: 'renewal_period', orderable: false, className: 'text-center'},
                    { data: 'carryover_allowed', name: 'carryover_allowed', orderable: false, className: 'text-center' },
                    { data: 'paid', name: 'paid', orderable: false, className: 'text-center' },
                    { data: 'encashable', name: 'encashable', orderable: false, className: 'text-center' },
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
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
                }
            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
                $(this).parent().addClass('table-responsive');
            });


            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                // Button that triggered the modal
                var button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                var row_id = button.getAttribute('data-bs-row-id');
                var record_name = button.getAttribute('data-bs-name');
                var record_code = button.getAttribute('data-bs-code');
                var record_days = button.getAttribute('data-bs-days');
                var record_status = button.getAttribute('data-bs-status');

                // Update the modal's content.
                var modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                var modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                var modalBodyInputCode = addEditFormModal.querySelector('input[name="code"]');
                var modalBodyInputDays = addEditFormModal.querySelector('input[name="days"]');
                var modalBodyInputStatus = addEditFormModal.querySelector('input[name="status"]');

                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = record_name ?? "";
                modalBodyInputCode.value = record_code ?? "";
                modalBodyInputDays.value = record_days ?? "";
                if (record_status === '1') {
                    $(modalBodyInputStatus).prop('checked', true).change();
                    toggleCheckbox(modalBodyInputStatus)
                } else {
                    toggleCheckbox(modalBodyInputStatus, 'off')
                    $(modalBodyInputStatus).prop('checked', false).change();
                }

                submitButton.disabled = false;
                setTimeout(function () {
                    modalBodyInputName.focus();
                }, 500);



            }); // Model closed

            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                console.log('Form submitted');
                var url = modalForm.getAttribute('action');

                // Serialize the form data to an object
                var formDataArray = $(modalForm).serializeArray();

                // Convert formDataArray to an object (if needed)
                var data = {};
                formDataArray.forEach(function (field) {
                    data[field.name] = field.value;
                });

                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            dataTable.ajax.reload();
                            hideBootstrapModel(addEditFormModal, 'hide');
                            submitButton.disabled = false;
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
