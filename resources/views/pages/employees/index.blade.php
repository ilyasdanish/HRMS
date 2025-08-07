@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">

            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs dataTableTabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-onboarding-tab" data-bs-toggle="tab" data-bs-target="#onboarding" type="button" role="tab" aria-controls="nav-onboarding" aria-selected="true">Onboarding Process</button>
            <button class="nav-link" id="nav-company-chart-tab" data-bs-toggle="tab" data-bs-target="#company-chart" type="button" role="tab" aria-controls="nav-company-chart" aria-selected="true">Company Chart</button>
            <button class="nav-link" id="nav-directory-tab" data-bs-toggle="tab" data-bs-target="#directory" type="button" role="tab" aria-controls="nav-directory" aria-selected="false">Employee Directory</button>
            <button class="nav-link" id="nav-changes-tab" data-bs-toggle="tab" data-bs-target="#changes" type="button" role="tab" aria-controls="nav-changes" aria-selected="false">Employee Changes</button>
{{--            <button class="nav-link" id="nav-grievances-tab" data-bs-toggle="tab" data-bs-target="#grievances" type="button" role="tab" aria-controls="nav-grievances" aria-selected="false">Grievances</button>--}}
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        <div class="tab-pane fade show active" id="onboarding" role="tabpanel" aria-labelledby="nav-onboarding-tab">
            @include('pages.employees.partials.onboarding', ['checklists' => $checklists])
        </div>
        <div class="tab-pane fade" id="company-chart" role="tabpanel" aria-labelledby="nav-company-chart-tab">
            @include('pages.employees.partials.company-chart')
        </div>
        <div class="tab-pane fade" id="directory" role="tabpanel" aria-labelledby="nav-directory-tab">
            @include('pages.employees.partials.directory')
        </div>
        <div class="tab-pane fade" id="changes" role="tabpanel" aria-labelledby="nav-changes-tab">
            @include('pages.employees.changes')
        </div>
{{--        <div class="tab-pane fade" id="grievances" role="tabpanel" aria-labelledby="nav-grievances-tab">--}}
{{--        </div>--}}
    </div>

@endsection

