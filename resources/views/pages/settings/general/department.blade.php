@can( 'department-create' )
    <a class="btn btn-primary btn-sm text-white create-department"
       data-bs-toggle="modal" data-bs-target="#addEditFormDepartmentModal"
       data-bs-row-id="" data-bs-name="" data-bs-parent=""
       href="{{ route('department.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan

<table id="departmentDataTable"  class="table table-hover align-middle departmentDataTable no-footer">
    <thead class="table-light">
        <tr>
            <th width="100px">No</th>
            <th>Name</th>

            <th width="100px">Action</th>
        </tr>
        </thead>
</table>
<div class="modal fade" id="addEditFormDepartmentModal" tabindex="-1" aria-labelledby="addEditFormDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('department.save.data') }}" class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('pages.department.partials.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const departmentDataTableEl = $('#departmentDataTable');
            const departmentDataTable = departmentDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                language: {
                    entries: {
                        _: 'regions',
                        1: 'region'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Department Management'
                        }
                    },
                },
                ajax: '{{ route('department.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name', orderable: false },
                    // { data: 'parent_id', name: 'parent_id' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = departmentDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = departmentDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = departmentDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = departmentDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const createButton = layoutEnd.find('.create-department');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-department').show());
                    }
                }
            });

            // Reinitialize tooltips after DataTable redraw
            departmentDataTable.on('draw.dt', function () {
               toolTipReInitialize();
            });

            var addEditFormDepartmentModal = document.getElementById('addEditFormDepartmentModal')
            addEditFormDepartmentModal.addEventListener('show.bs.modal', function (event) {
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');
                // Button that triggered the modal
                var button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                var row_id = button.getAttribute('data-bs-row-id');
                var record_name = button.getAttribute('data-bs-name');
                var record_parent = button.getAttribute('data-bs-parent');

                // Update the modal's content.
                var modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                var modalBodyInputName = $thisModel.querySelector('input[name="name"]');
                var modalBodyInputParent = $thisModel.querySelector('select[name="parent_id"]');

                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = record_name ?? "";
                modalBodyInputParent.value = record_parent ?? "";

                // Trigger a change event on the select2 element to ensure the selection is updated
                $(modalBodyInputParent).trigger('change');


                submitButton.disabled = false;

            }); // Model closed
            const modalFormDepartment = addEditFormDepartmentModal.querySelector('form');
            modalFormDepartment.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const selectBoxDropdown = $thisForm.querySelector('.selectBoxDropdown');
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
                            departmentDataTable.ajax.reload();
                            // Replace the old select dropdown with the new one from the response
                            selectBoxDropdown.innerHTML = response.html;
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
