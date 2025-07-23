@can( 'position-create' )
    <a class="btn btn-primary btn-sm text-white create-position"
       data-bs-toggle="modal" data-bs-target="#addEditFormPositionModal"
       data-bs-row-id="" data-bs-name="" data-bs-details="" data-bs-status="1"
       href="{{ route('position.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan

<table id="positionDataTable"  class="table table-hover align-middle positionDataTable no-footer">
    <thead class="table-light">
        <tr>
            <th width="100px">No</th>
            <th>Name</th>
            <th>Status</th>
            <th width="100px">Action</th>
        </tr>
    </thead>
</table>
<div class="modal fade" id="addEditFormPositionModal" tabindex="-1" aria-labelledby="addEditFormPositionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('position.save.data') }}" class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('pages.position.partials.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 100;
            // Initialize DataTable
            const positionDataTableEl = $('#positionDataTable');
            const positionDataTable = positionDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                pageLength: itemPerPage,
                language: {
                    entries: {
                        _: 'positions',
                        1: 'position'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Designation Management'
                        }
                    },
                },
                ajax: '{{ route('position.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name', orderable: false },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = positionDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = positionDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = positionDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = positionDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const createButton = layoutEnd.find('.create-position');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-position').show());
                    }
                }
            });

            // Reinitialize tooltips after DataTable redraw
            positionDataTable.on('draw.dt', function () {
               toolTipReInitialize();
            });

            var addEditFormPositionModal = document.getElementById('addEditFormPositionModal')
            addEditFormPositionModal.addEventListener('show.bs.modal', function (event) {
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');
                // Button that triggered the modal
                var button = event.relatedTarget;
                var row_id = button.getAttribute('data-bs-row-id');
                var record_name = button.getAttribute('data-bs-name');
                var record_details = button.getAttribute('data-bs-details');
                var record_status = button.getAttribute('data-bs-status');

                // Update the modal's content.
                var modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                var modalBodyInputName = $thisModel.querySelector('input[name="name"]');
                var modalBodyInputDetails = $thisModel.querySelector('input[name="details"]');
                var modalBodyInputStatus = $thisModel.querySelector('input[name="status"]');

                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = record_name ?? "";
                modalBodyInputDetails.value = record_details ?? "";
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
            const modalFormPosition = addEditFormPositionModal.querySelector('form');
            modalFormPosition.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                const formDataArray = $($thisForm).serializeArray();

                // Convert formDataArray to an object (if needed)
                const data = {};
                formDataArray.forEach(function (field) {
                    data[field.name] = field.value;
                });

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            positionDataTable.ajax.reload();
                            select2Initialize();
                            hideBootstrapModel(parentModel, 'hide');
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
