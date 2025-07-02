@extends('layouts.app')
@section('main-content')
<div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fs-17 fw-semi-bold mb-0">Regions Management</h6>
            </div>
            <div class="text-end">
                <div class="actions">
                    @can($permissionCreate)
                    <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                       data-bs-id="" data-bs-name="" data-bs-timezone=""   href="{{ $routeCreate }}">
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
                <th>Short Name</th>
                <th>Timezone</th>
                <th width="100px">Action</th>
            </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
    <form method="POST" action="{{ $routeSave }}" class="needs-validation">
        <input name="region_id" type="hidden">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-2">
                        <label for="name" class="col-form-label">Region/Office:</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-2">
                        <label for="short_name" class="col-form-label">Short Name:</label>
                        <input type="text" class="form-control" id="short_name" name="short_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="col-form-label">Timezone:</label>
                        <select name="timezone" id="timezone"  class="form-select select2 basic-select2" required>
                            <option value="">Select Timezone</option>
                            @foreach ( $timezones as $tz => $label )
                                <option value="{{ $tz }}" {{ old('timezone') == $tz ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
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
            // Initialize DataTable
            const dataTable = $('#dataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('region.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name' },
                    { data: 'short_name', name: 'short_name' },
                    { data: 'timezone', name: 'timezone' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
            });


            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                // Button that triggered the modal
                const button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                const region_id = button.getAttribute('data-bs-id');
                const region_name = button.getAttribute('data-bs-name');
                const region_sname = button.getAttribute('data-bs-sname');
                const region_timezone = button.getAttribute('data-bs-timezone');
                // If necessary, you could initiate an AJAX request here
                // and then do the updating in a callback.
                //
                // Update the modal's content.
                const modalBodyInputId = addEditFormModal.querySelector('input[name="region_id"]');
                const modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                const modalBodyInputSName = addEditFormModal.querySelector('input[name="short_name"]');
                const modalBodyInputTimezone = addEditFormModal.querySelector('select[name="timezone"]');

                modalBodyInputId.value = region_id ?? ""
                modalBodyInputName.value = region_name ?? ""
                modalBodyInputSName.value = region_sname ?? ""
                modalBodyInputTimezone.value = region_timezone ?? ""

                // Trigger change events for select2
                $(modalBodyInputTimezone).trigger('change');

                // Enable submit button
                submitButton.disabled = false;


            }); // Model closed

            var modalForm = addEditFormModal.querySelector('form')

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
                console.log(data, method, url);

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            dataTable.ajax.reload();
                            hideBootstrapModel(addEditFormModal, 'hide');
                        } else {
                            showToast(response.message, 'error');
                        }
                    })
                    .fail((xhr, status, error) => {
                        $('html').removeClass('loader');
                        console.error('Error:', error);
                        showToast('Something went wrong!', 'error');
                    });
            }); // form closed
        });
    });
</script>
@endsection