@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                let employeeTitle = document.createElement('div');
                employeeTitle.innerHTML = '<h3 class="fs-16">Employee Database</h3>';
                const itemPerPage = 10;
                // Initialize DataTable
                const dataTableEl = $('#dataTable');
                const dataTable = dataTableEl.DataTable({
                    processing: true,
                    serverSide: false,
                    ordering: true,
                    colReorder: {
                        columns: ':not(:first-child):not(:last-child)'
                    },
                    columnDefs: [
                        {
                            targets: 13,
                            searchable: false,
                            orderable: false,
                        },
                    ],
                    search: {
                        return: false,
                    },
                    language: {
                        searchBuilder: {
                            title: false,
                            add: 'Filter +',
                        },
                        entries: {
                            _: 'employees',
                            1: 'employee'
                        }
                    },
                    layout: {
                        topStart: employeeTitle,
                        topEnd: {
                            buttons: [
                                {
                                    extend: 'excelHtml5',
                                    text: 'Excel',
                                    className: 'btn btn-primary-soft'  // Custom class for Excel button
                                },
                                {
                                    extend: 'csvHtml5',
                                    text: 'CSV',
                                    className: 'btn btn-primary-soft'  // Custom class for CSV button
                                },
                                {
                                    extend: 'pdfHtml5',
                                    text: 'PDF',
                                    className: 'btn btn-primary-soft'  // Custom class for PDF button
                                }
                            ],
                        },
                    },
                    paging: true,
                    info: true,
                    initComplete: function () {
                        // Get reference to table instance
                        let api = this.api();
                        let $filtersContainer = $('.dt-filters');

                        let excludeColumns = [];
                        @if($isAdmin)
                            excludeColumns = [3, 4, 9, 10, 14];
                        @else
                            excludeColumns = [3, 4, 8, 9, 13];
                        @endif

                        // Loop through each column
                        api.columns().every(function () {
                            let column = this;
                            let columnIndex = column.index();
                            let headerText = $(column.header()).text().trim();

                            // Skip columns with no filtering (e.g., actions column)
                            if (excludeColumns.includes(columnIndex)) return;

                            // Create div container for the filter
                            let filterWrapper = $('<div class="col-md-3 mb-4"></div>');

                            // Create dropdown for each column
                            let select = $('<select id="filter' + headerText + '" allowClear="false" placeholder="Filter by ' + headerText + '" class="form-select select2 basic-select2" multiple>' +

                                '</select>')
                                .on('change', function () {

                                    let selectedValues = $(this).val() || []; // Ensure an array even if no selection
                                    console.log(selectedValues);

                                    // Remove empty values
                                    selectedValues = selectedValues.filter(value => value.trim() !== "");

                                    if (selectedValues.length > 0) {
                                        let regex = selectedValues.map(value => $.fn.dataTable.util.escapeRegex(value)).join('|'); // Create regex for OR search
                                        console.log(column, regex);
                                        column.search(regex, true, false).draw();
                                    } else {
                                        column.search('').draw(); // Clear filter
                                    }
                                });

                            // Custom dropdown values for specific columns
                            if (headerText === 'Employee Name' || headerText === 'Name') {
                                var selectValues = $('#employee_name').html();
                                select.append(selectValues);
                                // } else if (headerText === 'Status') {
                                //     select.append('<option value="Active">Active</option>');
                                //     select.append('<option value="Onboarding">Onboarding</option>');
                                //     select.append('<option value="Offboarding">Offboarding</option>');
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
                        dtLength.hide();

                        $(this).parent().addClass('table-responsive');

                        // Add column visibility button if it doesn't already exist
                        if ($('.dt-layout-end .column-dropdown').length === 0) {
                            $('.dt-buttons').parent().append($('.column-dropdown'));
                        }

                        // Add column visibility button if it doesn't already exist
                        const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                        const createButton = layoutEnd.find('.create-new-employee');
                        if (createButton.length === 0) {
                            $(layoutEnd).append($('.create-new-employee').show());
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
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });

                // Restore column order on page load
                const savedOrder = JSON.parse(localStorage.getItem('columnOrder'));
                if (savedOrder) {
                    dataTable.colReorder.order(savedOrder); // Apply saved column order
                }

                dataTable.on('column-reorder', function () {
                    // Get the new column order using the colReorder plugin
                    const newOrder = dataTable.colReorder.order(); // Array of column indices in the new order
                    // Save the new order to localStorage
                    localStorage.setItem('columnOrder', JSON.stringify(newOrder));
                    // Recreate dropdown items after column reorder
                    createDropdownFromColumns();
                });

                // Restore column visibility and create dropdown
                restoreVisibilityPreferences();

                // Create dropdown items dynamically from DataTable columns
                function createDropdownFromColumns() {
                    const dropdownMenu = document.querySelector('.column-dropdown .dropdown-menu');
                    dropdownMenu.innerHTML = ''; // Clear existing items

                    dataTable.columns().every(function (index) {
                        const column = this;
                        const columnTitle = column.header().textContent.trim(); // Get column title
                        const isVisible = column.visible(); // Get visibility state

                        // Create the dropdown item
                        const listItem = document.createElement('li');
                        const label = document.createElement('label');
                        label.className = 'dropdown-item';

                        const input = document.createElement('input');
                        input.type = 'checkbox';
                        input.className = 'toggle-column form-check-input';
                        input.dataset.columnIndex = index; // Set column index
                        input.checked = isVisible; // Set checked state based on visibility

                        // Add event listener for toggling visibility
                        input.addEventListener('change', function () {
                            column.visible(this.checked); // Toggle column visibility
                            saveVisibilityPreferences(); // Save preferences to localStorage
                        });

                        label.appendChild(input);
                        label.appendChild(document.createTextNode(` ${columnTitle}`));
                        listItem.appendChild(label);
                        dropdownMenu.appendChild(listItem);
                    });
                }

                // Save visibility preferences to localStorage
                function saveVisibilityPreferences() {
                    const visibilityPreferences = {};
                    dataTable.columns().every(function (index) {
                        visibilityPreferences[index] = this.visible();
                    });
                    localStorage.setItem('columnVisibility', JSON.stringify(visibilityPreferences));
                }

                // Restore visibility preferences on page load
                function restoreVisibilityPreferences() {
                    const savedVisibility = JSON.parse(localStorage.getItem('columnVisibility')) || {};
                    dataTable.columns().every(function (index) {
                        const isVisible = savedVisibility[index] ?? true; // Default to visible
                        this.visible(isVisible);
                    });
                    createDropdownFromColumns(); // Recreate the dropdown with updated visibility
                }


                $(document).on('change', 'input[type=checkbox][data-toggle="toggle"], select.change_status', function () {
                    var parentTr = $(this).parents('tr');
                    var value = $(this).val();
                    var url = "{!! $routeChangeStatus !!}";
                    var data = {
                        'employee_id': $(this).data('employee-id'),
                        'status': value
                    };

                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(data, method, url).done(function (response) {
                        if (response.success) {
                            showToast(response.message, 'success');
                            //$('.status .sr-only', parentTr).text(value ? 'Active' : 'Disable');

                        }
                    }).fail(function (xhr, status, error) {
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
                    });

                });

                if(document.getElementById('#pagination-wrapper')) {
                    paginatorInitialize('.row.list', 9, '#pagination-wrapper', '#dataTable_info');
                }

            });
        });
    </script>

@endsection
