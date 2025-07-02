@extends('layouts.app')
@section('main-content')
<div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fs-17 fw-semi-bold mb-0">Departments Management</h6>
            </div>
            <div class="text-end">
                <div class="actions">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check($permissionCreate)): ?>
                    <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                       data-bs-row-id="" data-bs-name="" data-bs-parent=""  href="<?php echo e($routeCreate); ?>">
                        <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
            <thead>
            <tr>
                <th width="100px">No</th>
                <th>Name</th>

                <th width="100px">Action</th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
    <form method="POST" action="<?php echo e($routeSave); ?>" class="needs-validation">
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
                            <label for="name" class="col-form-label">Department:</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-12 mb-3 <?php echo e(empty($groupedDepartments) ? 'd-none' : ""); ?>">
                        <div class="form-group">
                            <label class="mb-3" for="parent_id">Parent Department:</label>
                            <div class="selectBoxDropdown" data-bs-ajax-url="<?php echo e($routeGetSelect2Route ?? ""); ?>" data-bs-ajax-method="GET">
                                <?php echo $__env->make('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'parent_id'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                ordering:  false,
                ajax: '<?php echo e($routeGetData); ?>',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name', orderable: false },
                    // { data: 'parent_id', name: 'parent_id' },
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
                // Button that triggered the modal
                var button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                var row_id = button.getAttribute('data-bs-row-id');
                var record_name = button.getAttribute('data-bs-name');
                var record_parent = button.getAttribute('data-bs-parent');

                // Update the modal's content.
                var modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                var modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                var modalBodyInputParent = addEditFormModal.querySelector('select[name="parent_id"]');

                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = record_name ?? "";
                modalBodyInputParent.value = record_parent ?? "";

                // Trigger a change event on the select2 element to ensure the selection is updated
                $(modalBodyInputParent).trigger('change');


                submitButton.disabled = false;



            }); // Model closed

            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                console.log('Form submitted');
                var selectBoxDropdown = modalForm.querySelector('.selectBoxDropdown');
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
                            // Replace the old select dropdown with the new one from the response
                            selectBoxDropdown.innerHTML = response.html;
                            select2Initialize();
                            hideBootstrapModel(addEditFormModal, 'hide');
                            submitButton.disabled = false;
                        } else {
                            showToast(response.message, 'error');
                            submitButton.disabled = false;
                        }
                    })
                    .fail((xhr, status, error) => {
                        $('html').removeClass('loader');
                        console.error('Error:', error);
                        showToast('Something went wrong!', 'error');
                        submitButton.disabled = false;
                    });
            }); // form closed
        });
    });
</script>
@endsection
