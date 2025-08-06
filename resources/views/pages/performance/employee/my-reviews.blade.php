<div class="mt-5"></div>
<table id="myReviews" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th>Type</th>
            <th>Review period</th>
            <th>Current phase</th>
            <th>Phase Due Date</th>
            <th>Status</th>
            <th>Completion Date</th>
            <th width="120px" class="text-center">Actions</th>
        </tr>
    </thead>
</table>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const myReviewsDataTableEl = $('#myReviews');
            const myReviewsDataTable = myReviewsDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'My Performance Reviews'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Delay for 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('performance.review.my.reviews') }}',
                            data: data,
                            success: function (response) {
                                callback(response);
                            }
                        });
                    }, 1000); // 1000 ms = 1 second
                },
                columns: [
                    { data: 'type', name: 'type', className: 'text-capitalize'},
                    { data: 'review_process', name: 'review_process'},
                    { data: 'phase', name: 'phase'},
                    { data: 'phase_due_date', name: 'phase_due_date'},
                    { data: 'status', name: 'status'},
                    { data: 'completion_date', name: 'completion_date'},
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
            myReviewsDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });


        });
    });
</script>
