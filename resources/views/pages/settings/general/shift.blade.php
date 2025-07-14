@can( 'shift-create' )
    <a class="btn btn-primary btn-sm text-white create-shift"
       data-bs-toggle="modal" data-bs-target="#addEditFormShiftModal"
       data-bs-row-id="" data-bs-name="" data-bs-region="" data-bs-start_time="" data-bs-end_time="" data-bs-status="1"
       href="{{ route('shift.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan
@if( $regions )
    <div class="shift-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region_shift" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region_shift" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="4">
            <option value="" selected>Region</option>
            @foreach( $regions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif
<table id="shiftDataTable"  class="table table-hover align-middle shiftDataTable no-footer">
    <thead class="table-light">
        <tr>
            <th width="100px">No</th>
            <th>Shift</th>
            <th>Starting</th>
            <th>Ending</th>
            <th>Region</th>
            <th>Status</th>
            <th width="100px">Action</th>
        </tr>
    </thead>
</table>
<div class="modal fade" id="addEditFormShiftModal" tabindex="-1" aria-labelledby="addEditFormShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('shift.save.data') }}" class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('pages.shifts.partials.form')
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
            const shiftDataTableEl = $('#shiftDataTable');
            const shiftDataTable = shiftDataTableEl.DataTable({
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
                            text: 'Shift Management'
                        }
                    },
                },
                ajax: '{{ route('shift.data') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name', orderable: false },
                    { data: 'start_time', name: 'start_time'},
                    { data: 'end_time', name: 'end_time'},
                    { data: 'region', name: 'region' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = shiftDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = shiftDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = shiftDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = shiftDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const filters = layoutEnd.find('.shift-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.shift-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-shift');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-shift').show());
                    }
                }
            });

            // Reinitialize tooltips after DataTable redraw
            shiftDataTable.on('draw.dt', function () {
               toolTipReInitialize();
            });

            $(document).on('change', '.shift-filters select', function () {
                $('.shift-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        shiftDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        shiftDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                shiftDataTable.draw();
            });

            var addEditFormShiftModal = document.getElementById('addEditFormShiftModal')
            addEditFormShiftModal.addEventListener('show.bs.modal', function (event) {
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');
                // Button that triggered the modal
                var button = event.relatedTarget;
                // Extract info from data-bs-* attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const record_name = button.getAttribute('data-bs-name');
                const record_start_time = button.getAttribute('data-bs-start_time');
                const record_end_time = button.getAttribute('data-bs-end_time');
                let region = button.getAttribute('data-bs-region');
                const record_status = button.getAttribute('data-bs-status');

                // Update the modal's content.
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputName = $thisModel.querySelector('input[name="name"]');
                const modalBodyInputStartTime = $thisModel.querySelector('input[name="start_time"]');
                const modalBodyInputEndTime = $thisModel.querySelector('input[name="end_time"]');
                const modalBodyInputRegionId = $thisModel.querySelector('select[name="region_id[]"]');
                const modalBodyInputStatus = $thisModel.querySelector('input[name="status"]');

                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = record_name ?? "";
                modalBodyInputStartTime.value = record_start_time ?? "";
                modalBodyInputEndTime.value = record_end_time ?? "";
                region = region ? region.split(',') : 0;


                if (record_status === '1') {
                    $(modalBodyInputStatus).prop('checked', true).change();
                    toggleCheckbox(modalBodyInputStatus)
                } else {
                    toggleCheckbox(modalBodyInputStatus, 'off')
                    $(modalBodyInputStatus).prop('checked', false).change();
                }

                // Trigger a change event on the select2 element to ensure the selection is updated
                $(modalBodyInputRegionId).val(region).trigger('change');


                submitButton.disabled = false;

                setTimeout(function () {
                    modalBodyInputName.focus();
                }, 500);

            }); // Model closed
            const modalFormShift = addEditFormShiftModal.querySelector('form');
            modalFormShift.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const selectBoxDropdown = $thisForm.querySelector('.selectBoxDropdown');
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                const data = $($thisForm).serializeArray();



                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            shiftDataTable.ajax.reload();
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
