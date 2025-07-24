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
                    @can( $permissionCreate )
                        <a class="btn btn-success btn-sm" href="{{ $routeCreate }}">
                            <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
            <thead class="table-light">
            <tr>
                <th width="100px">No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Office</th>
                <th>Role</th>
                <th>Status</th>
                <th >Action</th>
            </tr>
            </thead>

            <tbody>
            @foreach( $rows as $row )
                @php
                    $employeeImage = $row->employee->meta_fields['profile_image'] ?? null;
                    $employeeName = $row->employee->full_name ?? "N/A";
                    $employeeDeptName = $row->employee->department->name ?? 'N/A';

                    $employeeUrl = '#';
                    if($canEdit && isset($row->employee)){
                        $employeeUrl = route("employee.edit", $row->employee_id);

                    }
                @endphp
                <tr>
                    <td>{{ $row->employee?->employment_id ?? $row->id }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            @if( isset($row->employee))
                                @if( isset($employeeImage) )
                                    <a href="{{ $employeeUrl }}" class="avatar avatar-md ">
                                        <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($employeeImage)]) }}" class="img-fluid rounded-circle" alt="{{ $employeeName }}">
                                    </a>
                                @else
                                    <div class="d-flex align-items-center justify-content-center avatar avatar-l rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                        <i class="fa fa-image text-gray-3 fs-16"></i>
                                    </div>
                                @endif
                                <div class="ms-2">
                                    <p class="text-dark mb-0"><a href="{{ $employeeUrl }}" class="link-dark link-dark link-opacity-50-hover">{{ $employeeName }}</a></p>
                                    <span class="fs-12 text-secondary">{{ $employeeDeptName }}</span>
                                </div>
                            @else
                                {{ $row->name }}
                            @endif

                        </div>
                    </td>
                    <td>{{ $row->email }}</td>
                    <td>{{ $row->employee?->region->name ?? 'N/A' }}</td>
                    <td>
                        {!!  $row->roles->pluck('name')->map(function ($role) {
                        return "<span class='badge bg-success rounded-pill me-1'>$role</span>";
                    })->join(' ') !!}
                    </td>
                    <td class="status">
                        @php
                            $isChecked = $row->status == 1 ? 'checked="checked"' : '';
                        @endphp
                        <span class="sr-only">{{ $row->status == 1 ? 'Active' : 'Disable' }}</span>
                        <div class="toggle-box">
                            <input type="checkbox"
                                   name="status"
                                   data-size="small"
                                   data-toggle="toggle"
                                   data-onvalue="1"
                                   data-offvalue="0"
                                   data-user-id="{{ $row->uuid }}"
                                   data-onlabel="Enable"
                                   data-offlabel="Disable"
                                   data-onstyle="success"
                                   data-offstyle="danger"
                                   {{ $isChecked }}>
                        </div>
                    </td>
                    <td>
                        @can( $permissionEdit )
                            <a href="{{ route( "{$routeName}.edit", [$row->uuid] ) }}"
                               class="btn btn-primary-soft btn-sm me-1"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top"
                               title="Edit {{ $row->name }}">
                                <i class="fa fa-edit"></i>
                            </a>
                        @endcan
                        @can( $permissionDelete )
                            @if( $row->id !== auth()->user()->id)
                                <button data-route="{{ route("{$routeName}.destroy", [$row->uuid]) }}"
                                        class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                                        data-csrf="{{ csrf_token() }}"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Delete {{  $row->name }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            @endif
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

<?php $__env->startSection('custom-scripts-tail'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            // Initialize DataTable
            const dataTable = $('#dataTable').DataTable({
                processing: true,
                serverSide: false,
                language: {
                    searchBuilder: {
                        title: false,
                        add: 'Filter +',
                    },
                    entries: {
                        _: 'users',
                        1: 'user'
                    }
                },
                layout: {

                    topStart: {
                        search: {
                            placeholder: 'Type search here...'
                        },
                        buttons: [
                            'excelHtml5', 'csvHtml5', 'pdfHtml5'
                        ],

                    },
                    topEnd: {
                        searchBuilder: {},


                    },
                },
            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();

                // dataTable.columns().every(function() {
                //
                //     var column = this;
                //     var allEmpty = column
                //         .data()
                //         .toArray()
                //         .every(function(value) {
                //             return value === null || value === "" || value === undefined;
                //         });
                //
                //     if (allEmpty) {
                //         column.visible(false);
                //     }else {
                //         column.visible(true);
                //     }
                // });
            });



            $(document).on('change','input[type=checkbox][data-toggle="toggle"]', function () {

                var url = "{!! route('users.change.status') !!}";
                var data = {
                    'user_id': $(this).data('user-id'),
                    'status':    $(this).prop('checked') ? 1 : 0
                };

                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url).done(function (response) {
                    if (response.success) {
                        showToast(response.message, 'success');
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
        });
    });
</script>
@endsection
