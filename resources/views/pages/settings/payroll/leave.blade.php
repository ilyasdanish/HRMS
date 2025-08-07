@can( 'leave-type-create' )
    <a class="btn btn-primary btn-sm text-white create-leave"
       data-bs-row-id="" data-bs-name="" data-bs-region=""
       href="{{ route('leave.type.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan
@if( $regions )
    <div class="leave-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region_leave" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region_leave" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="7">
            <option value="" selected>Region</option>
            @foreach( $regions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif
<table id="dataTableLeave" class="table table-hover table-bordered align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th width="100px">No</th>
        <th>Name</th>
        <th>Description</th>
        <th>Allocation</th>
        <th>Renewal Period</th>
        <th>Carryover allowed?</th>
        <th>Paid?</th>
        <th>Region</th>
        <th>Status</th>
        <th width="100px">Action</th>
    </tr>
    </thead>
</table>


<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const dataTableLeaveEl = $('#dataTableLeave');
            const dataTableLeave = dataTableLeaveEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                language: {
                    entries: {
                        _: 'entries',
                        1: 'entry'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Leave Categories'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('leave.type.data') }}',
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
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description', orderable: false },
                    { data: 'allocation', name: 'allocation', orderable: false, className: 'text-center' },
                    { data: 'renewal_period', name: 'renewal_period', orderable: false, className: 'text-center'},
                    { data: 'carryover_allowed', name: 'carryover_allowed', orderable: false, className: 'text-center' },
                    { data: 'paid', name: 'paid', orderable: false, className: 'text-center' },
                    { data: 'region', name: 'region'},
                    { data: 'status', name: 'status', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableLeaveEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableLeaveEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableLeaveEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = dataTableLeaveEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const filters = layoutEnd.find('.leave-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.leave-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-leave');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-leave').show());
                    }
                }
            });

            // Reinitialize tooltips after DataTable redraw
            dataTableLeave.on('draw.dt', function () {
                toolTipReInitialize();
                $(this).parent().addClass('table-responsive');
            });

            $(document).on('change', '.leave-filters select', function () {
                $('.leave-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        dataTableLeave.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        dataTableLeave.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                dataTableLeave.draw();
            });
        });
    });
</script>

