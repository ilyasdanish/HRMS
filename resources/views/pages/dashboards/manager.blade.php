<div class="row">
    <div class="mb-4 col-12 col-sm-6 col-lg-3">
        <div class="card shadow  flex-fill">
            <div class="card-body">
                <div class="d-flex justify-content-start align-items-center">
                    @if( !empty($currentEmployee->meta_fields['profile_image']) )
                        <span
                            class="avatar avatar-xl avatar-rounded border border-2 border-white d-flex mb-3  me-2">
                                    <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($currentEmployee->meta_fields['profile_image'])]) }}" class="img-fluid"
                                         alt="{{ $currentEmployee->full_name ?? '' }}"/>
                                </span>
                    @else
                        <span
                            class="avatar avatar-xl avatar-rounded border border-2 border-white d-flex mb-3  me-2">
                                    <img class="admin-img" src="{{ Vite::image('avatar.jpg') }}"
                                         alt="Profile picture">
                                </span>
                    @endif
                    <div class="text-left">
                        <h6 class="fw-medium mb-1 fs-16">Good Morning, {{ $currentEmployee->first_name ?? auth()->user()->name }}</h6>
                        <h5 class="fs-12 text-muted">It's a lovely {{ date('D • d M, Y') }}</h5>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="mb-4 col-12 col-sm-6 col-lg-9">
        <div class="row row-cols-1 row-cols-sm-3 row-cols-lg-6 g-4 g-lg-4">
            <div class="col">
                <div class="card shadow bg-warning text-warning" style="--bs-bg-opacity: .1;">
                    <a href="{{ route('employee.list') }}" class="card-body d-flex flex-column align-items-center text-center justify-content-center gap-3">
                        <span class="fa fa-heart fs-20"></span>
                        <h5 class="fs-14">People</h5>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card shadow bg-primary text-primary" style="--bs-bg-opacity: .1;">
                    <a href="{{ route('attendance.list') }}" class="card-body d-flex flex-column align-items-center text-center justify-content-center gap-3">
                        <span class="fa fa-clock fs-20"></span>
                        <h5 class="fs-14">Attendance</h5>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card shadow bg-warning text-warning" style="--bs-bg-opacity: .1; --bs-warning-rgb: 255, 174, 27;">
                    <a href="{{ route('leave.list') }}" class="card-body d-flex flex-column align-items-center text-center justify-content-center gap-3">
                        <span class="fa fa-paper-plane fs-20"></span>
                        <h5 class="fs-14">Leave</h5>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card shadow bg-primary text-primary" style="--bs-bg-opacity: .1; --bs-primary-rgb: 64, 44, 169;">
                    <a href="{{ route('engagement.list') }}" class="card-body d-flex flex-column align-items-center text-center justify-content-center gap-3">
                        <span class="fa fa-thumbs-up fs-20"></span>
                        <h5 class="fs-14">Engagement</h5>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card shadow bg-primary text-primary" style="--bs-bg-opacity: .1; --bs-primary-rgb: 197, 68, 207;">
                    <a href="{{ route('payroll.home') }}" class="card-body d-flex flex-column align-items-center text-center justify-content-center gap-3">
                        <span class="fa fa-money-bill fs-20"></span>
                        <h5 class="fs-14">Payroll</h5>
                    </a>
                </div>
            </div>
            <div class="col">
                <div class="card shadow bg-success text-success" style="--bs-bg-opacity: .1; ">
                    <a href="{{ route('settings.home') }}" class="card-body d-flex flex-column align-items-center text-center justify-content-center gap-3">
                        <span class="fa fa-gear fs-20"></span>
                        <h5 class="fs-14">Settings</h5>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
