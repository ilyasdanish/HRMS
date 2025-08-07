<table id="changesDataTable" class="table table-hover table-bordered align-middle changesDataTable no-footer">
    <thead class="table-light">
    <tr>
        <th width="50px">No</th>
        <th>Title</th>
        <th>Employee</th>
        <th>Submit On</th>
        <th>Submitted by</th>
        <th>Approved by</th>
        <th>Status</th>
        <th width="70px" class="text-center">Action</th>
    </tr>
    </thead>
</table>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const changesDataTableEl = $('#changesDataTable');
            const changesDataTable = changesDataTableEl.DataTable({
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
                            text: 'Employee Changes Requests'
                        }
                    },
                },

                ajax: function (data, callback, settings) {
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('employee.changes.approval.list') }}',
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
                    { data: 'title', name: 'title'},
                    { data: 'employee', name: 'employee'},
                    { data: 'created_on', name: 'created_on' },
                    { data: 'user', name: 'user' },
                    { data: 'approver', name: 'approver'},
                    { data: 'status', name: 'status'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = changesDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = changesDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = changesDataTableEl.closest('.dt-container').find('.dt-length');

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
            changesDataTable.on('draw.dt', function () {
                toolTipReInitialize();
            });


        });

    });
</script>
