@section('title', "Payslip")
@extends('layouts.app')
@section('main-content')
<div class="d-flex justify-content-between text-end d-print-none">
    <a class="btn btn-primary-soft mt-2 mb-3" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i class="fa fa-arrow-left me-2"></i> Back</a>
    <a class="btn btn-primary mt-2 mb-3" href="javascript:window.print();"><i class="fa-solid fa-print me-2"></i> Print</a>
</div>
<div class="card mb-4 mx-auto border-print-none" style="max-width: 900px;">

    <div class="card-body">
        <div id="viewData">
            <div class="p-5 padding-print-none">
                <table width="99%">
                    <tbody>
                    <tr>
                        <td class="text-left border-bottom pb-3" colspan="2">
                            <img style="max-width: 200px;" src="{{ Vite::image('logo.png') }}">

                        </td>
                    </tr>
                    <tr>
                        <td width="50%" class="py-3 pe-2">ENTTEC Pty Ltd.<br>Tel: {{ $payslip->payroll->region->phone }}<br>Email: {{ $payslip->payroll->region->email }}</td>
                        <td width="50%" class="py-3 pe-2">{{ date('d F Y', strtotime($endOfMonth)) }}<br>Address: {{ $payslip->payroll->region->address }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-center"><h5 class="mt-3 fs-14"> <span >Payslip for the Month of {{ date('F, Y', strtotime($payslip->payroll->name)) }}</span> </h5></td>
                    </tr>
                    </tbody>
                </table>
                <br>
                <h5 class="fs-14">Employee Details</h5>
                    <table width="99%" class="payrollDatatableReport table table-bordered">
                        <tbody>
                        <tr class="text-start">
                            <th width="150px" class="table-light">Employee name</th>
                            <td>{{ $payslip->employee?->full_name ??  $payslipMeta['employee_name'] ?? 'N/A'}}</td>
                        </tr>
                        <tr class="text-start">
                            <th class="table-light">Position</th>
                            <td>
                                {{ $payslip->employee?->position?->name ?? 'N/A' }}
                            </td>
                        </tr>
                        <tr class="text-start">
                            <th class="table-light">Department</th>
                            <td>
                                {{ $payslip->employee?->department?->name ?? 'N/A' }}
                            </td>
                        </tr>
                        <tr class="text-start">
                            <th class="table-light">Recruitment date</th>
                            <td>{{ !empty($employeeFields['joining_date']) ? date('jS F, Y', strtotime($employeeFields['joining_date'])) : date('jS F, Y') }}</td>
                        </tr>
{{--                        <tr class="text-start">--}}
{{--                            <th class="table-light">Payslip for</th>--}}
{{--                            <td>{{ date('F, Y', strtotime($payslip->payroll->name)) }}</td>--}}
{{--                        </tr>--}}
                        <tr class="text-start">
                            <th class="table-light">Status</th>
                            <td class="{{ $payslip->payroll->status ? 'text-success' : 'text-warning'}}">{{ $payslip->payroll->status ? 'Approved/Sent' : 'Pending'}}</td>
                        </tr>
                        </tbody>
                    </table>

                    <table width="95%" class="payrollDatatableReport table table-bordered">
                        <thead class="table-light">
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
                        @foreach( $advanceSalaries as $deduction)
                            @if(!empty($deduction->amount))
                                <tr class="text-start">
                                    <td>{{ $deduction->reason ?? 'Advance Salary' }}</td>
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

                    @if( $expenses->isNotEmpty() )
                    <h5 class="fs-14">Expenses Details</h5>
                    <table width="95%" class="payrollDatatableReport table table-bordered">
                        <thead class="table-light">
                            <tr class="alert-warning text-start">
                                <th>Expense Name</th>
                                <th class="text-end">Amount ({{ $employeeFields['paid_currency'] ?? '' }})</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach( $expenses as $expense)
                                @if(!empty($expense->amount))
                                    <tr class="text-start">
                                        <td>{{ $expense->details ?? 'Other Expense' }}</td>
                                        <td class="text-end text-success">{{ $expense->amount }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                    @endif

                    <table width="100%" class="mt-5">
                        <tbody>
                        <tr>
                            <td class="border-0" width="50%">
                                @if( isset($payslip->payroll->approver) && $payslip->payroll->approver->name)
                                    <div ><b>Issued by:</b><br>
                                        {{ $payslip->payroll?->approver?->employee?->full_name ?? $payslip->payroll->approver->name}}<br>
                                        {{ $payslip->payroll?->approver?->employee?->position->name ?? '' }}<br>
                                        ENTTEC Pty Ltd.
                                    </div>
                                @else
                                    <div ><b>Prepared by:</b><br>
                                        {{ $payslip->payroll?->user?->employee?->full_name ?? $payslip->payroll?->user->name }}<br>
                                        {{ $payslip->payroll?->user?->employee?->position?->name }}<br>
                                        ENTTEC Pty Ltd.
                                    </div>
                                @endif
                            </td>
{{--                            <td class="border-0" width="50%">--}}
{{--                                <div class="border-top mx-5 text-center">Prepared by:--}}
{{--                                    <b>{{ $payslip->payroll->user->name }}</b>--}}
{{--                                </div></td>--}}

{{--                            <td width="50%">--}}
{{--                                <div class="border-top mx-5 text-center">Authorized by--}}
{{--                                    @if( isset($payslip->payroll->approver) && $payslip->payroll->approver->name)--}}
{{--                                        : <b>{{ $payslip->payroll->approver->name ?? '' }}</b>--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                            </td>--}}
                        </tr>
                        </tbody>
                    </table>

                <p class="text-center mt-5 fs-14 margin-top-print-none"><b>Note:</b> This is a computer generated document and does not require a signature.</p>
            </div>

        </div>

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
