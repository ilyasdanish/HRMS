
<div class="row mt-3">
    <div class="col-12">
        <div class="accordion accordion-flush" id="accordionFlushExample"
             data-select2-id="select2-data-accordionFlushExample">
            <div class="accordion-item bg-transparent" data-select2-id="select2-data-20-ghag">
                <div id="flush-collapseOne" class="accordion-collapse bg-transparent mb-4 collapse"
                     aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample" style=""
                     data-select2-id="select2-data-flush-collapseOne">

                    <div class="row dt-filters">
                        <div class="col-md-2 mb-4 sr-only">
                            <select id="employee_name" class="sr-only">
                                <option value="">Select employee</option>
                                @foreach( $rows as $row )
                                    <option value="{{ $row->full_name  }}">{{ $row->employment_id }}
                                        - {{ $row->full_name  }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="column-dropdown">
    <button class="btn btn-primary-soft" type="button" id="columnVisibilityDropdown" data-bs-toggle="dropdown"
            aria-expanded="false">
        <span class="fa fa-list-check"></span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="columnVisibilityDropdown">
    </ul>
    <button type="button" class="btn btn-primary-soft collapsed" data-bs-toggle="collapse"
            data-bs-target="#flush-collapseOne" aria-expanded="false"
            aria-controls="flush-collapseOne"><i class="fas fa-filter"></i>
    </button>
    @can( $permissionCreate )
        <a class="btn btn-primary ms-2 create-new-employee" href="{{ $routeCreate }}">
            <i class="fa-sharp fa-solid fa-user"></i> Add new employee
        </a>
    @endcan
</div>

<table id="dataTable" class="table nowrap table-hover  align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th width="100px">EMP ID#</th>
        <th>Employee Name</th>
        <th>Email</th>
        <th class="text-start">Phone</th>
        <th class="text-start">Date of Birth</th>
        <th>Gender</th>
        @if($isAdmin)
            <th>Office Region</th>
        @endif
        <th>Designation</th>
        <th>Joining Date</th>
        <th>Basic salary</th>
        <th>Gross salary</th>
        <th>Duty type</th>
        {{--                <th>Religion</th>--}}
        {{--                <th>Marital status</th>--}}
        <th>Shift</th>
        <th width="100px">Status</th>
        <th width="100px">Action</th>
    </tr>
    </thead>
    <tbody>
    @foreach($rows as $row)
        @php

            //employee.profile.view
            $approvedByUrl = '#';
            if($canEdit){
                $employeeUrl = route("{$routeName}.profile.view", [$row->id]);
            }
        @endphp
        <tr>
            <td data-search="{{ $row->employment_id }}">{{ $row->employment_id }}</td>
            <td>

                <div class="d-flex align-items-center">
                    @if( isset($row->meta_fields['profile_image']) )
                        <a href="{{ $employeeUrl }}" class="avatar avatar-md">
                            <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($row->meta_fields['profile_image'])]) }}"
                                 class="img-fluid rounded-circle" alt="{{ $row->full_name }}">
                        </a>
                    @else
                        <div
                            class="d-flex align-items-center justify-content-center avatar avatar-l rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                            <i class="fa fa-image text-gray-3 fs-16"></i>
                        </div>
                    @endif
                    <div class="ms-2">
                        <p class="text-dark mb-0"><a href="{{ $employeeUrl }}"
                                                     class="link-dark link-dark link-opacity-50-hover">{{ $row->full_name }}</a>
                        </p>
                        <span class="fs-12 text-secondary">{{ $row->department->name ?? 'N/A' }}</span>
                    </div>
                </div>
            </td>
            <td data-search="{{ $row->meta_fields['company_email'] }}">{{ $row->meta_fields['company_email']}}</td>
            <td data-search="{{ $row->meta_fields['phone'] }}">{{ $row->meta_fields['phone'] }}</td>
            <td>{{ date('jS M, Y', strtotime($row->meta_fields['date_of_birth'])) }}</td>
            <td class="text-capitalize"
                data-search="{{ ucfirst($row->meta_fields['gender']) }}">{{ ucfirst($row->meta_fields['gender']) }}</td>
            @if($isAdmin)
                <td data-search="{{ $row->region->name ?? 'N/A' }}">{{ $row->region->name ?? 'N/A' }}</td>
            @endif
            <td data-search="{{ $row->position->name ?? 'N/A' }}">{{ $row->position->name ?? 'N/A' }}</td>
            <td>{{ date('jS M, Y', strtotime($row->meta_fields['joining_date'])) }}</td>
            <td data-search="{{ $row->meta_fields['basic_salary'] }}">{{ $row->meta_fields['basic_salary'] }}</td>
            <td data-search="{{ $row->meta_fields['gross_salary'] }}">{{ $row->meta_fields['gross_salary'] }}</td>
            <td data-search="{{ $row->duty_type }}">{{ $row->duty_type }}</td>
            {{--                    <td>{{ $row->meta_fields['religion'] }}</td>--}}
            {{--                    <td>{{ $row->meta_fields['marital_status'] }}</td>--}}
{{--            <td data-search="{{ $row->shift->name }}">{{ $row->shift->name ?? 'N/A' }}</td>--}}
            <td></td>
            <td data-search="{{ match($row->status) {1 => 'Active',2 => 'Onboarding',default => 'Offboarding',} }}" >
                <select data-employee-id="{{ $row->id }}" class="form-select change_status" style="min-width: 140px;">
                    @foreach(['Offboarding', 'Active', 'Onboarding'] as $key => $value)
                        <option value="{{$key}}" {{ $row && $row->status == $key ? 'selected' : '' }}>{{ $value }}</option>
                    @endforeach
                </select>
            </td>
            <td data-search="">
                @can( $permissionEdit )
                    <a href="{{ $employeeUrl }}"
                       class="btn btn-success-soft btn-sm me-1"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       title="View {{ $row->full_name }}">
                        <i class="fa fa-eye"></i>
                    </a>
                @endcan
                @can( $permissionEdit )
                    <a href="{{ route("{$routeName}.edit", $row->id) }}"
                       class="btn btn-primary-soft btn-sm me-1"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       title="Edit {{ $row->full_name }}">
                        <i class="fa fa-edit"></i>
                    </a>
                @endcan
                @can( $permissionDelete )
                    <button data-route="{{ route("{$routeName}.destroy", $row->id) }}"
                            class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                            data-csrf="{{ csrf_token()}}"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="Delete {{ $row->full_name }}">
                        <i class="fa fa-trash"></i>
                    </button>
                @endcan
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
