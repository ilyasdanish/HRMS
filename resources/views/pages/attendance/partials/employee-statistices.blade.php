<div class="row mb-2">
    <div class="col-xl-3 col-lg-4 d-flex">
        <div class="card flex-fill">
            <div class="card-body">
                <div class="mb-3 text-center">
                    <h6 class="fw-medium text-muted mb-2">Good Morning, {{ $currentEmployee->first_name }}</h6>
                    <h5>{{ date('h:i A, D, d M Y') }}</h5>
                </div>
                <div class="attendance-circle-progress mx-auto mb-3" data-value="{{ $stats['today']['progress_percent'] ?? 0 }}">
                        <span class="progress-left">
                            <span class="progress-bar border-success" role="progressbar" style="transform: rotate({{ $stats['today']['progress_rotation']['left'] ?? 0 }}deg);"></span>
                        </span>
                    <span class="progress-right">
                            <span class="progress-bar border-success" role="progressbar" style="transform: rotate({{ $stats['today']['progress_rotation']['right'] ?? 0 }}deg);"></span>
                        </span>
                    @if( $currentEmployee->profile_image )
                        <span
                            class="avatar avatar-xxl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                                <img src="{{ $currentEmployee->profile_image }}" class="img-fluid"
                                     alt="{{ $currentEmployee->full_name ?? '' }}"/>
                            </span>
                    @else
                        <span
                            class="avatar avatar-xxl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                                <img class="admin-img" src="{{ Vite::image('avatar.jpg') }}"
                                     alt="Profile picture">
                            </span>
                    @endif
                </div>
                <div class="text-center">
                    <div class="badge badge-md p-2 bg-warning mb-3">{!! $stats['today']['worked_hours'] ? 'Production : ' . $stats['today']['worked_hours'] . ' hrs' : 'Absent' !!}</div>
                    @if( $stats['today']['isClockOut'] )
                        <h6 class="fw-medium d-flex align-items-center justify-content-center mb-3">
                            <i class="ti ti-fingerprint text-primary me-1"></i>
                            Punch Out at  {{ date('h:i A', strtotime($stats['today']['clockOut'])) }}
                        </h6>
                        <a href="#" class="btn btn-dark w-100">Punch In</a>
                    @elseif( $stats['today']['isClockIn'] )
                        <h6 class="fw-medium d-flex align-items-center justify-content-center mb-3">
                            <i class="ti ti-fingerprint text-primary me-1"></i>
                            Punch In at  {{ date('h:i A', strtotime($stats['today']['clockIn'])) }}
                        </h6>
                        <a href="#" class="btn btn-dark w-100">Punch Out</a>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-9 col-lg-8 d-flex">
        <div class="row flex-fill row-gap-2">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="border-bottom mb-2 pb-2">
                            <span class="avatar avatar-sm bg-primary mb-2"><i class="ti ti-clock-stop"></i></span>
                            <h2 class="mb-2">{{ $stats['today']['worked_hours'] }} / <span class="fs-20 text-gray-5"> {{ $stats['today']['target_hours'] }}</span></h2>
                            <p class="fw-medium text-truncate">Total Hours Today</p>
                        </div>
                        <div>
                            <p class="d-flex align-items-center fs-13">
												<span class="avatar avatar-xs rounded-circle {{ $stats['today']['trendChange']['worked_hours']['color'] }} flex-shrink-0 me-2">
													<i class="ti {{ $stats['today']['trendChange']['worked_hours']['icon'] }} fs-12"></i>
												</span>
                                <span>{{ $stats['today']['trendChange']['worked_hours']['percent'] }} Previous Day</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="border-bottom mb-2 pb-2">
                            <span class="avatar avatar-sm bg-dark mb-2"><i class="ti ti-clock-up"></i></span>
                            <h2 class="mb-2">{{ $stats['week']['worked_hours'] }} / <span class="fs-20 text-gray-5"> {{ $stats['week']['target_hours'] }}</span></h2>
                            <p class="fw-medium text-truncate">Total Hours Week</p>
                        </div>
                        <div>
                            <p class="d-flex align-items-center fs-13">
												<span class="avatar avatar-xs rounded-circle {{ $stats['week']['trendChange']['worked_hours']['color'] }} flex-shrink-0 me-2">
													<i class="ti {{ $stats['week']['trendChange']['worked_hours']['icon'] }} fs-12"></i>
												</span>
                                <span>{{ $stats['week']['trendChange']['worked_hours']['percent'] }} Last Week</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="border-bottom mb-2 pb-2">
                            <span class="avatar avatar-sm bg-info mb-2"><i class="ti ti-calendar-up"></i></span>
                            <h2 class="mb-2">{{ $stats['month']['worked_hours'] }} / <span class="fs-20 text-gray-5"> {{ $stats['month']['target_hours'] }} </span></h2>
                            <p class="fw-medium text-truncate">Total Hours Month</p>
                        </div>
                        <div>
                            <p class="d-flex align-items-center fs-13 text-truncate">
												<span class="avatar avatar-xs rounded-circle {{ $stats['month']['trendChange']['worked_hours']['color'] }} flex-shrink-0 me-2">
													<i class="ti {{ $stats['month']['trendChange']['worked_hours']['icon'] }} fs-12"></i>
												</span>
                                <span>{{ $stats['month']['trendChange']['worked_hours']['percent'] }} Last Month</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="border-bottom mb-2 pb-2">
                            <span class="avatar avatar-sm bg-pink mb-2"><i class="ti ti-calendar-star"></i></span>
                            <h2 class="mb-2">{{ $stats['month']['trendChange']['overtime']['current'] ?? '' }} / <span class="fs-20 text-gray-5"> {{ $stats['month']['trendChange']['this_month_working_days'] ?? '' }}</span></h2>
                            <p class="fw-medium text-truncate">Overtime this Month</p>
                        </div>
                        <div>
                            <p class="d-flex align-items-center fs-13 text-truncate">
												<span class="avatar avatar-xs rounded-circle {{ $stats['month']['trendChange']['overtime']['color'] ?? '' }} flex-shrink-0 me-2">
													<i class="ti {{ $stats['month']['trendChange']['overtime']['icon'] ?? '' }} fs-12"></i>
												</span>
                                <span>{{ $stats['month']['trendChange']['overtime']['percent'] ?? '' }} Last Month</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-3">
                                <div class="mb-3">
                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-dark-transparent me-1"></i>Total Working hours</p>
                                    <h3>12h 36m</h3>
                                </div>
                            </div>
                            <div class="col-xl-3">
                                <div class="mb-3">
                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-success me-1"></i>Productive Hours</p>
                                    <h3>08h 36m</h3>
                                </div>
                            </div>
                            <div class="col-xl-3">
                                <div class="mb-3">
                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-warning me-1"></i>Break hours</p>
                                    <h3>22m 15s</h3>
                                </div>
                            </div>
                            <div class="col-xl-3">
                                <div class="mb-3">
                                    <p class="d-flex align-items-center mb-1"><i class="ti ti-point-filled text-info me-1"></i>Overtime</p>
                                    <h3>02h 15m</h3>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="progress bg-transparent-dark mb-3" style="height: 24px;">
                                    <div class="progress-bar bg-white rounded" role="progressbar" style="width: 18%;"></div>
                                    <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 18%;"></div>
                                    <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                    <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 28%;"></div>
                                    <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 17%;"></div>
                                    <div class="progress-bar bg-success rounded me-2" role="progressbar" style="width: 22%;"></div>
                                    <div class="progress-bar bg-warning rounded me-2" role="progressbar" style="width: 5%;"></div>
                                    <div class="progress-bar bg-info rounded me-2" role="progressbar" style="width: 3%;"></div>
                                    <div class="progress-bar bg-info rounded" role="progressbar" style="width: 2%;"></div>
                                    <div class="progress-bar bg-white rounded" role="progressbar" style="width: 18%;"></div>
                                </div>

                            </div>
                            <div class="co-md-12">
                                <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                                    <span class="fs-10">06:00</span>
                                    <span class="fs-10">07:00</span>
                                    <span class="fs-10">08:00</span>
                                    <span class="fs-10">09:00</span>
                                    <span class="fs-10">10:00</span>
                                    <span class="fs-10">11:00</span>
                                    <span class="fs-10">12:00</span>
                                    <span class="fs-10">01:00</span>
                                    <span class="fs-10">02:00</span>
                                    <span class="fs-10">03:00</span>
                                    <span class="fs-10">04:00</span>
                                    <span class="fs-10">05:00</span>
                                    <span class="fs-10">06:00</span>
                                    <span class="fs-10">07:00</span>
                                    <span class="fs-10">08:00</span>
                                    <span class="fs-10">09:00</span>
                                    <span class="fs-10">10:00</span>
                                    <span class="fs-10">11:00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
