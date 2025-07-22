
@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal text-muted mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs dataTableTabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-policy-tab" data-bs-toggle="tab" data-bs-target="#policy" type="button" role="tab" aria-controls="nav-policy" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        <div class="tab-pane fade show active" id="policy" role="tabpanel" aria-labelledby="nav-policy-tab">
            <table id="policyDataTable"  class="table table-hover align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Departments</th>
                    <th>Last Update</th>
                    <th>Attachments?</th>
                    <th width="120px" class="text-center">Action</th>
                </tr>
                </thead>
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
                const policyDataTableEl = $('#policyDataTable');
                const policyDataTable = policyDataTableEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    order: [[0, 'desc']], // 👈 0 = first column, 'desc' = descending
                    language: {
                        searchBuilder: {
                            title: false,
                            add: 'Filter +',
                        },
                        entries: {
                            _: 'policies',
                            1: 'policy'
                        }
                    },
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Manage Policies'
                            }
                        },
                    },

                    ajax: {
                        url: '{{ route('policy.data') }}',
                        data: function (d) {
                            d.onlyEmployee = 1;
                        }
                    },
                    columns: [
                        { data: 'name', name: 'name'},
                        { data: 'department', name: 'department'},
                        { data: 'last_update', name: 'last_update'},
                        { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                    ],
                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = policyDataTableEl.closest('.dt-container').find('.dt-paging');
                        const dtInfo = policyDataTableEl.closest('.dt-container').find('.dt-info');
                        const dtLength = policyDataTableEl.closest('.dt-container').find('.dt-length');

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
                        const layoutEnd = policyDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                        // Hide search
                        const search = layoutEnd.find('.dt-search');
                        if (search.length) {
                            search.hide();
                        }

                        const filters = layoutEnd.find('.policy-filters');
                        if (filters.length === 0) {
                            $(layoutEnd).append($('.policy-filters').show());
                        }


                    }

                });

                // Reinitialize tooltips after DataTable redraw
                policyDataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });


            });
        });
    </script>
@endsection
