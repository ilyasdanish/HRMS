@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="buttons">
            <a href="{{ route('settings.home') }}" class="btn btn-primary-soft"><i class="fa fa-house-chimney"></i> </a>
            @include('pages.settings.partials.nav', ['selectedText' => 'Templates'])
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</button>
            <button class="nav-link" id="nav-employee-tab" data-bs-toggle="tab" data-bs-target="#employee" type="button" role="tab" aria-controls="nav-employee" aria-selected="true">Create Employee Settings</button>
        </div>

    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="nav-overview-tab">
            @can( $permissionCreate )
                <a class="btn btn-primary text-white btn-sm create-new"
                   href="{{ $routeCreate }}"
                   style="display: none"
                >
                    <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                </a>
            @endcan
            <table id="dataTable" class="table table-hover align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Created By</th>
                    <th width="170px" class="text-center">Action</th>
                </tr>
                </thead>
            </table>
        </div>
        @if( $isAdmin )
            <a class="btn btn-primary text-white btn-sm create-new-field"
               data-bs-toggle="modal" data-bs-target="#addEditFormModal"
               href="{{ route('fields.create') }}"
               style="display: none"
            >
                <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New Field
            </a>
        @endif
        <div class="tab-pane fade" id="employee" role="tabpanel" aria-labelledby="nav-employee-tab">
            <table id="dataTableEmployee" class="table table-hover align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Field Name</th>
                    @if(!empty($regions))
                        @foreach( $regions as $region)
                            <th class="text-center">{{ $region->short_name }}</th>
                        @endforeach
                    @endif
                </tr>
                </thead>
            </table>
        </div>
        <div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('fields.save.data') }}" class="needs-validation">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addEditFormModalLabel">Create new Field</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                                <div class="form-group row">
                                    <label for="label" class="col-sm-3 col-form-label">Field Label: <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="label" name="label" placeholder="First Name..." required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                                <div class="form-group row">
                                    <label for="name" class="col-sm-3 col-form-label">Field Name: <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="first_name..." required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 mb-3">
                                <div class="form-group row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Region</th>
                                                        <th>Visible?</th>
                                                        <th>Required?</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach( $regions as $region)
                                                        <tr>
                                                            <td>{{$region->name}}</td>
                                                            <td><input type="checkbox" name="region[{{ $region->id }}][is_visible]" value="1"></td>
                                                            <td><input type="checkbox" name="region[{{ $region->id }}][is_required]" value="1"></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                        </div>
                    </form>
                </div>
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
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Templates'
                            }
                        },
                    },
                    ajax: '{{ $routeGetData }}',
                    columns: [
                        { data: 'name', name: 'name'},
                        { data: 'description', name: 'description'},
                        { data: 'type', name: 'type'},
                        { data: 'created_by', name: 'created_by'},
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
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

                        // Add column visibility button if it doesn't already exist
                        const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                        const createCompanyValueButton = layoutEnd.find('.create-new');
                        if (createCompanyValueButton.length === 0) {
                            $(layoutEnd).append($('.create-new').show());
                        }
                    },

                });

                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });

                const fieldMatrixColumns = [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center' }, // Serial Number
                    { data: 'field_label', name: 'field_label' },
                        @foreach ( $regions as $region )
                    { data: '{{ $region->short_name }}', name: '{{ $region->short_name }}', orderable: false, searchable: false, className: 'text-center' },
                    @endforeach
                ];

                const dataTableEmployeeEl = $('#dataTableEmployee');
                const dataTableEmployee = dataTableEmployeeEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Employee Fields'
                            }
                        },
                    },
                    ajax: '{{ route('fields.data') }}',
                    columns: fieldMatrixColumns,
                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = dataTableEmployeeEl.closest('.dt-container').find('.dt-paging');
                        const dtInfo = dataTableEmployeeEl.closest('.dt-container').find('.dt-info');
                        const dtLength = dataTableEmployeeEl.closest('.dt-container').find('.dt-length');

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

                        // Add column visibility button if it doesn't already exist
                        const layoutEnd = dataTableEmployeeEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                        const createButton = layoutEnd.find('.create-new-field');
                        if (createButton.length === 0) {
                            $(layoutEnd).append($('.create-new-field').show());
                        }

                        // Optional: interactivity
                        bindToggleButtons(); // rebind after each redraw
                    },

                });

                function bindToggleButtons() {
                    $(document).off('click', '.toggle-button').on('click', '.toggle-button', function () {
                        const $btn = $(this);
                        const fieldId = $btn.data('field');
                        const regionId = $btn.data('region');
                        const type = $btn.data('type'); // 'visibility' or 'required'
                        const isActive = $btn.hasClass('btn-primary-soft');

                        // Toggle button style
                        $btn.toggleClass('btn-primary-soft btn-light');

                        const url = '{{ route('fields.update.data') }}';
                        var method = 'POST';
                        var formData = {
                            _token: '{{ csrf_token() }}',
                            field_id: fieldId,
                            region_id: regionId,
                            type: type,
                            value: !isActive ? 1 : 0
                        };
                        ajaxCall(formData, method, url)
                            .done((response) => {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                    //dataTableEmployee.ajax.reload();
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
                    });
                }

                // Reinitialize tooltips after DataTable redraw
                dataTableEmployee.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });

                $(document).on('keyup', 'input[name="label"]', function () {
                    const $form = $(this).closest('form');
                    const $nameField = $form.find('input[name="name"]');
                    const labelValue = $(this).val();

                    // Replace all non-alphanumeric characters with underscores
                    const fieldName = labelValue
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '_')     // Replace non-alphanumeric with _
                        .replace(/^_+|_+$/g, '');         // Trim leading/trailing underscores

                    $nameField.val(fieldName);
                });



                var addEditFormModal = document.getElementById('addEditFormModal')
                var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
                var modalForm = addEditFormModal.querySelector('form');

                modalForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitButton.disabled = true;
                    $('html').addClass('loader');
                    var url = modalForm.getAttribute('action');
                    // Create a FormData object
                    var formData = new FormData(modalForm);

                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(formData, method, url)
                        .done((response) => {
                            $('html').removeClass('loader');
                            if (response.success) {
                                showToast(response.message, 'success');
                                dataTableEmployee.ajax.reload();
                                hideBootstrapModel(addEditFormModal, 'hide');
                                submitButton.disabled = false;
                                modalForm.reset();
                                modalForm.classList.remove('was-validated');
                            } else {
                                showToast(response.message, 'error');
                                submitButton.disabled = false;
                            }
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

            });
        });
    </script>
@endsection
