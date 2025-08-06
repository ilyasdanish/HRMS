<div class="mt-5"></div>
<table id="reviewFeedbacks" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th>Employee</th>
            <th>Feedback Type</th>
            <th>Review period</th>
            <th>Due Date</th>
            <th width="120px" class="text-center">Actions</th>
        </tr>
    </thead>
</table>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const reviewFeedbacksDataTableEl = $('#reviewFeedbacks');
            const reviewFeedbacksDataTable = reviewFeedbacksDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            html: 'Feedback<p class="fs-14 pt-2 fw-normal">This section is where you can provide feedback about your colleagues. Please submit your feedback by the due date.</p>'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Delay for 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('performance.review.feedbacks') }}',
                            data: data,
                            success: function (response) {
                                callback(response);
                            }
                        });
                    }, 1000); // 1000 ms = 1 second
                },
                columns: [
                    { data: 'employee', name: 'employee'},
                    { data: 'type', name: 'type', className: 'text-capitalize'},
                    { data: 'review_process', name: 'review_process'},
                    { data: 'phase_due_date', name: 'phase_due_date'},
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
            reviewFeedbacksDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });


        });
    });
</script>
