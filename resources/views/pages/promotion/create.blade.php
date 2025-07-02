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
                    <a class="btn btn-outline-secondary btn-sm mb-2" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" action="{{ $routeSave }}" class="needs-validation" enctype="multipart/form-data">
        <div class="card-body">
            @csrf
            @if( $isUpdate )
                <input name="row_id" value="{{ $row->uuid }}" type="hidden">
            @endif
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Promotion For</label>
                        <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" required>
                            <option value="">All</option>
                            @foreach( $employees as $employee )
                                <option
                                    value="{{ $employee->id }}"
                                    {{ old('employee_id', $row->employee_id ?? '') ==  $employee->id ? 'selected' : ''}}
                                    data-department="{{ $employee->department_id ?? '' }}"
                                    data-position="{{ $employee->position_id ?? '' }}"
                                >
                                    {{ $employee->employment_id }} - {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="from_department_id" class="form-label">From Department</label>
                        <div class="selectBoxDropdown" data-bs-ajax-url=""
                             data-bs-ajax-method="GET">
                            @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'from_department_id', 'selected_value' => $row->from_department_id ?? $row->employee->department_id ?? ''])
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="to_department_id" class="form-label">To Department</label>
                        <div class="selectBoxDropdown" data-bs-ajax-url=""
                             data-bs-ajax-method="GET">
                            @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'to_department_id', 'selected_value' => $row->to_department_id ?? null])
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="from_position_id" class="form-label">Promotion From</label>
                        <div class="selectBoxDropdown" data-bs-ajax-url=""
                             data-bs-ajax-method="GET">
                            @include('partials.selectbox', ['values' => $groupedPositions, 'select_name' => 'from_position_id', 'selected_value' => $row->from_position_id ?? $row->employee->position_id ?? ''])
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="to_position_id" class="form-label">Promotion To</label>
                        <div class="selectBoxDropdown" data-bs-ajax-url=""
                             data-bs-ajax-method="GET">
                            @include('partials.selectbox', ['values' => $groupedPositions, 'select_name' => 'to_position_id', 'selected_value' => $row->to_position_id ?? null])
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="salary_increment" class="form-label">Salary Increment</label>
                        <div class="position-relative">
                            <input name="salary_increment" id="salary_increment" type="number" value="{{ old('salary_increment', $row->salary_increment ?? '')}}" class="form-control" placeholder="0.00">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="promotion_date" class="form-label">Promotion Date</label>
                        <div class="position-relative">
                            <input name="promotion_date" id="promotion_date" type="date" value="{{ old('promotion_date', $row->promotion_date ?? '')}}" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="promotion_date" class="form-label">Upload</label>
                        <div class="position-relative">
                            <input name="attachments[]" id="attachments" type="file" class="form-control" multiple>
                        </div>
                        <div class="files">
                            @if( isset($row->attachments) )
                                @foreach( $row->attachments as $attachment )
                                    @php
                                        $filetypeParts = explode('/', $attachment->filetype);
                                        $extension = strtolower(end($filetypeParts)); // Get 'gif' from 'image/gif' etc.
                                        $fileData = $fileTypes[$extension] ?? $fileTypes['default'];
                                    @endphp
                                    <div class="file-item">
                                        <div class="alert {{ $fileData['color'] }} alert-dismissible fade show mt-3" role="alert">
                                            <i class="fa fa-xl {{ $fileData['icon'] }}"></i> <!-- Dynamic FontAwesome icon -->
                                            <a href="{{ Storage::url( $attachment->path ) }}" target="_blank">{{ $attachment->filename }}</a>
                                            <a class="btn-close remove-file" data-bs-id="{{ $attachment->id }}" aria-label="Close"></a>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                        </div>
                    </div>
                </div>
                @if( $canApprove )
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <div class="position-relative toggle-status">
                                <input type="checkbox"
                                       {{ (isset($row->status) && $row->status) || !isset($row) ? "checked" : "" }}
                                       name="status"
                                       id="status"
                                       data-height="35"
                                       data-width="90"
                                       data-toggle="toggle"
                                       data-onvalue="1"
                                       data-offvalue="0"
                                       data-onlabel="Approved"
                                       data-offlabel="Pending"
                                       data-onstyle="success"
                                       data-offstyle="danger"
                                       data-size="sm"
                                />
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-outline-success mt-2 mb-3"><i class="fa-solid fa-floppy-disk"></i> <?php echo e($isUpdate ? "Update" : "Submit"); ?></button>
        </div>
    </form>
</div>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                const modalBodyInputEmployee = document.querySelector('select[name="employee_id"]');
                const modalBodyInputFromDept = document.querySelector('select[name="from_department_id"]');
                const modalBodyInputFromPos = document.querySelector('select[name="from_position_id"]');
                $(modalBodyInputEmployee).on('select2:select', function (e) {
                    const selectedOption = e.params.data.element;
                    const department = selectedOption ? selectedOption.getAttribute('data-department') : null;
                    const position = selectedOption ? selectedOption.getAttribute('data-position') : null;
                    if(department.trim() !== ''){
                        modalBodyInputFromDept.value = department ?? "";
                    }

                    if(position.trim() !== ''){
                        modalBodyInputFromPos.value = position ?? "";
                    }

                    // Trigger change events for select2
                    $(modalBodyInputFromDept).trigger('change');
                    $(modalBodyInputFromPos).trigger('change');
                });

                // Event delegation for removing files
                $(document).on("click", '.remove-file', function (event) {
                    if (event.target.classList.contains("remove-file")) {
                        const fileItem = event.target.closest(".file-item");
                        const fileId = event.target.getAttribute("data-bs-id");

                        // Remove the file from the UI
                        fileItem.remove();
                        const url = '{{ $routeDeleteAttachment }}'.replace('attachment_id', fileId);
                        var method = 'DELETE';
                        var formData = [];
                        ajaxCall(formData, method, url)
                            .done((response) => {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                } else {
                                    showToast(response.message, 'error');
                                }
                            })
                            .fail((xhr, status, error) => {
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
                    }
                });
            });
        });
    </script>
@endsection
