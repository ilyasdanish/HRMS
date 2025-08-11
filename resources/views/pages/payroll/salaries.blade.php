@section('title', 'Salaries')
@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal text-muted mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs dataTableTabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-remuneration-tab" data-bs-toggle="tab" data-bs-target="#remuneration" type="button" role="tab" aria-controls="nav-remuneration" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        <div class="tab-pane fade show active" id="remuneration" role="tabpanel" aria-labelledby="nav-remuneration-tab">
            <div class="row row-cols-1 row-cols-sm-3 row-cols-md-2 row-cols-lg-3 g-4 mt-4">
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body ps-4">
                            <button type="button" class="btn btn-transparent float-end toggleSalary"><i class="fa fa-eye-low-vision"></i></button>
                            <p class="mt-4 mb-2">Net Salary</p>
                            <div class="salary-text blurred w-auto pe-4"><span class="text-primary fs-30">{{ $currentEmployeeFields['gross_salary'] ?? 'NA' }} </span><span class="fs-16">{{ $currentEmployeeFields['paid_currency'] ?? 'AED' }}</span> </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body ps-4">
                            <button type="button" class="btn btn-transparent float-end toggleSalary"><i class="fa fa-eye-low-vision"></i></button>
                            <p class="mt-4 mb-2">Year to Date Earnings</p>
                            <div class="salary-text blurred w-auto pe-4"><span class="text-primary fs-30">{{ number_format($yearToDateEarnings, 2) }}</span><span class="fs-16">{{ $currentEmployeeFields['paid_currency'] ?? 'AED' }}</span> </div>
                        </div>
                    </div>
                </div>
{{--                <div class="col">--}}
{{--                    <div class="card h-100">--}}
{{--                        <div class="card-body ps-4">--}}
{{--                            <p class="mt-4 mb-2">Deductions (This Month)</p>--}}
{{--                            <div class="w-auto pe-4"><span class="text-primary fs-30">500</span><span class="fs-16">AED</span> </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="col">
                    <div class="position-relative rounded h-100">
                        <a href="{{ !empty($payPolicy) && $payPolicy->latestAttachment ? URL::signedRoute('secure.download' , ['uuid' => $payPolicy->latestAttachment->uuid]) : '#'  }}">
                            <img src="{{ Vite::image('compensation_policy-thumb.png') }}" alt="Pay & Compensation Policy" class="img-fluid rounded border h-100">
                            <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                                <div class="d-flex justify-content-between px-4">
                                    <div class="ms-2 ">
                                        <p class="mb-0 text-white">{{ $payPolicy->name ?? 'Pay & Compensation Policy'}}</p>
                                        <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y', strtotime($payPolicy->updated_at ?? now()))  }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card my-4">
                <div class="card-header d-flex align-items-center justify-content-between py-3">
                    <h6 class="fs-14 mb-0">Compensation</h6>
                    <div class="d-flex">
                        <a href="#"
                           class="d-flex align-items-center collapse-arrow text-dark"
                           data-bs-toggle="collapse" data-bs-target="#compensationDetails"
                           aria-expanded="true" aria-controls="compensationDetails">
                            <i class="ti ti-chevron-down fs-18"></i>
                        </a>
                    </div>

                </div>
                <div class="card-body collapse " id="compensationDetails">
                   <div class="row border-bottom py-2">
                       <div class="col-6 fw-semibold">Basic Salary</div>
                       <div class="col-6">{{ $currentEmployeeFields['basic_salary'] ?? 'NA' }} {{ $currentEmployeeFields['paid_currency'] ?? '' }}</div>
                   </div>
                    <div class="row border-bottom py-2">
                        <div class="col-6 fw-semibold">Transport allowance</div>
                        <div class="col-6">{{ $currentEmployeeFields['transport_allowance'] ?? 'NA' }} {{ $currentEmployeeFields['paid_currency'] ?? '' }}</div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-6 fw-semibold">Housing allowance</div>
                        <div class="col-6">{{ $currentEmployeeFields['housing_allowance'] ?? 'NA' }} {{ $currentEmployeeFields['paid_currency'] ?? '' }}</div>
                    </div>
                    <div class="row border-bottom py-2">
                        <div class="col-6 fw-semibold">Other allowance</div>
                        <div class="col-6">{{ $currentEmployeeFields['other_allowance'] ?? 'NA' }} {{ $currentEmployeeFields['paid_currency'] ?? '' }}</div>
                    </div>
                    <div class="row py-2">
                        <div class="col-6 fw-semibold">Gross salary</div>
                        <div class="col-6 fw-semibold">{{ $currentEmployeeFields['gross_salary'] ?? 'NA' }} {{ $currentEmployeeFields['paid_currency'] ?? '' }}</div>
                    </div>

                </div>
            </div>

            <h4 class="fs-16">Payslips</h4>
            <div class="row">
                <div class="col-md-9">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white-50 d-flex align-items-center justify-content-between py-3" style="--bs-dark-rgb: 74,83,99;">
                            <h6 class="fs-12 mb-0">{{ date('F Y', strtotime($payslip->name ?? now())) }}</h6>
                        </div>
                        <div class="card-body bg-dark" style="--bs-dark-rgb: 52,58,64; padding-left: 5%; padding-right: 5%;">
                            <div class="bg-white mt-2 p-4 mx-auto">
                                <div class="d-flex gap-2 align-items-center">
                                    <h4 class="fs-20 text-uppercase fw-semibold">Payslip</h4>
                                    <span class="fs-14">{{ date('F Y', strtotime($payslip->name ?? now())) }}</span>
                                </div>
                                <div class="bg-light my-3" style="width: 200px; height: 70px;"></div>
                                <h5 class="fs-15 text-muted text-uppercase">{{ $currentEmployee->full_name}}</h5>
                                <div class="row border-bottom py-2">
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Employee Number</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployee->employment_id ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Date Joined</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ date('d M Y', strtotime($currentEmployeeFields['joining_date'] ?? now())) }}</div>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Department</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployee->department->name ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Designation</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployee->position->name ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                 <div class="row border-bottom py-2">
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Bank</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployee->bank->name ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Bank IFSC</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployeeFields['swift_code'] ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">Account</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployeeFields['account_number'] ?? 'N/A' }}</div>
                                    </div>
                                    <div class="col-3">
                                        <div class="text-muted text-uppercase fs-14">IBAN</div>
                                        <div class="text-muted fw-semibold fs-13 text-uppercase">{{ $currentEmployeeFields['iban_num'] ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-light py-1"></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <a href="{{ $payslip ? route('payroll.salary.payslip', [$payslip->uuid]) : "#" }}"  class="btn btn-primary w-100 mb-2 btn-lg download-payslip">
                        <i class="fa fa-download"></i> {{ date('F Y', strtotime($payslip->name ?? now())) }} Payslip</a>
                    <div class="card2">
                        <table id="dataTable" class="table nowrap table-hover  align-middle dataTable no-footer">
                            <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Payslips</th>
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
                                    <td>
                                        {{ $salary->payroll->name }}
                                    </td>
                                    <td>
                                        <a href="{{ route('payroll.salary.payslip', [$salary->uuid]) }}">
                                        {{ date('F Y', strtotime($salary->payroll->name))  }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <h4 class="fs-16 my-3">Quick Actions</h4>
            <div class="row">
                <div class="col-12">
                    <a href="#" class="btn btn-primary me-2"><i class="fa fa-file"></i> Request Salary Certificate</a>
                    <a href="#"  data-bs-toggle="modal" data-bs-target="#gratuityModal" class="btn btn-primary me-2"><i class="fa fa-clock"></i> View Gratuity Balance</a>
                    <a href="#" class="btn btn-primary me-2"><i class="fa fa-clock"></i> View Employment Verification Letter</a>
                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="gratuityModal" tabindex="-1" aria-labelledby="gratuityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="gratuityModalLabel">My Gratuity Balance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    <div class="row  mb-3">
                        <div class="col-6">
                            <label for="joining_date">Join Date</label>
                            <input type="date" id="joining_date" class="form-control" value="{{ $currentEmployeeFields['joining_date'] }}" readonly disabled>
                        </div>
                        <div class="col-6">
                            <label for="year">Years at ENTTEC</label>
                            <input type="text" id="year" class="form-control" value="{{ $gratuity['years_of_service'] ?? '' }}" readonly disabled>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <p class="">Gratuity Calculated
                                <span
                                    data-bs-custom-class="bg-light"
                                    data-bs-trigger="click"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    data-bs-html="true" title="<p>- First 5 years: 21 days salary/year</p>
                                                               <p> - After 5 years: 30 days salary/year </p>
                                                                <p>- Monthly Accrual = (Annual Gratuity / 12)</p>
                                                                "
                                    class="fa fa-info-circle">

                                </span>
                            </p>
                            <p class="fs-22  fw-semibold text-primary">{{ $gratuity['gratuity_amount'] }} {{  $currentEmployeeFields['paid_currency'] ?? 'AED' }}</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary  me-2" data-bs-dismiss="modal">Done</button>
                </div>
            </div>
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
                    paging: true,
                    info: false,
                    ordering: true,
                    serverSide: false,
                    pageLength: 8,
                    searching: false,
                    order: [[0, 'desc']], // 👈 0 = first column, 'desc' = descending
                    columnDefs: [
                        {
                            targets: 0,
                            searchable: false,
                            visible: false,
                        },
                    ],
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

                $(document).on('click', '.toggleSalary', function (){
                    const $thisEl = $(this);
                    const salaryText = $thisEl.closest('.card-body').find('.salary-text');
                    $thisEl.find('.fa').toggleClass('fa-eye-low-vision fa-eye');
                    salaryText.toggleClass('blurred');
                });
            });
        });
    </script>
@endsection
