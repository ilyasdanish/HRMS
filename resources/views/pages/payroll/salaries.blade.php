@section('title', 'Salaries')
@extends('layouts.app')
@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row dt-filters flex-grow-1"></div>
            <table id="dataTable" class="table table-hover table-bordered  align-middle dataTable no-footer">
                <thead class="table-light">
                    <tr>
                        <th>Salary Month</th>
                        <th>Basic Salary</th>
                        <th>Total Benefits</th>
                        <th>Gross Salary</th>
                        <th>Total Additions</th>
                        <th>Total Deductions</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                        <th width="70px" class="text-center no-print">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach( $payslips as $salary )
                        @php
                            $employee = $salary->employee;
                            $employeeFields = $employee->meta_fields;
                            $payslipMeta = $salary->meta->pluck('meta_value', 'meta_key')->toArray();
                            $totalBenefits = collect();

                            if(!empty($payslipMeta['housing_allowance']))
                                $totalBenefits->push($payslipMeta['housing_allowance']);
                            if(!empty($payslipMeta['other_allowance']))
                                $totalBenefits->push($payslipMeta['other_allowance']);

                        @endphp
                        <tr>
                            <td>{{ $salary->payroll->name ?? '-' }}</td>
                            <td class="text-end">{{ $payslipMeta['basic_salary'] ?? '0' }}</td>
                            <td class="text-end">{{ $totalBenefits->sum()}}</td>
                            <td class="text-end">{{ $payslipMeta['gross_salary'] ?? '0' }}</td>
                            <td class="text-end">{{ $payslipMeta['total_items_additions'] ?? '' }}</td>
                            <td class="text-end">{{ $payslipMeta['total_deductions'] ?? '' }}</td>
                            <td class="text-end">{{ $payslipMeta['net_salary'] ?? '' }}</td>
                            <td class="text-center"><span class="badge px-3 py-2 bg-{{ $salary->status ? 'success' : 'warning'  }}">{{ $salary->status ? 'Paid' : 'Pending' }}</span></td>
                            <th width="70px" class="text-center no-print">
                                <a href="{{ route('payroll.salary.payslip', [$salary->uuid]) }}"
                                   class="btn btn-success-soft btn-sm me-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   title="View Payslip">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </th>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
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
                    paging: false,
                    info: false,
                    ordering: true,
                    serverSide: false,
                    pageLength: 1000,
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
                    layout: {
                        topStart: {
                            buttons: [
                                'excelHtml5',
                                'csvHtml5',
                                'pdfHtml5',
                                {
                                    extend: 'print',
                                    exportOptions: {
                                        columns: ':not(.no-print)' // Hide columns with class "no-print"
                                    }
                                }
                            ]
                        },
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
                            $('.dt-layout-start').first().prepend($('.dt-filters'));
                        }
                    },

                    initComplete: function () {
                        // Get reference to table instance
                        let api = this.api();
                        let $filtersContainer = $('.dt-filters');

                        // Loop through each column
                        api.columns().every(function () {
                            const column = this;
                            let columnIndex = column.index();
                            let headerText = $(column.header()).text().trim();

                            // Skip columns with no filtering (e.g., actions column)
                            if (columnIndex !== 0 && columnIndex !== 7) return;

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
                                    //selectedValues = selectedValues.filter(value => value.trim() !== "");
                                    if (selectedValues.length > 0) {
                                        let regex = selectedValues.map(value => $.fn.dataTable.util.escapeRegex(value)).join('|'); // Create regex for OR search
                                        column.search(regex, true, false).draw();
                                    } else {
                                        column.search('').draw(); // Clear filter
                                    }
                                });

                            // Custom dropdown values for specific columns
                            if (headerText === 'Employee Name' || headerText === 'Name' || headerText === 'Employee') {
                                var selectValues = $('#employee_name').html();
                                select.append(selectValues);
                            } else if (headerText === 'Status') {
                                select.append('<option value="Pending">Pending</option>');
                                select.append('<option value="Paid">Paid</option>');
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
                });

                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });
            });
        });
    </script>
@endsection
