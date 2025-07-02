@extends('layouts.app')
@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
                <div class="text-end">
                    <div class="actions">
                        @can( $permissionCreate )
                        <a class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                           data-bs-row-id=""
                           data-bs-name=""
                           data-bs-region_id="{{ $currentRegion }}"
                           href="{{ e($routeCreate) }}"
                        >
                            <i class="fa-sharp fa-solid fa-circle-plus"></i> Generate New
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row dt-filters flex-grow-1"></div>
            <table id="dataTable" class="table table-hover table-bordered  align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>Salary Month</th>
                    <th>Office</th>
                    <th>Generate on</th>
                    <th>Generate by</th>
                    <th>Status</th>
                    <th>Approved on</th>
                    <th>Approved by</th>
                    <th width="150px" class="text-center">Action</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
        <form method="POST" action="{{ e($routeSave) }}" enctype="multipart/form-data"  class="needs-validation">
            <input name="row_id" type="hidden">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Salary Month</label>
                                    <input type="month" name="name" id="name" value="{{ old('name',  $row->name ?? '') }}" placeholder="Salary month" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                        @if( $isAdmin )
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="region_id" class="form-label">Generate For</label>
                                        <select name="region_id" class="form-select select2 basic-select2" id="region_id" required>
                                            <option value="">All</option>
                                            @foreach( $regions as $region )
                                                <option value="{{ $region->id }}" {{ old('region_id', $row->region_id ?? '') ==  $region->id ? 'selected' : ''}}>
                                                    {{ $region->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Generate</button>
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
            const itemPerPage = 10;
            // Initialize DataTable
            const dataTableEl = $('#dataTable');
            const dataTable = dataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                order: [[0, 'desc']], // 👈 0 = first column, 'desc' = descending
                language: {
                    searchBuilder: {
                        title: false,
                        add: 'Filter +',
                    },
                    entries: {
                        _: 'salaries',
                        1: 'salary'
                    }
                },
                ajax: '{{ e($routeGetData) }}',
                columns: [
                    { data: 'name', name: 'name'},
                    { data: 'region', name: 'region', visible: {{ $isAdmin ? 'true' : 'false' }}},
                    { data: 'generated_on', name: 'generated_on'},
                    { data: 'generated_by', name: 'generated_by' },
                    { data: 'status', name: 'status'},
                    { data: 'approved_on', name: 'approved_on'},
                    { data: 'approved_by', name: 'approved_by' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                initComplete: function () {
                    // Get reference to table instance
                    let api = this.api();
                    let $filtersContainer = $('.dt-filters');

                    let excludeColumns = [];
                    @if($isAdmin)
                        excludeColumns = [2,3,5,6,7];
                    @else
                        excludeColumns = [1,2,3,5,6,7];
                    @endif

                    // Loop through each column
                    api.columns().every(function () {
                        const column = this;
                        let columnIndex = column.index();
                        let headerText = $(column.header()).text().trim();

                        // Skip columns with no filtering (e.g., actions column)
                        if (excludeColumns.includes(columnIndex)) return;

                        // Create div container for the filter
                        let filterWrapper = $('<div class="col" style="min-width: max-content;"></div>');

                        // Create dropdown for each column
                        let select = '';
                        if (headerText === 'Salary Month' || headerText === 'Salary month') {
                            select = $('<input type="month" id="filter' + headerText + '" allowClear="false" placeholder="Filter by ' + headerText + '" class="form-control form-control-sm" />');
                        }else{
                            select = $('<select  id="filter' + headerText + '" allowClear="false" placeholder="Filter by ' + headerText + '" class="form-select select2 basic-select2 form-select-sm">' +
                                '<option value="">Filter by ' + headerText + '</option>' +
                                '</select>');
                        }

                        select.on('change', function () {
                                let selectedValues = $(this).val(); // Ensure an array even if no selection

                                // Normalize to an array
                                if (!Array.isArray(selectedValues)) {
                                    selectedValues = selectedValues ? [selectedValues] : [];
                                }

                                // Remove empty values
                                selectedValues = selectedValues.filter(value => value.trim() !== "");
                                if (selectedValues.length > 0) {
                                    let regex = selectedValues.map(value => $.fn.dataTable.util.escapeRegex(value)).join('|'); // Create regex for OR search
                                    column.search(regex, true, false).draw();
                                } else {
                                    column.search('').draw(); // Clear filter
                                }
                            });

                        // Custom dropdown values for specific columns
                        if (headerText === 'Employee Name' || headerText === 'Name') {
                            var selectValues = $('#employee_name').html();
                            select.append(selectValues);
                        } else if (headerText === 'Status') {
                            select.append('<option value="Pending">Pending</option>');
                            select.append('<option value="Approved">Approved</option>');
                        } else {
                            // Get unique values for this column and add to dropdown
                            column.data().unique().sort().each(function (d, j) {
                                select.append('<option value="' + d + '">' + d + '</option>');
                            });
                        }

                        // Append select into the div, then append div into the filter container
                        filterWrapper.append(select);
                        $filtersContainer.append(filterWrapper);

                        select2Initialize();
                    });
                },
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableEl.closest('.dt-container').find('.dt-length');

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

                    // Add column visibility button if it doesn't already exist
                    if ($('.dt-layout-start .dt-filters').length === 0) {
                        $('.dt-layout-start').first().append($('.dt-filters'));
                    }
                },

            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');

            });

            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const name = button.getAttribute('data-bs-name');
                const region_id = button.getAttribute('data-bs-region_id');


                // Select modal elements
                const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                const modalBodyInputRegion = addEditFormModal.querySelector('select[name="region_id"]');


                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = name ?? "";
                modalBodyInputRegion.value = region_id ?? "";

                $(modalBodyInputRegion).trigger('change');

                // Enable submit button
                submitButton.disabled = false;

            });




            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                submitButton.disabled = true;
                $('html').addClass('loader');
                var url = modalForm.getAttribute('action');
                // Create a FormData object
                var formData = new FormData(modalForm);

                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            dataTable.ajax.reload();
                            hideBootstrapModel(addEditFormModal, 'hide');
                            submitButton.disabled = false;
                            modalForm.reset();
                            modalForm.classList.remove('was-validated');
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
