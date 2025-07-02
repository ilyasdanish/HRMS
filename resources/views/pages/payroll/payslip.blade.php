@section('title', "Payslip")
@extends('layouts.app')
@section('main-content')

<div class="card mb-4 border-print-none">

    <div class="card-body">
        <div id="viewData">
            <div class="px-5">
                <table width="99%">
                    <tbody>
                    <tr>
                        <td width="30%"></td>
                        <td width="40%" class="text-center">
                            <img style="max-width: 200px;" src="{{ Vite::image('logo.png') }}">
                            <h4 class="mt-3"> <span class="text-uppercase">Payslip ({{ date('F, Y', strtotime($payslip->payroll->name)) }})</span> </h4>
                        </td>
                        <td width="30%"></td>
                    </tr>
                    </tbody>
                </table>
                <br>

                <div class="row">
                    <table width="99%" class="payrollDatatableReport table table-bordered">
                        <tbody>
                        <tr class="text-start">
                            <th width="150px">Employee name</th>
                            <td>{{ $payslip->employee->full_name }}</td>
                        </tr>
                        <tr class="text-start">
                            <th>Position</th>
                            <td>
                                {{ $payslip->employee->position->name }}
                            </td>
                        </tr>
                        <tr class="text-start">
                            <th>Recruitment date</th>
                            <td>{{ !empty($employeeFields['joining_date']) ? date('jS F, Y', strtotime($employeeFields['joining_date'])) : date('jS F, Y') }}</td>
                        </tr>
                        <tr class="text-start">
                            <th>Payslip for</th>
                            <td>{{ date('F, Y', strtotime($payslip->payroll->name)) }}</td>
                        </tr>
                        <tr class="text-start">
                            <th>Status</th>
                            <td class="{{ $payslip->payroll->status ? 'text-success' : 'text-warning'}}">{{ $payslip->payroll->status ? 'Approved/Sent' : 'Pending'}}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>


                <div class="row">
                    <table width="95%" class="payrollDatatableReport table table-striped table-bordered table-hover">
                        <thead>
                        <tr class="alert-warning text-start">
                            <th>Description</th>
                            <th class="text-end">Amount ({{ $employeeFields['paid_currency'] ?? '' }})</th>
                            <th class="text-end">Deduction ({{ $employeeFields['paid_currency'] ?? '' }})</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="text-start">
                            <td>Basic salary</td>
                            <td class="text-end">{{ $payslipMeta['basic_salary'] ?? '0' }}</td>
                            <td></td>

                        </tr>
                        <tr class="text-start">
                            <td>Housing allowance</td>
                            <td class="text-end">{{ $payslipMeta['housing_allowance'] ?? '0' }}</td>
                            <td></td>
                        </tr>
                        <tr class="text-start">
                            <td>Other allowances</td>
                            <td class="text-end">{{ $payslipMeta['other_allowance'] ?? '0' }}</td>
                            <td></td>
                        </tr>
                        @foreach( $additions as $earnings)
                            @if(!empty($earnings->amount))
                                <tr class="text-start">
                                    <td>{{ $earnings->reason ?? 'Extra' }}</td>
                                    <td class="text-end text-success">+{{ $earnings->amount }}</td>
                                    <td></td>
                                </tr>
                            @endif
                        @endforeach
                        @php
                            $totalBenefits = collect();
                            if(!empty($payslipMeta['basic_salary']))
                                $totalBenefits->push($payslipMeta['basic_salary']);
                            if(!empty($payslipMeta['other_allowance']))
                            if(!empty($payslipMeta['housing_allowance']))
                                $totalBenefits->push($payslipMeta['housing_allowance']);
                            if(!empty($payslipMeta['other_allowance']))
                                $totalBenefits->push($payslipMeta['other_allowance']);

                            if(!empty($totalAdditions))
                                $totalBenefits->push($totalAdditions);

                        @endphp
                        @if(!empty($totalBenefits))
                            <tr class="text-start fw-bold">
                                <td>Total Benefits</td>
                                <td class="text-end text-success">{{ round($totalBenefits->sum(), 2) }}</td>
                                <td></td>
                            </tr>
                        @endif

                        @if(!empty($totalUnPaidLeaves))
                            <tr class="text-start">
                                <td>Unpaid Leave</td>
                                <td></td>
                                <td class="text-end text-danger">-{{ round($totalUnPaidLeaves, 2) }}</td>

                            </tr>
                        @endif
                        @foreach( $deductions as $deduction)
                            @if(!empty($deduction->amount))
                                <tr class="text-start">
                                    <td>{{ $deduction->reason ?? 'Extra' }}</td>
                                    <td></td>
                                    <td class="text-end text-danger">-{{ round($deduction->amount, 2) }}</td>

                                </tr>
                            @endif
                        @endforeach

                        @if(!empty($totalDeductions))
                            <tr class="text-start fw-bold">
                                <td>Total Deductions</td>
                                <td></td>
                                <td class="text-end text-danger">-{{ round($totalDeductions, 2) }}</td>

                            </tr>
                        @endif
                        <tr class="text-start alert-warning">
                            <th  colspan="2">
                                <span class="d-flex justify-content-between">Net salary:
                                    <span class="flex-grow-1 text-end fw-normal">{{ $netSalaryInWords  }}</span>
                                </span>
                            </th>
                            <th class="text-end">{{ round($payslipMeta['net_salary'], 2) }}</th>
                        </tr>
                        </tbody>
                    </table>
                    <table width="100%" class="mt-5">
                        <tbody>
                        <tr>
                            <td class="border-0" width="50%">
                                <div class="border-top mx-5 text-center">Prepared by:
                                    <b>{{ $payslip->payroll->user->name }}</b>
                                </div></td>

                            <td width="50%">
                                <div class="border-top mx-5 text-center">Authorized by
                                    @if( isset($payslip->payroll->approver) && $payslip->payroll->approver->name)
                                        : <b>{{ $payslip->payroll->approver->name ?? '' }}</b>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>

    </div>
    <div class="card-footer text-end d-print-none">
        <a class="btn btn-outline-secondary mt-2 mb-3" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i class="fa fa-arrow-left"></i> Back</a>
        <a class="btn btn-outline-success mt-2 mb-3" href="javascript:window.print();"><i class="fa-solid fa-print"></i> Print</a>
    </div>
</div>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {

            });
        });
    </script>
@endsection
