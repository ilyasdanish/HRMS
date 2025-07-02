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
                    <a class="btn btn-outline-secondary btn-sm mb-2"
                       href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
                            class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" action="{{ $routeStore }}" class="needs-validation attendance-generate-form" enctype="multipart/form-data">
        <div class="card-body">
            @csrf
            <div class="row flex-column flex-sm-row">
                <div class="col col-sm-6 mb-3">
                    <div class="form-group">
                        <label for="date">Attendance Date:</label>
                        <div class="input-icon-end position-relative">
                            <input name="date" type="text" value="{{ old('date', '') }}" class="form-control date-range bookingrange" placeholder="dd/mm/yyyy - dd/mm/yyyy">
                            <span class="input-icon-addon">
                                <i class="fa fa-chevron-down"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-6 mb-3">
                    <div class="form-group">
                        <label for="employee_id">Employee:</label>
                        <select name="employee_id[]" class="form-select select2 basic-select2" id="employee_id" multiple>
                            <option value="">All</option>
                            @foreach( $employees as $employee )
                                <option
                                    value="{{ $employee->id }}"
                                    {{ in_array($employee->id, old('employee_id', $employeeIds ?? [])) ? 'selected' : '' }}>
                                    EMP #{{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col col-sm-6 col-lg-4 mb-3">
                    <div class="form-group">
                        <label for="department_id">Department:</label>
                        <div class="selectBoxDropdown">
                            @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'department_id', 'multiple' => true])
                        </div>
                    </div>
                </div>
                <div class="col col-sm-6 col-lg-4 mb-3">
                    <div class="form-group">
                        <label for="position_id">Position:</label>
                        <div class="selectBoxDropdown">
                            @include('partials.selectbox', ['values' => $positions, 'select_name' => 'position_id', 'multiple' => true])
                        </div>
                    </div>
                </div>
{{--                <div class="col col-sm-6 mb-3">--}}
{{--                    <div class="form-group">--}}
{{--                        <label for="role_id">Role:</label>--}}
{{--                        <div class="selectBoxDropdown"--}}
{{--                             data-bs-ajax-method="GET">--}}
{{--                            @include('partials.selectbox', ['values' => $roles, 'select_name' => 'role_id', 'multiple' => true])--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
                <div class="col col-sm-6 col-lg-4 mb-3">
                    <div class="form-group">
                        <label for="shift_id">Shift:</label>
                        <div class="selectBoxDropdown"
                             data-bs-ajax-method="GET">
                            @include('partials.selectbox', ['values' => $shifts, 'select_name' => 'shift_id', 'multiple' => true])
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-outline-success mt-2 mb-3"><i class="fa-solid fa-floppy-disk"></i> Generate </button>
        </div>
    </form>
</div>
<div id="attendance-result-view">

</div>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                var generateForm = document.querySelector('form.attendance-generate-form');
                var attendanceResultView = document.querySelector('#attendance-result-view');

                generateForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var submitButton = generateForm.querySelector('button[type="submit"], input[type="submit"]');
                    submitButton.disabled = true;
                    $('html').addClass('loader');
                    var url = generateForm.getAttribute('action');
                    // Create a FormData object
                    var formData = new FormData(generateForm);
                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(formData, method, url)
                        .done((response) => {
                            $('html').removeClass('loader');
                            if (response.success) {
                                $(attendanceResultView).html(response.html);
                                submitButton.disabled = false;
                            } else {
                                showToast(response.message, 'error');
                                $(attendanceResultView).html('');
                                submitButton.disabled = false;
                            }

                            toolTipReInitialize();
                            toggleCheckboxInitialize();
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

                // If column checkbox check
                $(document).on('change', '.statusMark', function (){
                    const thisElement = $(this);
                    const isChecked = thisElement.is(':checked');
                    var url = '{{ $markStatus }}';
                    var data = {
                        'employee_id': thisElement.attr('data-bs-employee'),
                        'date': thisElement.attr('data-bs-date'),
                        'status': isChecked ? 1 : 0
                    };


                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(data, method, url)
                        .done((response) => {
                            $('html').removeClass('loader');
                            if (response.success) {
                                thisElement.attr('title', isChecked ? 'Mark Absent?' : 'Mark Present?');
                                thisElement.removeAttr('data-bs-original-title');
                                thisElement.removeAttr('aria-label');
                                $('[role="tooltip"]').remove();
                                showToast(response.message, 'success');
                            } else {
                                showToast(response.message, 'error');
                                thisElement.prop('checked', !isChecked);
                            }
                            toolTipReInitialize();
                            toggleCheckboxInitialize();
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

                            thisElement.prop('checked', !isChecked);
                        });
                });
            });
        });
    </script>
@endsection
