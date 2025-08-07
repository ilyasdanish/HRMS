@can( 'performance-review-create' )
    <a class="btn btn-primary btn-sm text-white create-review"
       data-bs-toggle="modal" data-bs-target="#addEditReviewFormModal"
       data-bs-row-id=""
       data-bs-employee=""
       data-bs-manager=""
       data-bs-peer_ids=""
       data-bs-direct_ids=""
       data-bs-internal_ids=""
       data-bs-from=""
       data-bs-to=""
       data-bs-type=""
       href="{{ route('performance.review.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle me-1"></i> Create review cycle
    </a>
@endcan
<div class="review-filters d-flex align-items-center" style="display: none; gap:10px;">
    <label class="form-label mb-0 pb-0">Filter by </label>
{{--    <input type="text" id="filter_by_range_review" class="form-control daterange" placeholder="Date Range"  style="max-width: 120px;" autocomplete="off">--}}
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
@can( 'performance-review-create' )
    <div class="border-0 border-start border-4 border-primary bg-primary p-4" style="--bs-bg-opacity: .1;">
        <i class="fa-solid fa-triangle-exclamation text-primary"></i> Note: The review process runs for 8 weeks and has 6 phases with appropriate due dates.
    </div>
@endcan
<table id="reviewsDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th>Employee</th>
            <th>Type</th>
            <th>Review process</th>
            <th>Current phase</th>
            <th>Phase Due Date</th>
            <th>Status</th>
            <th width="180px" class="text-center">Actions</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="addEditReviewFormModal" tabindex="-1" aria-labelledby="addEditReviewFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('performance.review.submit') }}" enctype="multipart/form-data"  class="needs-validation">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditReviewFormModalLabel">Add/Edit Cycle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.performance.manager.review.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary">Create Review Cycle</button>
                </div>
            </form>
        </div>
    </div>
</div>
@can( 'performance-review-create-goals' )
    <div class="modal fade" id="addEditGoalFormModal" tabindex="-1" aria-labelledby="addEditGoalFormModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('performance.review.goals.submit') }}" enctype="multipart/form-data"  class="needs-validation">
                    <input type="hidden" name="performance_review_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditGoalFormModalLabel">Set Employee Goals</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="row">
                            @for( $i= 0; $i < 5; $i++ )
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="goal-title-{{ $i }}" class="form-label">Goal #{{ $i + 1 }}</label>
                                        <input type="text" name="goals[{{ $i }}][title]" id="goal-title-{{ $i }}" value="" placeholder="Edit text..." class="form-control  required-field" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="goal-target-{{ $i }}" class="form-label">Target</label>
                                        <input type="text" name="goals[{{ $i }}][target_criteria]" id="goal-target-{{ $i }}" value="" placeholder="Edit text..." class="form-control  required-field" required>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-outline-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan

