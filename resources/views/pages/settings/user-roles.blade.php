@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="buttons">
            <a href="{{ route('settings.home') }}" class="btn btn-primary-soft"><i class="fa fa-house-chimney"></i> </a>
            @include('pages.settings.partials.nav', ['selectedText' => 'User and roles'])
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
            @can( 'user-list' )
                <button class="nav-link" id="nav-user-tab" data-bs-toggle="tab" data-bs-target="#user" type="button" role="tab" aria-controls="nav-user" aria-selected="true">User Management</button>
            @endcan
            @can( 'role-list' )
                <button class="nav-link" id="nav-role-tab" data-bs-toggle="tab" data-bs-target="#role" type="button" role="tab" aria-controls="nav-role" aria-selected="true">Role Management</button>
            @endcan
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        @can( 'user-list' )
            <div class="tab-pane fade" id="user" role="tabpanel" aria-labelledby="nav-user-tab">
                @include('pages.settings.users.user')
            </div>
        @endcan
        @can( 'role-list' )
            <div class="tab-pane fade" id="role" role="tabpanel" aria-labelledby="nav-role-tab">
                @include('pages.settings.users.role')
            </div>
        @endcan

    </div>

@endsection

@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                const itemPerPage = 10;
                // Initialize DataTable
                const dataTableEl = $('#userDataTable');
                const dataTable = dataTableEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    language: {
                        entries: {
                            _: 'users',
                            1: 'user'
                        }
                    },
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'User Database'
                            }
                        },
                    },

                    ajax: function (data, callback, settings) {
                        // Add custom filters directly to the data object
                        // data.status = $('#filter_by_status_review').val();
                        // data.date_range = dateRange;

                        // Delay actual request by 1 second
                        setTimeout(function () {
                            $.ajax({
                                url: '{{ route('users.data') }}',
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
                        { data: 'name', name: 'name'},
                        { data: 'email', name: 'email'},
                        { data: 'region', name: 'region'},
                        { data: 'role', name: 'role'},
                        { data: 'status', name: 'status'},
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
                        const searchEl = layoutEnd.find('.dt-search');
                       // if(searchEl.length) searchEl.hide();
                        const filters = layoutEnd.find('.user-filters');
                        if (filters.length === 0) {
                            $(layoutEnd).append($('.user-filters').show());
                        }

                        const archiveButton = layoutEnd.find('#archiveUserButton');
                        if (archiveButton.length === 0) {
                            $(layoutEnd).append($('#archiveUserButton').show());
                        }

                        const createButton = layoutEnd.find('.create-user-document');
                        if (createButton.length === 0) {
                            $(layoutEnd).append($('.create-user-document').show());
                        }
                    },

                });

                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });

                // $('#archiveUserButton').on('click', function () {
                //     showObArchived = !showObArchived; // Toggle filter
                //     dataTable.ajax.reload(); // Reload DataTable with new archived filter
                //
                //     // Optionally change the button label
                //     $(this).html(!showObArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
                // });

                $(document).on('change', '.user-filters select', function () {
                    $('.user-filters select').each(function () {
                        const columnIndex = $(this).data('column');
                        let selectedValues = $(this).val();

                        // Make sure it's always an array
                        selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                        selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                        //console.log(selectedValues);

                        if (selectedValues.length > 0) {
                            let regex = selectedValues.join('|');
                            dataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                        } else {
                            dataTable.column(columnIndex).search('');
                        }
                    });

                    // Redraw table after all filters applied
                    dataTable.draw();
                });


                const dataTableRoleEl = $('#roleDataTable');
                const dataTableRole = dataTableRoleEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    language: {
                        entries: {
                            _: 'roles',
                            1: 'role'
                        }
                    },
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Role & Permissions'
                            }
                        },
                    },
                    ajax: function (data, callback, settings) {
                        // Add custom filters directly to the data object
                        // data.status = $('#filter_by_status_review').val();
                        // data.date_range = dateRange;

                        // Delay actual request by 1 second
                        setTimeout(function () {
                            $.ajax({
                                url: '{{ route('roles.data') }}',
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
                        { data: 'name', name: 'name'},
                        { data: 'color', name: 'color'},
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                    ],

                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = dataTableRoleEl.closest('.dt-container').find('.dt-paging');
                        const dtInfo = dataTableRoleEl.closest('.dt-container').find('.dt-info');
                        const dtLength = dataTableRoleEl.closest('.dt-container').find('.dt-length');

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
                        const layoutEnd = dataTableRoleEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                        const searchEl = layoutEnd.find('.dt-search');
                        if(searchEl.length) searchEl.hide();
                        const filters = layoutEnd.find('.role-filters');
                        if (filters.length === 0) {
                            $(layoutEnd).append($('.role-filters').show());
                        }

                        const archiveButton = layoutEnd.find('#archiveRoleButton');
                        if (archiveButton.length === 0) {
                            $(layoutEnd).append($('#archiveRoleButton').show());
                        }

                        const createButton = layoutEnd.find('.create-role-document');
                        if (createButton.length === 0) {
                            $(layoutEnd).append($('.create-role-document').show());
                        }
                    },

                });


                // Reinitialize tooltips after DataTable redraw
                dataTableRoleEl.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });

                $(document).on('change', '.role-filters select', function () {
                    $('.role-filters select').each(function () {
                        const columnIndex = $(this).data('column');
                        let selectedValues = $(this).val();

                        // Make sure it's always an array
                        selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                        selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                        if (selectedValues.length > 0) {
                            let regex = selectedValues.join('|');
                            dataTableRole.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                        } else {
                            dataTableRole.column(columnIndex).search('');
                        }
                    });

                    // Redraw table after all filters applied
                    dataTableRole.draw();
                });

            });
        });
    </script>
@endsection
