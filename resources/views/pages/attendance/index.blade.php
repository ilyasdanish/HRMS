@extends('layouts.app')
@section('main-content')
    @if( $dashboardType !== 'manager')
        <div id="statisticsDiv" class="statistics">
            @include('pages.attendance.partials.employee-statistics')
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
                <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
            </div>
        </div>
    @endif
    @if( $dashboardType == 'manager')
        <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                <button class="nav-link active" id="nav-attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab" aria-controls="nav-attendance" aria-selected="true">Overview</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="attendance" role="tabpanel" aria-labelledby="nav-attendance-tab">

            @endif
            <div class="d-flex justify-content-between align-items-center">

                <div class="text-end">
                    <div class="actions">
                        @canany( [$permissionCreate, $permissionOtherCreate] )
                            <a class="btn btn-primary btn-sm create-new" data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                               data-bs-row-id=""
                               data-bs-status="1"
                               data-bs-date="{{ date('Y-m-d') }}"
                               data-bs-clock-in="09:00"
                               data-bs-clock-out="17:00"
                               data-bs-employee="{{ $isSelfCreate ? $currentEmployee->id : '' }}"
                               href="{{ e($routeCreate) }}"
                               style="display: none"
                            >
                                <i class="fa-sharp fa-solid fa-circle-plus"></i> Mark Attendance
                            </a>
                        @endcanany
                        <button type="button"
                                class="mt-3 mt-sm-0 btn btn-sm  filter-button btn-primary-soft collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne"
                                aria-expanded="false"
                                aria-controls="flush-collapseOne"
                                style="display: none"
                        >
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="accordion accordion-flush" id="accordionFlushExample" data-select2-id="select2-data-accordionFlushExample">
                        <div class="accordion-item" data-select2-id="select2-data-20-ghag">
                            <div id="flush-collapseOne" class="accordion-collapse bg-white mb-4 collapse card" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample" style="" data-select2-id="select2-data-flush-collapseOne">

                                <div class="row dt-filters flex-grow-1 card-body">
                                    <div class="col sr-only">
                                        <select id="employee_name" class="sr-only">
                                            <option value="">Select employee</option>
                                            @foreach( $employees as $employee )
                                                <option value="{{ $employee->full_name  }}">{{ $employee->employment_id }} - {{ $employee->full_name  }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col sr-only">
                                        <select id="employee_status" class="sr-only">
                                            @foreach( $statuses as $key => $status )
                                                <option value="{{ $status }}">
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
{{--                    <th width="50px">No</th>--}}
                    <th>Employee</th>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Late</th>
                    <th>Break</th>
                    <th>Production Hours</th>
                    <th>Submitted By</th>
                    <th>Status</th>
                    <th width="130px">Action</th>
                </tr>
                </thead>
            </table>
  @if( $dashboardType == 'manager')
        </div>
    @endif

    <div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form method="POST" action="{{ e($routeSave) }}" enctype="multipart/form-data"  class="needs-validation">
                        <input name="row_id" type="hidden">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit Attendance</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-12 {{ $isSelfCreate ? 'sr-only' : '' }}">
                                <div class="mb-3">
                                    <label class="form-label">Employee Name</label>
                                    <select name="employee_id" class="form-select select2 basic-select2" id="employee_id" required>
                                        <option value="">All</option>
                                        @foreach( $employees as $employee )
                                            <option value="{{ $employee->id }}">
                                                {{ $employee->employment_id }} - {{ $employee->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" id="status" required>
                                        @foreach( $statuses as $key => $status )
                                            <option value="{{ $key }}">
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date </label>
                                    <div class="position-relative">
                                        <input name="date" id="date" type="date" class="form-control datetimepicker" placeholder="mm/dd/yyyy" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="clock_in" class="form-label">Check In </label>
                                    <div class="position-relative">
                                        <input name="clock_in" id="clock_in" type="time" class="form-control" placeholder="{{ date('h:i A') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="clock_out" class="form-label">Check Out </label>
                                    <div class="position-relative">
                                        <input name="clock_out" id="clock_out" type="time" class="form-control" placeholder="{{ date('h:i A') }}">
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                    </div>
                    </form>
                </div>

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
                serverSide: true,
                search: {
                    return: true,
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Attendance Management'
                        }
                    },
                    topEnd: {
                        search: {
                            placeholder: 'Type search here...'
                        }
                    },
                },
                paging: true,
                info: true,
                ordering:  true,
                ajax: function (data, callback, settings) {
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ e($routeGetData) }}',
                            method: 'GET',
                            data: data,
                            success: function (response) {
                                callback(response);
                            },
                            error: function (xhr) {
                                console.error('Error loading data:', xhr);
                            }
                        });
                    }, 1000);
                },
                columns: [
                    {{--{ data: 'employee_id', name: 'employee_id', orderable: false, searchable: false, visible: {{ $isSelf ? 'false' : 'true' }}}, // Serial Number--}}
                    { data: 'employee', name: 'employee', visible: {{ $isSelf ? 'false' : 'true' }}},
                    { data: 'date', name: 'date' },
                    { data: 'clock_in', name: 'clock_in' },
                    { data: 'clock_out', name: 'clock_out'},
                    { data: 'late_time', name: 'late_time'},
                    { data: 'break_time', name: 'break_time'},
                    { data: 'productive_time', name: 'productive_time'},
                    { data: 'created_by', name: 'created_by', visible: {{ $isSelf ? 'false' : 'true' }}},
                    { data: 'status', name: 'status'},
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableEl.closest('.dt-container').find('.dt-length');

                    // Check if pagination is needed (i.e., more records than the items per page)
                    if (Math.ceil(settings._iRecordsDisplay / settings._iDisplayLength) < 2) {
                        // Hide pagination if only 1 page of records exists
                        dtPagination.hide();
                    }else{
                        dtPagination.show();
                    }

                    if (settings._iRecordsTotal <= settings._iDisplayLength) {
                        // Hide Info if only 1 page of records exists
                        //dtInfo.hide();
                        dtLength.hide();
                    }else{
                        dtInfo.show();
                        dtLength.show();
                    }

                    // Add column visibility button if it doesn't already exist
                    const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        search.hide();
                    }

                    const createButton = layoutEnd.find('.create-new');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-new').show());
                    }

                    const filterButton = layoutEnd.find('.filter-button');
                    if (filterButton.length === 0) {
                        $(layoutEnd).append($('.filter-button').show());
                    }

                    // Add column visibility button if it doesn't already exist
                    // if ($('.dt-layout-start .dt-filters').length === 0) {
                    //     $('.dt-layout-start').first().append($('.dt-filters'));
                    // }
                },
                initComplete: function () {
                    // Get reference to table instance
                    let api = this.api();
                    let $filtersContainer = $('.dt-filters');

                    // Loop through each column
                    api.columns().every(function () {
                        const column = this;
                        let columnIndex = column.index();
                        let headerText = $(column.header()).text().trim();

                        // Skip columns with no filtering (e.g., actions column)
                        if (columnIndex !== 0 && columnIndex !== 1 && columnIndex !== 8) return;

                        // Create div container for the filter
                        let filterWrapper = $('<div class="col mt-3" ></div>');
                        let select = '';
                        if (headerText === 'Date') {
                            select = $('<input type="date" id="filter' + headerText + '" placeholder="Filter by ' + headerText + '" class="form-control form-control-sm" />')
                                .on('change', function () {
                                    let selectedValues = $(this).val(); // Get the selected date

                                    // Normalize to an array
                                    if (!Array.isArray(selectedValues)) {
                                        selectedValues = selectedValues ? [selectedValues] : [];
                                    }

                                    console.log(selectedValues);

                                    // Remove empty values
                                    selectedValues = selectedValues.filter(value => value.trim() !== "");

                                    if (selectedValues.length > 0) {
                                        // Convert to the desired format (d M Y)
                                        let formattedValues = selectedValues.map(value => {
                                            let date = new Date(value);
                                            let day = String(date.getDate()).padStart(2, '0');  // Day with leading zero
                                            let month = date.toLocaleString('default', { month: 'short' }); // Month name (3 letters)
                                            let year = date.getFullYear();  // Year (4 digits)
                                            return `${day} ${month} ${year}`;
                                        });

                                        // Join the formatted values and apply regex search
                                        let regex = formattedValues.map(value => $.fn.dataTable.util.escapeRegex(value)).join('|'); // Create regex for OR search
                                        column.search(regex, true, false).draw();
                                    } else {
                                        column.search('').draw(); // Clear filter
                                    }
                                });
                        }
                        else {
                            // Create dropdown for each column
                            select = $('<select  id="filter' + headerText + '" allowClear="false" placeholder="Filter by ' + headerText + '" class="form-select select2 basic-select2 form-select-sm">' +
                                '<option value="">Filter by ' + headerText + '</option>' +
                                '</select>')
                                .on('change', function () {
                                    let selectedValues = $(this).val(); // Ensure an array even if no selection

                                    // Normalize to an array
                                    if (!Array.isArray(selectedValues)) {
                                        selectedValues = selectedValues ? [selectedValues] : [];
                                    }

                                    // Remove empty values
                                    //selectedValues = selectedValues.filter(value => value.trim() !== "");
                                    if (selectedValues.length > 0) {
                                        let regex = selectedValues.map(value => $.fn.dataTable.util.escapeRegex(value)).join('|'); // Create regex for OR search
                                        column.search(regex, true, false).draw();
                                    } else {
                                        column.search('').draw(); // Clear filter
                                    }
                                });


                            // Custom dropdown values for specific columns
                            if (headerText === 'Employee Name' || headerText === 'Name' || headerText === 'Employee') {
                                var selectValues = $('#employee_name').html();
                                select.append(selectValues);
                            }else if (headerText === 'Status') {
                                var selectValues = $('#employee_status').html();
                                select.append(selectValues);
                            } else {
                                // Get unique values for this column and add to dropdown
                                column.data().unique().sort().each(function (d, j) {
                                    select.append('<option value="' + d + '">' + d + '</option>');
                                });
                            }
                        }

                        // Append select into the div, then append div into the filter container
                        filterWrapper.append(select);
                        $filtersContainer.append(filterWrapper);

                        select2Initialize();
                    });
                },
            });

            // Auto-refresh DataTable every 60 seconds without resetting pagination or filters
            // setInterval(function () {
            //     if ($.fn.dataTable.isDataTable(dataTableEl)) {
            //         dataTable.ajax.reload(null, false); // false = Keep current page and filters
            //     }
            // }, 60000); // 60,000 milliseconds = 1 minute


            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const employee = button.getAttribute('data-bs-employee');
                const date = button.getAttribute('data-bs-date');
                const from = button.getAttribute('data-bs-clock-in');
                const to = button.getAttribute('data-bs-clock-out');
                const status = button.getAttribute('data-bs-status');


                // Select modal elements
                const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputEmployee = addEditFormModal.querySelector('select[name="employee_id"]');
                const modalBodyInputDate = addEditFormModal.querySelector('input[name="date"]');
                const modalBodyInputFrom = addEditFormModal.querySelector('input[name="clock_in"]');
                const modalBodyInputTo = addEditFormModal.querySelector('input[name="clock_out"]');
                var modalBodyInputStatus = addEditFormModal.querySelector('select[name="status"]');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputDate.value = date ?? "";
                modalBodyInputFrom.value = from ?? "";
                modalBodyInputTo.value = to ?? "";
                modalBodyInputStatus.value = status ?? "";

                // Trigger change events for select2
                $(modalBodyInputEmployee).trigger('change');
                $(modalBodyInputStatus).trigger('change');

                // Enable submit button
                submitButton.disabled = false;

                modalBodyInputStatus.addEventListener("change", statusChanged);

                function statusChanged(){
                    if(modalBodyInputStatus.value == 0){
                        modalBodyInputFrom.removeAttribute('required');
                        modalBodyInputTo.removeAttribute('required');
                    }else{
                        modalBodyInputFrom.setAttribute('required', 'true');
                        modalBodyInputTo.setAttribute('required', 'true');
                    }
                }

            });





            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();
                console.log('Form submitted');
                var url = modalForm.getAttribute('action');

                // Serialize the form data to an object
                var formDataArray = $(modalForm).serializeArray();

                // Convert formDataArray to an object (if needed)
                var data = {};
                formDataArray.forEach(function (field) {
                    data[field.name] = field.value;
                });

                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            dataTable.ajax.reload();
                            updateStatistics();
                            hideBootstrapModel(addEditFormModal, 'hide');
                            modalForm.reset();
                            modalForm.classList.remove('was-validated');
                        } else {
                            showToast(response.message, 'error');

                        }

                        submitButton.disabled = false;
                    })
                    .fail((xhr, status, error) => {
                        handleAjaxError(xhr, status, error);
                        submitButton.disabled = false; // ✅ Also re-enable on failure
                    });
            }); // form closed

            function startOnNextMinute(callback) {
                const now = new Date();
                const delayUntilNextMinute = (60 - now.getSeconds()) * 1000 - now.getMilliseconds();

                // Wait until the next full minute
                setTimeout(() => {
                    callback(); // Run once at the exact minute mark
                    setInterval(callback, 60000); // Then every 60 seconds
                }, delayUntilNextMinute);
            }

            function updateStatistics() {
                const url = '{{ $routeGetDailyStatistics }}'.replace('employee_id', '{{ $currentEmployee->id }}');
                const method = 'GET';
                const data = {};

                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.html) {
                            document.getElementById('statisticsDiv').innerHTML = response.html;
                        }
                    })
                    .fail(handleAjaxError);
            }

            // Start when clock hits the next full minute
            startOnNextMinute(updateStatistics);


        });
    });
</script>
@endsection
