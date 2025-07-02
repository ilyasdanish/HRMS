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
            <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th width="50px">No</th>
                    <th>Title</th>
                    <th>Employee</th>
                    <th>Submit On</th>
                    <th>Submited by</th>
                    <th>Approved by</th>
                    <th>Status</th>
                    <th width="70px" class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach( $rows as $key => $row )
                        @php
                            $status = '<span class="badge bg-warning">Pending</span>';
                            if($row->status == 'approved') {
                                $status = '<span class="badge bg-success">'.ucfirst($row->status).'</span>';
                            }else if($row->status == 'rejected' || $row->status == 'canceled') {
                                $status = '<span class="badge bg-danger">'.ucfirst($row->status).'</span>';
                            }

                            $employeeImage = $row->employee->meta_fields['profile_image'] ?? null;
                            $employeeName = $row->employee->full_name ?? "N/A";
                            $employeeDeptName = $row->employee->department->name ?? 'N/A';

                            $submitByImage = $row->user->employee->meta_fields['profile_image'] ?? null;
                            $submitByName = $row->user->employee->full_name ?? "N/A";
                            $submitByDeptName = $row->user->employee->department->name ?? 'N/A';

                            $approvedByImage = $row->approver->employee->meta_fields['profile_image'] ?? null;
                            $approvedByName = $row->approver->employee->full_name ?? "N/A";
                            $approvedByDeptName = $row->approver->employee->department->name ?? 'N/A';

                            $employeeUrl = '#';
                            $submitByUrl = '#';
                            $approvedByUrl = '#';
                            if($canEdit){
                                $employeeUrl = route("{$routeName}.edit", [$row->employee_id]);
                                if(isset($row->user->employee))
                                    $submitByUrl = route("{$routeName}.edit", [$row->user->employee->id]);
                                if(isset($row->approver->employee))
                                    $approvedByUrl = route("{$routeName}.edit", [$row->approver->employee->id]);
                            }
                        @endphp
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $row->title ?? 'N/A' }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if( isset($employeeImage) )
                                        <a href="{{ $employeeUrl }}" class="avatar avatar-md ">
                                            <img src="{{ $employeeImage }}" class="img-fluid rounded-circle" alt="{{ $employeeName }}">
                                        </a>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center avatar avatar-l rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                            <i class="fa fa-image text-gray-3 fs-16"></i>
                                        </div>
                                    @endif
                                    <div class="ms-2">
                                        <p class="text-dark mb-0"><a href="{{ $employeeUrl }}" class="link-dark link-opacity-50-hover">{{ $employeeName }}</a></p>
                                        <span class="fs-12 text-secondary">{{ $employeeDeptName }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ date('jS M, Y', strtotime($row->created_at)) }}</td>
                            <td>
                                @if( $submitByName !== 'N/A' && $submitByName !== $employeeName)
                                    <div class="d-flex align-items-center">
                                            @if( isset($submitByImage) )
                                                <a href="{{ $submitByUrl }}" class="avatar avatar-md">
                                                    <img src="{{ $submitByImage }}" class="img-fluid rounded-circle" alt="{{ $submitByName }}">
                                                </a>
                                            @else
                                                <div class="d-flex align-items-center justify-content-center avatar avatar-l rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                                </div>
                                            @endif
                                            <div class="ms-2">
                                                <p class="text-dark mb-0"><a href="{{ $submitByUrl }}" class="link-dark link-opacity-50-hover">{{ $submitByName }}</a></p>
                                                <span class="fs-12 text-secondary">{{ $submitByDeptName }}</span>
                                            </div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if( $approvedByName !== 'N/A')
                                    <div class="d-flex align-items-center">
                                        @if( isset($approvedByImage) )
                                            <a href="{{ $approvedByUrl }}" class="avatar avatar-md">
                                                <img src="{{ $approvedByImage }}" class="img-fluid rounded-circle" alt="{{ $approvedByName }}">
                                            </a>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center avatar avatar-l rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                                <i class="fa fa-image text-gray-3 fs-16"></i>
                                            </div>
                                        @endif
                                        <div class="ms-2">
                                            <p class="text-dark mb-0"><a href="{{ $approvedByUrl }}" class="link-dark link-opacity-50-hover">{{ $approvedByName }}</a></p>
                                            <span class="fs-12 text-secondary">{{ $approvedByDeptName }}</span>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td>{!! $status !!}</td>
                            <td class="text-center">
                                @if( $userHasPermission )
                                    <a href="{{ route("{$routeName}.approval.view", $row->id) }}"
                                       class="btn btn-primary-soft btn-sm me-1"
                                       data-bs-toggle="tooltip"
                                       data-bs-placement="top"
                                       title="View Requested Changes">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                @endif
                            </td>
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
                paging: true,
                info: true,
                ordering: true,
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
                },

            });

            // Reinitialize tooltips after DataTable redraw
            dataTable.on('draw.dt', function () {
                toolTipReInitialize();
            });
            dataTable.columns().every(function() {

                var column = this;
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
</script>
@endsection
