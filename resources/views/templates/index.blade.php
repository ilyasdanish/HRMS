@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="nav-overview-tab">

            <div class="d-flex justify-content-between align-items-center mt-5">
                <div>

                </div>
                <div class="text-end">
                    <div class="actions">
                        @can( $permissionCreate )
                            <a class="btn btn-primary text-white btn-sm create-new"
                               href="{{ $routeCreate }}"
                            >
                                <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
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
                        { data: 'user', name: 'user'},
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
                        const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end');
                        const createCompanyValueButton = layoutEnd.find('.create-new');
                        if (createCompanyValueButton.length === 0) {
                            $(layoutEnd).append($('.create-new'));
                        }
                    },

                });

                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });
            });
        });
    </script>
@endsection