<div class="row">
    <div class="mb-4 col-12 col-lg-8">
        <div class="card shadow flex-fill h-100">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">

                <div class="calendar w-100 h-100" data-url="{{route('calendar.leaves')}}" data-title="{{ $currentEmployee->department?->name }}"></div>
            </div>
        </div>
    </div>
    <div class="mb-4 col-12 col-lg-4">
        @if( $checklist?->sections?->count())
            @foreach( $checklist->sections as $key => $section )
                <form action="{{ route('employee.checklist.save.ajax.data') }}" method="post" class="card auto-submit-form">
                    @csrf
                    <input type="hidden" name="checklist_id" value="{{ $checklist->id }}">
                    <input type="hidden" name="section_id" value="{{ $section->id }}">
                    <div class="card-body">
                        <div class="todo-wrapper" >
                            <h5 class="card-title d-flex justify-content-between align-items-center">
                                <input type="text" name="name" value="{{ $section->name ?? '' }}" data-id="{{ $section->uuid }}" class="form-control-plaintext fs-16 me-2" placeholder="To-do list">
                                <button type="button" class="btn rounded-circle p-0 add-todos"><span class="fa fa-plus-circle text-primary fs-20"></span> </button>
                            </h5>
                            <div class="sortable-todos">
                                @if( $section->todos->count())
                                    @foreach( $section->todos as $index => $todo )
                                        @if( $todo->checked ) @continue @endif
                                        <div class="checklist-item d-flex mb-2 align-items-center rounded border p-2">
                                            <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                                            <input name="todos[{{ $index }}][checked]" class="form-check-input mt-0 me-1" value="1" type="checkbox" {{ $todo->checked ? 'checked' : '' }} >
                                            <p class="me-2">{!! $todo->question !!} </p>
                                            <input type="text" name="todos[{{ $index }}][question]" value="{{ $todo->question }}" class="form-control-plaintext me-2 sr-only" style="width: 1px;" placeholder="To-do list" required>
                                            <input type="hidden" name="todos[{{ $index }}][menu_order]" value="{{ $todo->menu_order }}">
{{--                                            <button type="button" class="btn p-0 remove-checklist">--}}
{{--                                                <i class="fa fa-trash text-danger"></i> --}}{{-- Bootstrap icon or use a span with "×" --}}
{{--                                            </button>--}}
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            @endforeach
        @endif
        <ul class="nav nav-tabs old-style mt-4" id="hbTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link active"
                    id="holiday-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#holiday"
                    type="button"
                    role="tab"
                    aria-controls="holiday"
                    aria-selected="true">
                    Holidays
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link"
                    id="birthday-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#birthday"
                    type="button"
                    role="tab"
                    aria-controls="birthday"
                    aria-selected="true">
                    Birthdays
                </button>
            </li>

        </ul>
        <div class="tab-content" id="hbTabContent">
            <div class="tab-pane fade  show active bg-white border-top-0 border rounded p-3" style="border-top-left-radius: 0 !important;" id="holiday" role="tabpanel" aria-labelledby="holiday-tab">
                <table id="holidayDataTable"  class="table table-borderless border-0 align-middle dataTable no-footer table-sm">
                    <thead class="">
                    <tr>
                        <th>Holidays</th>
                        <th width="130px" class="">
                            <select class="form-select form-select-sm ms-auto" id="holiday_region_filter" style="max-width: 70px">
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" {{$currentRegion == $region->id ? 'selected' : ''}}>{{ $region->short_name }}</option>
                                @endforeach
                            </select>
                        </th>
                    </tr>
                    </thead>
                </table>
            </div>
            <div class="tab-pane fade bg-white border-top-0 border rounded p-3" style="border-top-left-radius: 0 !important;" id="birthday" role="tabpanel" aria-labelledby="birthday-tab">
                <table id="birthdayDataTable"  class="table table-borderless border-0 align-middle dataTable no-footer table-sm">
                    <thead class="">
                    <tr>
                        <th>Birthdays of this month</th>
                    </tr>
                    </thead>
                </table>
            </div>
            </div>


    </div>
</div>
<div class="row">
    <div class="mb-4 col-12 col-lg-4">
        <ul class="nav nav-tabs old-style" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link active"
                    id="Mission-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#Mission"
                    type="button"
                    role="tab"
                    aria-controls="Mission"
                    aria-selected="true">
                    Mission
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    class="nav-link"
                    id="Vision-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#Vision"
                    type="button"
                    role="tab"
                    aria-controls="Vision"
                    aria-selected="true">
                    Vision
                </button>
            </li>

        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade  show active bg-white border-top-0 border rounded p-3" style="border-top-left-radius: 0 !important;" id="Mission" role="tabpanel" aria-labelledby="Mission-tab">
                <p>To provide our customers with innovative, eco-friendly products, and tailored lighting solutions, to help their projects reach full success.</p>
                <h5 class="fs-14 mt-3">ENTTEC Values</h5>
                <div class="row">
                    @foreach($companyValues as $value)
                        <div class="col-6 mb-3">
                            <div class="card shadow text-center h-100">
                                <div class="card-body">
                                    @if( $value->attachments->isNotEmpty() )
                                        <img src="{{ URL::signedRoute('secure.image.preview', ['uuid' => $value->attachments->first()->uuid]) }}" class="img-thumbnail">
                                    @else
                                        <img src="" class="img-thumbnail" alt="No Attachment">
                                    @endif
                                    <h5 class="fs-14 mt-3">{{ $value->name }}</h5>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            <div class="tab-pane fade bg-white border-top-0 border rounded p-3" id="Vision" role="tabpanel" aria-labelledby="Vision-tab">
                <p>We are passionate about what we do, while never forgetting the importance of providing value to our customers. And as we move boldly into the future, we’re always on the lookout for the very best people to join us on our adventure.</p>
                <div class="card text-center h-100 mt-3" style="min-height: 200px;">
                    <div class="card-body bg-light d-flex align-items-center " style="--bs-bg-opacity: .5;">
                        <img class="img-thumbnail bg-transparent rounded-0 border-0"
                             src="{{ Vite::image('logo.png') }}" alt="Logo">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 col-12 col-lg-8">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="position-relative rounded">
                    <img src="{{ Vite::image('UAE-Company-Chart.png') }}" alt="UAE Chart" class="img-fluid rounded border">
                    <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                        <div class="d-flex justify-content-between px-4">
                            <div class="ms-2 ">
                                <p class="mb-0"><a href="#" class="text-white">Company Chart ({{ $currentEmployee->region?->name ?? 'N/A'}} office)</a></p>
                                <span class="fs-12 text-white-50">Last updated on May 26, 2025</span>
                            </div>
                            <div class="flex-grow-1 text-end"><a href="{{ route('employee.list') }}" class="btn btn-primary btn-sm lastActiveTab" data-tab="#company-chart">View</a></div>

                        </div>
                    </div>
                    <div class="bottom-overlay rounded" style="--bs-bg-opacity: .9"></div>
                </div>
            </div>


        </div>
    </div>
</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            $(document).on('click', '.lastActiveTab', function (){
                setCookie('lastActiveTab', $(this).data('tab'), 1);
            });
        });
    });
</script>
