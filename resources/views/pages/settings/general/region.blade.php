
@can( 'region-create' )
    <a class="btn btn-primary btn-sm text-white create-region"
       data-bs-toggle="modal" data-bs-target="#addEditFormRegionModal"
       data-bs-name=""
       data-bs-short_name=""
       data-bs-phone=""
       data-bs-email=""
       data-bs-address=""
       data-bs-timezone=""
       data-bs-row-id=""
       data-bs-attachments=""
       href="{{ route('region.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan

<table id="regionDataTable"  class="table table-hover align-middle dataTableRegion no-footer">
    <thead class="table-light">
    <tr>
        <th width="100px">No</th>
        <th>Name</th>
        <th>Shortcut</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Timezone</th>
        <th width="100px">Action</th>
    </tr>
    </thead>
</table>

<div class="modal fade" id="addEditFormRegionModal" tabindex="-1" aria-labelledby="addEditFormRegionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('region.save.data') }}" class="needs-validation">
                <input name="region_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('pages.region.form')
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
            // Initialize DataTable
            const regionDataTableEl  = $('#regionDataTable');
            const dataTableRegion = regionDataTableEl.DataTable({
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
                            text: 'Region/Offices Management'
                        }
                    },
                },
                ajax: '{{ route('region.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name' },
                    { data: 'short_name', name: 'short_name' },
                    { data: 'phone', name: 'phone' },
                    { data: 'email', name: 'email' },
                    { data: 'address', name: 'address', orderable: false, searchable: false },
                    { data: 'timezone', name: 'timezone' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = regionDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = regionDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = regionDataTableEl.closest('.dt-container').find('.dt-length');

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

                    // Add column visibility button if it doesn't already exist
                    const layoutEnd = regionDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const createButton = layoutEnd.find('.create-region');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-region').show());
                    }
                },
            });

            // Reinitialize tooltips after DataTable redraw
            dataTableRegion.on('draw.dt', function () {
                toolTipReInitialize();
            });


            var addEditFormModalRegion = document.getElementById('addEditFormRegionModal')
            addEditFormModalRegion.addEventListener('show.bs.modal', function (event) {
                const submitButton = addEditFormModalRegion.querySelector('button[type="submit"], input[type="submit"]');
                // Button that triggered the modal
                const button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                const region_id = button.getAttribute('data-bs-id');
                const region_name = button.getAttribute('data-bs-name');
                const phone = button.getAttribute('data-bs-phone');
                const email = button.getAttribute('data-bs-email');
                const address = button.getAttribute('data-bs-address');
                const region_sname = button.getAttribute('data-bs-sname');
                const region_timezone = button.getAttribute('data-bs-timezone');
                // If necessary, you could initiate an AJAX request here
                // and then do the updating in a callback.
                //
                // Update the modal's content.
                const modalBodyInputId = addEditFormModalRegion.querySelector('input[name="region_id"]');
                const modalBodyInputName = addEditFormModalRegion.querySelector('input[name="name"]');
                const modalBodyInputSName = addEditFormModalRegion.querySelector('input[name="short_name"]');
                const modalBodyInputPhone = addEditFormModalRegion.querySelector('input[name="phone"]');
                const modalBodyInputEmail = addEditFormModalRegion.querySelector('input[name="email"]');
                const modalBodyInputAddress = addEditFormModalRegion.querySelector('input[name="address"]');
                const modalBodyInputTimezone = addEditFormModalRegion.querySelector('select[name="timezone"]');

                modalBodyInputId.value = region_id ?? ""
                modalBodyInputName.value = region_name ?? ""
                modalBodyInputSName.value = region_sname ?? ""
                modalBodyInputPhone.value = phone ?? ""
                modalBodyInputEmail.value = email ?? ""
                modalBodyInputAddress.value = address ?? ""
                modalBodyInputTimezone.value = region_timezone ?? ""

                // Trigger change events for select2
                $(modalBodyInputTimezone).trigger('change');

                // Enable submit button
                submitButton.disabled = false;


            }); // Model closed

            addEditFormModalRegion.querySelector('form').addEventListener('submit', function (e) {
                e.preventDefault();
                const modalForm = this;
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
                            dataTableRegion.ajax.reload();
                            hideBootstrapModel(addEditFormModalRegion, 'hide');
                        } else {
                            showToast(response.message, 'error');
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
                    });
            }); // form closed
        });
    });
</script>
