@can( 'leave-holiday-create' )
    <a class="btn btn-primary btn-sm text-white create-holiday"
       data-bs-toggle="modal" data-bs-target="#addEditFormHolidayModal"
       data-bs-row-id="" data-bs-name="" data-bs-parent=""
       href="{{ route('holiday.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan
@if( $regions )
    <div class="holiday-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="6">
            <option value="" selected>Region</option>
            @foreach( $regions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif
<table id="holidayDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th width="50px">No</th>
            <th>Title</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>No of Days</th>
            <th>Description</th>
            <th>Region</th>
            <th>Status</th>
            <th width="130px">Action</th>
        </tr>
    </thead>
</table>
<div class="modal fade" id="addEditFormHolidayModal" tabindex="-1" aria-labelledby="addEditFormHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('holiday.save.data') }}" class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('pages.holiday.partials.form')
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
            const holidayDataTableEl = $('#holidayDataTable');
            const holidayDataTable = holidayDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                language: {
                    entries: {
                        _: 'holidays',
                        1: 'holiday'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Public holidays'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('holiday.data') }}',
                            method: 'GET',
                            data: data,
                            success: function (response) {
                                callback(response);
                            },
                            error: function (xhr) {
                                console.error('Error loading data:', xhr);
                            }
                        });
                    }, 1000);
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                    { data: 'name', name: 'name', className: 'fw-bolder' },
                    { data: 'from', name: 'from' },
                    { data: 'to', name: 'to'},
                    { data: 'days', name: 'days'},
                    { data: 'description', name: 'description'},
                    { data: 'region', name: 'region'},
                    { data: 'status', name: 'status', visible: {{ $type == 'employee' ? 'true' : 'false'}}},
                    { data: 'action', name: 'action', orderable: false, searchable: false, visible: {{ $type == 'employee' && auth()->user()->cant('leave-holiday-create') ? 'false' : 'true'}}  }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = holidayDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = holidayDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = holidayDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = holidayDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const filters = layoutEnd.find('.holiday-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.holiday-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-holiday');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-holiday').show());
                    }
                }
            });

            // Reinitialize tooltips after DataTable redraw
            holidayDataTable.on('draw.dt', function () {
               toolTipReInitialize();
            });

            $(document).on('change', '.holiday-filters select', function () {
                $('.holiday-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        holidayDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        holidayDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                holidayDataTable.draw();
            });

            const addEditFormHolidayModal = document.getElementById('addEditFormHolidayModal');
            addEditFormHolidayModal.addEventListener('show.bs.modal', function (event) {
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');
                // Button that triggered the modal
                const button = event.relatedTarget;
                const row_id = button.getAttribute('data-bs-row-id');
                const name = button.getAttribute('data-bs-name');
                const from = button.getAttribute('data-bs-from');
                const to = button.getAttribute('data-bs-to');
                const reason = button.getAttribute('data-bs-description');
                const days = button.getAttribute('data-bs-days');
                let region = button.getAttribute('data-bs-region');

                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputName = $thisModel.querySelector('input[name="name"]');
                const modalBodyInputFrom = $thisModel.querySelector('input[name="start_date"]');
                const modalBodyInputTo = $thisModel.querySelector('input[name="end_date"]');
                const modalBodyInputReason = $thisModel.querySelector('textarea[name="description"]');
                const modalBodyInputRequestDays = $thisModel.querySelector('input[name="request_days"]');
                const modalBodyInputRegion = $thisModel.querySelector('select[name="region_id[]"]');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = name ?? "";
                modalBodyInputFrom.value = from ?? "";
                modalBodyInputTo.value = to ?? "";
                modalBodyInputReason.value = reason ?? "";
                modalBodyInputRequestDays.value = days ?? "";
                region = region ? region.split(',') : 0;
                // Enable submit button
                submitButton.disabled = false;

                // Trigger change events for select2
                $(modalBodyInputRegion).val(region).trigger('change');

            }); // Model closed
            const modalFormHoliday = addEditFormHolidayModal.querySelector('form');
            modalFormHoliday.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const selectBoxDropdown = $thisForm.querySelector('.selectBoxDropdown');
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                const formDataArray = $($thisForm).serializeArray();

                // // Convert formDataArray to an object (if needed)
                // const data = {};
                // formDataArray.forEach(function (field) {
                //     data[field.name] = field.value;
                // });

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formDataArray, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            holidayDataTable.ajax.reload();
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
