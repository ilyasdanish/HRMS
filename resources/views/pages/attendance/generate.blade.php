<div class="table-responsive">
    <table class="table table-hover table-bordered align-middle no-footer">
        <thead>
        <tr style="vertical-align: middle;">
            <th style="min-width: 70px; max-width: 120px;">ID#</th>
            <th style="min-width: 200px;">Employee</th>
            @foreach( $dates as $day )
                @php
                    $isweekend = \Carbon\Carbon::parse($day)->isWeekend();
                @endphp

                <th style="min-width: 100px; text-align: center" class="{{ $isweekend ? 'weekend' : ''}}">
                    <div class="form-check">
                        @if (!$isweekend)
                            <input class="form-check-input column-checked-all sr-only" data-date="{{ $day }}" type="checkbox"id="flexCheckDefault{{ $day }}">
                        @endif
                        <label class="form-check-label p-0" for="flexCheckDefault{{ $day }}">
                            {{ $day }}
                        </label>
                    </div>
                </th>
            @endforeach
        </tr>
        </thead>

        <tbody>
        @foreach( $employees as $employee)
            <tr>
                <td>{{ $employee->employment_id }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        @if( isset($employee->meta_fields['profile_image']) )
                            <a href="{{ $canEdit ? route("employee.profile.view", $employee->id) : '#' }}" class="avatar avatar-md me-2">
                                <img src="{{ $employee->meta_fields['profile_image'] }}" class="img-fluid rounded-circle" alt="{{ $employee->full_name }}">
                            </a>
                        @else
                            <div class="d-flex align-items-center justify-content-center avatar avatar-md rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                <i class="fa fa-image text-gray-3 fs-16"></i>
                            </div>
                        @endif
                        <div class="ms-2">
                            <p class="text-dark mb-0"><a href="{{ $canEdit ? route("employee.profile.view", $employee->id) : '#' }}" class="link-dark link-dark link-opacity-50-hover">{{ $employee->full_name }}</a></p>
                            <span class="fs-12 text-secondary">{{ $employee->position->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </td>
                @foreach( $dates as $day )
                    <td class="attendance-status {{ $statusesClasses[$employee->attendancesArr->get($day) ?? 0 ] }}">
                        @if(in_array($employee->attendancesArr->get($day), [0,1]))
                        {{-- Do not change the class statusMark Because its used in javascript function --}}
                            <input
                                name="status"
                                data-bs-date="{{ $day }}"
                                data-bs-employee="{{ $employee->id }}"
                                type="checkbox"
                                class="form-check-input statusMark"
                                data-bs-toggle="tooltip"
                                data-bs-poistion="top"
                                title="{{ $employee->attendancesArr->get($day) ? 'Mark Absent?' : 'Mark Present?'  }}"
                                id="status-{{$employee->id}}-{{ $day }}"
                                {{ $employee->attendancesArr->get($day) ? 'checked' : '' }}
                            >
                            <label for="status-{{$employee->id}}-{{ $day }}" class="form-check-label sr-only">Present</label>
                        @else
                            <input
                                name="status"
                                disabled
                                data-bs-date="{{ $day }}"
                                data-bs-employee="{{ $employee->id }}"
                                type="checkbox"
                                class="form-check-input sr-only"
                                {{ $employee->attendancesArr->get($day) ? 'checked' : '' }}
                            >
                            <label for="status" class="form-check-label">{{ $statuses[$employee->attendancesArr->get($day)] }}</label>


                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach

        </tbody>
    </table>
</div>
