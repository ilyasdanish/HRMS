<div class="gratuity-filters d-flex align-items-center" style="display: none; gap:10px;">
    <label class="form-label mb-0 pb-0">Filter by </label>
    @if( $regions  && $isAdmin)
        <select id="filter_by_region_salary" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="7">
            <option value="" selected>Region</option>
            @foreach( $regions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    @endif
</div>
<table id="gratuityDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th>ID#</th>
            <th>Employee</th>
            <th>Join Date</th>
            <th>Service Years</th>
            <th>Basic Salary</th>
            <th>Gratuity Fund</th>
            <th>Currency</th>
            <th>Region</th>
        </tr>
    </thead>
</table>


<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const gratuityDataTableEl = $('#gratuityDataTable');
            const fileTypes = {!! json_encode($fileTypes) !!};
            let showGratuityArchived = false; // default: don't show archived
            const gratuityDataTable = gratuityDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                pageLength: 100,
                order: [[0, 'asc']], // 👈 0 = first column, 'desc' = descending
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
                            text: 'Gratuity Funds'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Add custom filters directly to the data object
                    data.archived = showGratuityArchived ? 1 : 0;

                    // Delay actual request by 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('gratuity.data') }}',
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
                    { data: 'employee_id', name: 'employee_id'},
                    { data: 'name', name: 'name'},
                    { data: 'joining_date', name: 'joining_date'},
                    { data: 'service_years', name: 'service_years' },
                    { data: 'basic_salary', name: 'basic_salary' },
                    { data: 'amount', name: 'amount' },
                    { data: 'paid_currency', name: 'paid_currency' },
                    { data: 'region', name: 'region' }

                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = gratuityDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = gratuityDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = gratuityDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = gratuityDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        //search.hide();
                    }

                    const filters = layoutEnd.find('.gratuity-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.gratuity-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveGratuityButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveGratuityButton').show());
                    }

                    const createButton = layoutEnd.find('.create-gratuity');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-gratuity').show());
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

            $('#archiveGratuityButton').on('click', function () {
                showGratuityArchived = !showGratuityArchived; // Toggle filter
                gratuityDataTable.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showGratuityArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            $(document).on('change', '.gratuity-filters select, .gratuity-filters input', function () {
                $('select, input', '.gratuity-filters').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        gratuityDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        gratuityDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                gratuityDataTable.draw();
            });

            // Reinitialize tooltips after DataTable redraw
            gratuityDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');

            });


        });
    });
</script>
