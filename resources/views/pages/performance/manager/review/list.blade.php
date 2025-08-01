@can( 'performance-review-create' )
    <a class="btn btn-primary btn-sm text-white create-review"
       data-bs-toggle="modal" data-bs-target="#addEditReviewFormModal"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region_id="{{ $currentRegion }}"
       href="{{ route('performance.review.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle me-1"></i> Create review cycle
    </a>
@endcan
<div class="review-filters d-flex align-items-center" style="display: none; gap:10px;">
    <label class="form-label mb-0 pb-0">Filter by </label>
    <input type="text" id="filter_by_range_review" class="form-control daterange" placeholder="Date Range"  style="max-width: 120px;" autocomplete="off">
    @if( $regions  && $isAdmin)
        <select id="filter_by_region_review" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" >
            <option value="" selected>Region</option>
            @foreach( $regions as $region )
                <option value="{{ $region->id }}"> {{ $region->short_name}} </option>
            @endforeach
        </select>
    @endif
    <select id="filter_by_status_review" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="1">
        <option value="" selected>Status</option>
        @foreach( $statuses as $status )
            <option value="{{ $status }}"> {{ ucfirst($status) }} </option>
        @endforeach
    </select>
</div>
<div class="border-0 border-start border-4 border-danger bg-danger p-4" style="--bs-bg-opacity: .1;"><i class="fa-solid fa-triangle-exclamation text-danger"></i> The review process runs for 8 weeks and has 6 phases with appropriate due dates.</div>
<table id="reviewsDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Employee</th>
        <th>Type</th>
        <th>Review process</th>
        <th>Current phase</th>
        <th>Phase Due Date</th>
        <th>Status</th>
        <th width="120px" class="text-center">Actions</th>
    </tr>
    </thead>
</table>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {

            const reviewsDataTableEl = $('#reviewsDataTable');
            let dateRange = '';
            const reviewsDataTable = reviewsDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Review Cycles'
                        }
                    },
                },
                ajax: {
                    url: '{{ route('performance.review.manager.data') }}',
                    data: function (d) {
                        d.region = $('#filter_by_region_review').val();
                        // d.status = $('#filter_by_status_review').val();
                        d.date_range = dateRange;
                    }
                },
                columns: [
                    { data: 'employee', name: 'employee'},
                    { data: 'type', name: 'type'},
                    { data: 'review_process', name: 'review_process'},
                    { data: 'phase', name: 'phase'},
                    { data: 'phase_due_date', name: 'phase_due_date'},
                    { data: 'status', name: 'status'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],

                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = reviewsDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = reviewsDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = reviewsDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = reviewsDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        search.hide();
                    }

                    const filters = layoutEnd.find('.review-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.review-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-review');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-review').show());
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
            reviewsDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });

            $(document).on('change', '.review-filters select, .review-filters input', function () {
                if($(this).hasClass('daterange') && $(this).val() === ''){
                    dateRange = '';
                }

                // Reload table after all filters applied
                reviewsDataTable.ajax.reload()
            });

            $('.daterange').on('apply.daterangepicker', function(ev, picker) {
                dateRange = picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD')
                reviewsDataTable.ajax.reload()
            });

            $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');  // Resets to placeholder
                dateRange = '';
                reviewsDataTable.ajax.reload()
            });

            $(document).on('change', '#filter_by_status_review', function () {
                const columnIndex = $(this).data('column');

                if(!columnIndex) return;
                let selectedValues = $(this).val();

                // Make sure it's always an array
                selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                //console.log(selectedValues);

                if (selectedValues.length > 0) {
                    let regex = selectedValues.join('|');
                    reviewsDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                } else {
                    reviewsDataTable.column(columnIndex).search('');
                }

                // Redraw table after all filters applied
                reviewsDataTable.draw();
            });
        });
    });
</script>
