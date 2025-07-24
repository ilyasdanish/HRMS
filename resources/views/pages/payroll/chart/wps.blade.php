@section('title', $pageTitle)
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
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Routing Agent (Bank Name)</th>
                    <th width="300px">Mode of Payment<br>(WSEC Br, Paytime ATM card, Acct Tr) Please provide IBAN for Bank Acct Transfer </th>
                    <th>Income Fixed</th>
                    <th>Income Variable</th>
                    <th>Income Total</th>
                    <th>Days on Leave</th>
                </tr>
                </thead>
                <tbody>
                    @foreach( $row->payslips as $salary )
                        @php
                            $payslipMeta = $salary->meta->pluck('meta_value', 'meta_key')->toArray();
                            $employee = $salary->employee;
                            $employeeFields = $employee?->meta_fields;
                            $bank = $employee?->bank;
                            $totalBenefits = collect();

                            if(!empty($payslipMeta['housing_allowance']))
                                $totalBenefits->push($payslipMeta['housing_allowance']);
                            if(!empty($payslipMeta['other_allowance']))
                                $totalBenefits->push($payslipMeta['other_allowance']);

                        @endphp
                        <tr>
                            <td>{{ $employeeFields['labour_card_no'] ?? $employee->employment_id ??  $payslipMeta['labour_card_no'] ?? $payslipMeta['employment_id'] ?? 'N/A' }}</td>
                            <td>{{ $employee->full_name ?? $payslipMeta['employee_name'] ?? 'N/A' }}</td>
                            <td class="text-start">{{ $bank->name ?? $payslipMeta['employee_bank'] ?? 'N/A' }}</td>
                            <td class="text-start">{{ $employeeFields['iban_num'] ??  $employeeFields['account_number'] ?? $payslipMeta['iban_num'] ?? $payslipMeta['account_number'] ?? 'N/A'}}</td>
                            <td class="text-end"></td>
                            <td class="text-end"></td>
                            <td class="text-end">{{ $payslipMeta['net_salary'] ?? '' }}</td>
                            <td class="text-end">{{ !empty($payslipMeta['total_deductions']) ? abs($payslipMeta['total_deductions']) : '' }}</td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot >
                    <tr>
                        <td class="text-start fw-bold" colspan="7">Wallstreet monthly fees </td>
                        <td class="text-end fw-bold bg-light" colspan="2">25</td>
                    </tr>
                    <tr>
                        <td class="text-start fw-bold" colspan="7">Wall street Monthly fees per employee </td>
                        <td class="text-end fw-bold bg-light" colspan="2">{{ $row->payslips->count() * 100 }}</td>
                    </tr>
                    <tr>
                        <td class="text-start fw-bold" colspan="7">VAT </td>
                        <td class="text-end fw-bold bg-light" colspan="2">{{ (($row->payslips->count() * 100) + 25) * 0.05 }}</td>
                    </tr>

                    @if(!empty($totals['net_salary']))
                        <tr>
                            <td class="text-start" colspan="7">
                                <span class="d-flex justify-content-between">Total:
                                    <span class="flex-grow-1 text-end fw-semibold">{{ $netSalaryInWords  }}</span>
                                </span>
                            </td>
                            <td class="text-end fw-bold bg-light" colspan="2">{{ $totals['net_salary']}}</td>
                        </tr>
                    @endif
                </tfoot>
            </table>
        </div>
    </div>

@endsection
@section('custom-scripts-tail')
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 100000;
            // Initialize DataTable
            const dataTableEl = $('#dataTable');
            const dataTable = dataTableEl.DataTable({
                processing: true,
                paging: false,
                info: false,
                ordering: false,
                serverSide: false,
                pageLength: itemPerPage,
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
                                text: 'Excel',
                                className: 'btn btn-primary-soft export-to-excel',
                                action: function (e, dt, node, config) {
                                    window.open('{{ route('payroll.salary.wps.sheet.export', $row->uuid) }}');
                                }
                            },
                            // {
                            //     extend: 'csvHtml5',
                            //     text: 'CSV',
                            //     className: 'btn btn-primary-soft'  // Custom class for CSV button
                            // },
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
