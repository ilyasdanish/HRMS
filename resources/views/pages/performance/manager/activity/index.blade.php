<div class="activity-filters d-flex align-items-center" style="display: none; gap:10px;">
    <label class="form-label mb-0 pb-0">Filter by </label>
    <input type="text" id="filter_by_range_activity" class="form-control daterange" placeholder="Date Range"  style="max-width: 120px;" autocomplete="off">
    @if( $regions  && $isAdmin)
        <select id="filter_by_region_activity" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" >
            <option value="" selected>Region</option>
            @foreach( $regions as $region )
                <option value="{{ $region->id }}"> {{ $region->short_name}} </option>
            @endforeach
        </select>
    @endif
    <select id="filter_by_status_activity" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="1">
        <option value="" selected>Status</option>
        @foreach( $statuses as $status )
            <option value="{{ $status }}"> {{ ucfirst($status) }} </option>
        @endforeach
    </select>
</div>
<table id="activities" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Date Range</th>
        <th>Status</th>
        <th>Manager Rating</th>
        <th width="120px" class="text-center">Action</th>
    </tr>
    </thead>
</table>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {

            const activitiesDataTableEl = $('#activities');
            let dateRange = '';
            const activitiesDataTable = activitiesDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Reports Database'
                        }
                    },
                },
                ajax: {
                    url: '{{ route('performance.activity.manager.data') }}',
                    data: function (d) {
                        d.region = $('#filter_by_region_activity').val();
                       // d.status = $('#filter_by_status_activity').val();
                        d.date_range = dateRange;
                    }
                },
                columns: [
                    { data: 'title', name: 'title'},
                    { data: 'status', name: 'status'},
                    { data: 'submissions', name: 'submissions'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],

                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = activitiesDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = activitiesDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = activitiesDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = activitiesDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        search.hide();
                    }

                    const filters = layoutEnd.find('.activity-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.activity-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-activity');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-activity').show());
                    }
                },
                error: function (xhr, error, thrown) {
                    console.error('DataTables AJAX Error:', {
                        status: xhr.status,
                        message: xhr.responseText,
                        error,
                        thrown
                    });
                    //alert('Failed to load data. Check console for details.');
                    showToast('Failed to load data. Check console for details.', 'error');
                },
            });

            // Reinitialize tooltips after DataTable redraw
            activitiesDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });

            $(document).on('change', '.activity-filters select, .activity-filters input', function () {
                if($(this).hasClass('daterange') && $(this).val() === ''){
                    dateRange = '';
                }

                // Reload table after all filters applied
                activitiesDataTable.ajax.reload()
            });

            $('.daterange').on('apply.daterangepicker', function(ev, picker) {
                dateRange = picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD')
                activitiesDataTable.ajax.reload()
            });

            $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');  // Resets to placeholder
                dateRange = '';
                activitiesDataTable.ajax.reload()
            });

            $(document).on('change', '#filter_by_status_activity', function () {
                const columnIndex = $(this).data('column');

                if(!columnIndex) return;
                let selectedValues = $(this).val();

                // Make sure it's always an array
                selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                //console.log(selectedValues);

                if (selectedValues.length > 0) {
                    let regex = selectedValues.join('|');
                    activitiesDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                } else {
                    activitiesDataTable.column(columnIndex).search('');
                }

                // Redraw table after all filters applied
                activitiesDataTable.draw();
            });
        });
    });
</script>
