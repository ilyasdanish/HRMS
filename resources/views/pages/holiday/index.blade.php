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
                        @can($permissionCreate)
                        <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                           data-bs-row-id=""
                           data-bs-from=""
                           data-bs-to=""
                           data-bs-name=""
                           data-bs-description=""
                           data-bs-days=""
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
            <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th width="50px">No</th>
                    <th>Title</th>
                    <th>Date</th>
{{--                    <th>To</th>--}}
                    <th>No of Days</th>
                    <th>Description</th>
                    <th width="130px">Action</th>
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
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name </label>
                                    <div class="input-icon-end position-relative">
                                        <input name="name" id="name" type="text" class="form-control" placeholder="Independence day" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">From (m/d/yyyy)</label>
                                    <div class="input-icon-end position-relative">
                                        <input name="start_date" id="start_date" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">To (m/d/yyyy)</label>
                                    <div class="input-icon-end position-relative">
                                        <input name="end_date" id="end_date" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="request_days" class="form-label">Days </label>
                                    <div class="input-icon-end position-relative">
                                        <input name="request_days" id="request_days" type="text" class="form-control" value="0" disabled="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="1"></textarea>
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
                },
                paging: true,
                info: true,
                ordering:  true,
                ajax: '{{ e($routeGetData) }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name', className: 'fw-bolder' },
                    { data: 'from', name: 'from' },
                    // { data: 'to', name: 'to'},
                    { data: 'days', name: 'days'},
                    { data: 'description', name: 'description'},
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
            });


            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const name = button.getAttribute('data-bs-name');
                const from = button.getAttribute('data-bs-from');
                const to = button.getAttribute('data-bs-to');
                const reason = button.getAttribute('data-bs-description');
                const days = button.getAttribute('data-bs-days');

                // Select modal elements
                const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                const modalBodyInputFrom = addEditFormModal.querySelector('input[name="start_date"]');
                const modalBodyInputTo = addEditFormModal.querySelector('input[name="end_date"]');
                const modalBodyInputReason = addEditFormModal.querySelector('textarea[name="description"]');
                const modalBodyInputRequestDays = addEditFormModal.querySelector('input[name="request_days"]');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = name ?? "";
                modalBodyInputFrom.value = from ?? "";
                modalBodyInputTo.value = to ?? "";
                modalBodyInputReason.value = reason ?? "";
                modalBodyInputRequestDays.value = days ?? "";
                // Enable submit button
                submitButton.disabled = false;
            });


            const startDateInput = document.getElementById("start_date");
            const endDateInput = document.getElementById("end_date");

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
