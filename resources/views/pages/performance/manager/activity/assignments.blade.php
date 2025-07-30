@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3 d-print-none">
        <div class="text-start">
            <div class="actions">
                <a class="btn btn-primary-soft btn-sm mb-2" href="{{ route($redirectToPage) ?? 'javascript:history.go(-1);'}}"><i class="fa fa-arrow-left"></i> Back</a>
            </div>
        </div>
        <div class="text-end">
            <div class="actions">

            </div>
        </div>
    </div>

    <table id="activities" class="table table-hover align-middle dataTable no-footer">
        <thead class="table-light">
        <tr>
            <th>Name</th>
            <th>Department</th>
            <th>Region</th>
            <th>Date Submitted</th>
            <th>Status</th>
            <th>Manager Rating</th>
            <th width="120px" class="text-center">Action</th>
        </tr>
        </thead>
    </table>

    <div class="activity-filters d-flex align-items-center" style="display: none; gap:10px;">
        <label class="form-label mb-0 pb-0">Filter by </label>
        @if( $regions  && $isAdmin)
            <select id="filter_by_region_activity" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="2">
                <option value="" selected>Region</option>
                @foreach( $regions as $region )
                    <option value="{{ $region->name }}"> {{ $region->name}} </option>
                @endforeach
            </select>
        @endif
        <select id="filter_by_status_activity" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="4">
            <option value="" selected>Status</option>
            @foreach( $statuses as $status )
                @if( $status === 'upcoming') @continue; @endif
                <option value="{{ $status }}"> {{ ucfirst($status) }} </option>
            @endforeach
        </select>
    </div>
    <div class="modal fade" id="addEditRatingModal" tabindex="-1" aria-labelledby="addEditRatingModalLabel" aria-hidden="true">
        <form method="POST" action="{{ route('performance.activity.rate.report', ['assignment_uuid']) }}" class="needs-validation">
            <input name="assignment_id" type="hidden">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditRatingModalLabel">Manager Rating</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                            <div class="form-group">
                                <label for="name" class="col-form-label">Rate the employee overall performance (1-10) <span class="text-danger required-star"> *</span></label>
                                <input type="number"
                                       name="rating"
                                       id="rating"
                                       min="1"
                                       max="10"
                                       step="0.1"
                                       value=""
                                       placeholder="8.5"
                                       class="form-control required-field"
                                       required
                                >
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                            <div class="form-group">
                                <label class="mb-3" for="comments">Comments <span class="text-danger required-star"> *</span></label>
                                <textarea id="comments" name="comments" rows="3" class="form-control  required-field" placeholder="write a few words..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('custom-scripts-tail')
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
                    pageLength: 100,
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-20 mb-0',
                                text: '{{ $activity->title }}'
                            }
                        },
                    },
                    ajax: {
                        url: '{{ route('performance.activity.assignments.data') }}',
                        data: function (d) {
                            d.activity_id = {{ $activity->id }};
                        }
                    },
                    columns: [
                        { data: 'employee', name: 'employee'},
                        { data: 'department', name: 'department'},
                        { data: 'region', name: 'region', visible: {{ $isAdmin && $regions ? 'true': 'false' }}},
                        { data: 'submitted_at', name: 'submitted_at'},
                        { data: 'status', name: 'status'},
                        { data: 'rating', name: 'rating', className: 'text-center'},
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
                    $('select, input', '.activity-filters').each(function () {
                        const columnIndex = $(this).data('column');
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
                    });

                    // Redraw table after all filters applied
                    activitiesDataTable.draw();
                });
                var addEditRatingModal = document.getElementById('addEditRatingModal')
                addEditRatingModal.addEventListener('hidden.bs.modal', function () {
                    $(this).attr('aria-hidden', 'true');
                });
                addEditRatingModal.addEventListener('show.bs.modal', function (event) {
                    $(this).removeAttr('aria-hidden');
                    const $thisModel = event.target;
                    const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');

                    const button = event.relatedTarget;

                    // Extract info from data attributes
                    const row_id = button.getAttribute('data-bs-row-id');
                    const rating = button.getAttribute('data-bs-rating');
                    const comments = button.getAttribute('data-bs-comments');


                    // Select modal elements
                    const modalBodyInputId = $thisModel.querySelector('input[name="assignment_id"]');
                    const modalBodyInputRating = $thisModel.querySelector('input[name="rating"]');
                    const modalBodyInputComments = $thisModel.querySelector('textarea[name="comments"]');


                    // Set input values
                    modalBodyInputId.value = row_id ?? "";
                    modalBodyInputRating.value = rating ?? "";
                    modalBodyInputComments.value = comments ?? "";

                    // Enable submit button
                    submitButton.disabled = false;

                });

                const modalRatingForm = addEditRatingModal.querySelector('form');
                modalRatingForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const $thisForm = this;
                    const parentModel = $thisForm.closest('.modal');
                    const action = $thisForm.getAttribute('action');
                    const url = action.replace('assignment_uuid', $thisForm.querySelector('input[name="assignment_id"]').value);

                    const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                    // Serialize the form data to an object
                    const data = $($thisForm).serializeArray();

                    const method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(data, method, url)
                        .done((response) => {
                            $('html').removeClass('loader');
                            if (response.success) {
                                showToast(response.message, 'success');
                                activitiesDataTable.ajax.reload();
                                hideBootstrapModel(parentModel, 'hide');
                                submitButton.disabled = false;
                                $thisForm.reset();
                                $thisForm.classList.remove('was-validated');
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
@endsection
