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
                            text: 'My Weekly Reports'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Delay for 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('performance.activity.data') }}',
                            data: data,
                            success: function (response) {
                                callback(response);
                            }
                        });
                    }, 1000); // 1000 ms = 1 second
                },
                columns: [
                    { data: 'title', name: 'title'},
                    { data: 'status', name: 'status'},
                    { data: 'rating', name: 'rating'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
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


        });
    });
</script>

