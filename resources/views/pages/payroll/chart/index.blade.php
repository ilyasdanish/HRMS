@section('title', 'Payroll')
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
                        <a class="btn btn-primary-soft btn-sm" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}">
                            <i class="fa-sharp fa-solid fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table id="dataTable" class="table  align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>Employee</th>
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
                    @foreach( $row->payslips as $salary )
                        @php
                            $payslipMeta = $salary->meta->pluck('meta_value', 'meta_key')->toArray();
                            $employee = $salary->employee;
                            $employeeFields = $employee?->meta_fields;
                            $totalBenefits = collect();

                            if(!empty($payslipMeta['housing_allowance']))
                                $totalBenefits->push($payslipMeta['housing_allowance']);
                            if(!empty($payslipMeta['other_allowance']))
                                $totalBenefits->push($payslipMeta['other_allowance']);

                        @endphp
                        <tr>
                            <td>{{ $employee->full_name ?? $payslipMeta['employee_name'] ?? 'N/A' }}</td>
                            <td class="text-end">{{ $payslipMeta['basic_salary'] ?? '0' }}</td>
                            <td class="text-end">{{ $totalBenefits->sum()}}</td>
                            <td class="text-end">{{ $payslipMeta['gross_salary'] ?? '0' }}</td>
                            <td class="text-end">{{ $payslipMeta['total_items_additions'] ?? '' }} {{ $payslipMeta['expense'] ?? '' }}</td>
                            <td class="text-end">{{ $payslipMeta['total_deductions'] ?? '' }}</td>
                            <td class="text-end">{{ $payslipMeta['net_salary'] ?? '' }}</td>
                            <td class="text-center"><span class="badge px-3 py-2 bg-{{ $salary->status ? 'success' : 'warning'  }}">{{ $salary->status ? 'Paid' : 'Pending' }}</span></td>
                            <th class="text-center">
                                <a href="{{ route('payroll.salary.payslip', [$salary->uuid]) }}"
                                                                    class="btn btn-primary-soft btn-sm me-1"
                                                                    data-bs-toggle="tooltip"
                                                                    data-bs-placement="top"
                                                                    title="View Payslip">
                                    <i class="fa fa-eye"></i>
                                </a>
                            </th>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot >
                    <tr>
                        <td class="text-start fw-bold" colspan="7">Gross Salary: </td>
                        <td class="text-end fw-bold bg-light" colspan="2">{{ $employeeFields['paid_currency'] ?? ''}} {{ $totals['gross_salary'] ?? '' }}</td>
                    </tr>
                    @if(!empty($totals['addition_salary']))
                        <tr>
                            <td class="text-start fw-bold" colspan="7">Total Additions: </td>
                            <td class="text-end text-success bg-light" colspan="2">{{ $employeeFields['paid_currency'] ?? ''}} {{ $totals['addition_salary']}}</td>
                        </tr>
                    @endif
                    @if(!empty($totals['deduction_salary']))
                        <tr>
                            <td class="text-start fw-bold" colspan="7">Total Deductions: </td>
                            <td class="text-end text-danger bg-light" colspan="2">-{{ $employeeFields['paid_currency'] ?? ''}} {{ $totals['deduction_salary']}}</td>
                        </tr>
                    @endif

                    @if(!empty($totals['net_salary']))
                        <tr>
                            <td class="text-start" colspan="7">
                                <span class="d-flex justify-content-between">Net salary:
                                    <span class="flex-grow-1 text-end fw-semibold">{{ $netSalaryInWords  }}</span>
                                </span>
                            </td>
                            <td class="text-end fw-bold bg-light" colspan="2">{{ $employeeFields['paid_currency'] ?? ''}} {{ $totals['net_salary']}}</td>
                        </tr>
                    @endif
                    <tr>

                        <td class="border-0 pt-5" colspan="3">
                            <div class="border-top mx-5 text-center">Prepared by:
                                <b>{{ $row->user?->name ?? 'N/A' }}</b>
                            </div></td>
                        <td class="border-0 pt-5" colspan="3">
                            <div class="border-top mx-5 text-center">Checked by</div>
                        </td>
                        <td  class="border-0 pt-5" colspan="3">
                            <div class="border-top mx-5 text-center">Authorized by
                                @if( isset($row->approver) && $row->approver->name)
                                    : <b>{{ $row->approver->name }}</b>
                                @endif

                            </div>
                        </td>
                    </tr>


                </tfoot>
            </table>
        </div>
        @if( !$row->status && $canApprove )
            <div class="card-footer text-end">
                <a href="{{ $routeApprove }}" class="btn btn-primary">Approved?</a>
            </div>
        @endif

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
                            },
                            {
                                extend: 'print',
                                text: 'Print',
                                className: 'btn btn-primary-soft',
                                exportOptions: {
                                    columns: ':not(.no-print)' // Hide columns with class "no-print"
                                }
                            }
                        ]
                    },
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
                dataTable.columns().every(function() {

                    var column = this;

                    // Skip column if default visibility is false
                    if (!column.visible()) {
                        return;
                    }

                    var allEmpty = column
                        .data()
                        .toArray()
                        .every(function(value) {
                            return value === null || value === "" || value === undefined;
                        });

                    if (allEmpty) {
                        column.visible(false);
                    }else{
                        column.visible(true);
                    }
                });
            });
        });
    });
</script>
@endsection
