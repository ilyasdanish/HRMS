@extends('layouts.app')

@section('main-content')
<div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fs-17 fw-semi-bold mb-0">{!! $pageTitle !!}</h6>
            </div>
            <div class="text-end">
                <div class="actions">
                    <a class="btn btn-outline-secondary btn-sm mb-2"
                       href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
                            class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
    @if( $canApproved )
        <form method="POST" action="{{ $routeStore }}" class="needs-validation employee-form" enctype="multipart/form-data">
    @endif
        <div class="card-body px-0 pb-0">
            @csrf
            @method('PUT')
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Old Value</th>
                        <th>Request Value</th>
                        <th class="text-end pe-3">Approved? <input type="checkbox" class="form-check-input checkAll  ms-1"></th>
                    </tr>
                </thead>
                <tbody>
                @foreach( json_decode($row->fields) as $field => $value)
                    @php
                        $fieldName = strtoupper(str_replace('_', ' ', $field));
                        $fieldOldValue = $row->employee->meta_fields[$field];
                        $fieldNewValue = $value;
                        if($field === 'bank_id'){
                            $fieldName = 'Bank';
                            $fieldOldValue = $row->employee->bank->name;
                            $fieldNewValue = $banks[$value];
                        }
                    @endphp
                    <tr>
                        <td>{{ $fieldName }}</td>
                        <td>{{ $fieldOldValue ?? 'N/A' }}</td>
                        <td>{{ $fieldNewValue ?? 'N/A' }}</td>
                        <td class="text-end pe-3"><input name="{{ $field }}" type="checkbox" class="form-check-input changeCheckBox" value="{{ $value }}" {{ $fieldOldValue == $fieldNewValue ? "checked" : "" }}></td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>
        @if( $canApproved )
            <div class="card-footer border-0 text-end">
                <button type="submit" class="btn btn-outline-success mt-2 mb-3" disabled><i class="ti ti-thumb-up me-1"></i>Approved</button>
            </div>
        @endif
    @if( $canApproved )
       </form>
    @endif
</div>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                let $changes = [];

                $(document).on('change', '.changeCheckBox', function () {
                    const checkboxValue = $(this).val();

                    if ($(this).is(':checked')) {
                        if (!$changes.includes(checkboxValue)) {
                            $changes.push(checkboxValue);
                        }
                    } else {
                        $changes = $changes.filter(value => value !== checkboxValue);
                    }

                    $('.btn-outline-success').prop('disabled', $changes.length === 0);
                });

                $(document).on('change', '.checkAll', function () {
                    if ($(this).is(':checked')) {
                        $('.changeCheckBox').prop('checked', true).trigger('change');
                    } else {
                        $('.changeCheckBox').prop('checked', false).trigger('change');
                    }
                });

            });
        });
    </script>
@endsection