<div class="modal fade" id="addEditScheduleMeetingFormModal" tabindex="-1" aria-labelledby="addEditScheduleMeetingFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('performance.review.schedule.meeting') }}" enctype="multipart/form-data"  class="needs-validation">
                <input type="hidden" name="performance_review_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditScheduleMeetingFormModalLabel">Schedule Meeting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="meeting_date" class="form-label">Date <span class="text-danger required-star"> *</span></label>
                                <input type="date" name="meeting_date" id="meeting_date" value="" placeholder="mm/dd/yy" class="form-control  required-field" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="meeting_time" class="form-label">Tile <span class="text-danger required-star"> *</span></label>
                                <input type="time" name="meeting_time" id="meeting_time" value="" placeholder="mm/dd/yy" class="form-control  required-field" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="meeting_date" class="form-label">Duration <span class="text-danger required-star"> *</span></label>
                                <input type="number" name="meeting_duration" id="meeting_duration" value="" placeholder="select minimum 90 mins..." class="form-control  required-field" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary">Schedule Meeting</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            let tableTitle = 'Employee Performance Review';
            @can( 'performance-review-create' )
                tableTitle = 'Review Cycles';
            @endcan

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
                            text: tableTitle
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Add custom filters directly to the data object
                    data.region = $('#filter_by_region_review').val();
                    // data.status = $('#filter_by_status_review').val();
                    // data.date_range = dateRange;

                    // Delay actual request by 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('performance.review.manager.data') }}',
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
                    { data: 'employee', name: 'employee'},
                    { data: 'type', name: 'type', className: 'text-capitalize'},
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

            var addEditReviewFormModal = document.getElementById('addEditReviewFormModal')
            addEditReviewFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });

            addEditReviewFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');

                const button = event.relatedTarget;
                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const employee = button.getAttribute('data-bs-employee');
                const type = button.getAttribute('data-bs-type');
                const from = button.getAttribute('data-bs-from');
                const to = button.getAttribute('data-bs-to');
                let manager = button.getAttribute('data-bs-manager');
                let peer_ids = button.getAttribute('data-bs-peer_ids');
                let direct_ids = button.getAttribute('data-bs-direct_ids');
                let internal_ids = button.getAttribute('data-bs-internal_ids');

                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputEmployee = $thisModel.querySelector('select[name="employee_id"]');
                const modalBodyInputType = $thisModel.querySelector('select[name="type"]');
                const modalBodyInputFrom = $thisModel.querySelector('input[name="start_date"]');
                const modalBodyInputTo = $thisModel.querySelector('input[name="end_date"]');
                const modalBodyInputManager = $thisModel.querySelector('select[name="manager_id"]');
                const modalBodyInputPeer = $thisModel.querySelector('select[name="peer_ids[]"]');
                const modalBodyInputDirect = $thisModel.querySelector('select[name="direct_report_ids[]"]');
                const modalBodyInputInternal = $thisModel.querySelector('select[name="internal_customer_ids[]"]');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputType.value = type ?? "";
                modalBodyInputFrom.value = from ?? "";
                modalBodyInputTo.value = to ?? "";

                // First, check if peer_ids is a valid string and parse it if necessary
                peer_ids = peer_ids ? JSON.parse(peer_ids) : [];

                direct_ids = direct_ids ? JSON.parse(direct_ids) : [];
                internal_ids = internal_ids ? JSON.parse(internal_ids) : [];
                manager = manager ? JSON.parse(manager) : [];

                // Trigger change events for select2
                $(modalBodyInputEmployee).trigger('change');
                $(modalBodyInputType).trigger('change');

                $(modalBodyInputPeer).val(peer_ids).trigger('change');
                $(modalBodyInputDirect).val(direct_ids).trigger('change');
                $(modalBodyInputInternal).val(internal_ids).trigger('change');
                $(modalBodyInputManager).val(manager).trigger('change');

                // Enable submit button
                submitButton.disabled = false;

                if(submitButton && row_id){
                    submitButton.innerText = 'Update Review Cycle';
                }else{
                    submitButton.innerText = 'Create Review Cycle';
                }


            });



            const employeeIdEl = document.getElementById("employee_id");
            const managerEl = document.getElementById("manager_id");

            $(employeeIdEl).on('select2:select', function (e) {
                const selectedOption = e.params.data.element;
                const reportTo = selectedOption.getAttribute('data-report-to');
                if(reportTo != ''){
                    managerEl.value = reportTo
                }else{
                    managerEl.value = '';
                }

                $(managerEl).trigger('change');
            });


            var addEditGoalFormModal = document.getElementById('addEditGoalFormModal')
            addEditGoalFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });

            addEditGoalFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');

                const button = event.relatedTarget;
                // Extract info from data attributes
                const review_id = button.getAttribute('data-bs-row-review_id');
                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="performance_review_id"]');


                // Set input values
                modalBodyInputId.value = review_id ?? "";
                // Enable submit button
                submitButton.disabled = false;

            });

            const reviewModalForm = addEditReviewFormModal.querySelector('form');
            reviewModalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitForm(this);
            });
            const goalsModalForm = addEditGoalFormModal.querySelector('form');
            goalsModalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitForm(this);
            });

            function submitForm($form) {
                const parentModel = $form.closest('.modal');
                const url = $form.getAttribute('action');
                const submitButton = $form.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                const formData = new FormData($form);

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            reviewsDataTable.ajax.reload();
                            hideBootstrapModel(parentModel, 'hide');
                            submitButton.disabled = false;
                            $form.reset();
                            $form.classList.remove('was-validated');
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
            }

            $(document).on('change', '.changePhase', function () {
                const select = $(this);
                const reviewId = select.data('id');
                const newPhase = select.val();

                // Optionally disable select while processing
                select.prop('disabled', true);
                const url = '{{ route('performance.review.change.phase') }}';
                const formData = {
                    phase: newPhase,
                    reviewId: reviewId,
                };

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            reviewsDataTable.ajax.reload();
                            select.prop('disabled', false);
                        } else {
                            showToast(response.message, 'error');
                            select.prop('disabled', false);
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
                        select.prop('disabled', false);
                    });
            });


        });
    });
</script>
