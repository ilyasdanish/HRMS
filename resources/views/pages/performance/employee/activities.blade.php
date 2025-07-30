@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">

            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="nav-overview-tab">
            <div class="row mt-3">
                <div class="col-12 col-sm-4 col-lg-3"></div>
            </div>
            <table id="activities" class="table table-hover align-middle dataTable no-footer">
                <thead class="table-light">
                    <tr>
                        <th>Date Range</th>
                        <th>Status</th>
                        <th>Manager Rating</th>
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
                const activitiesDataTableEl = $('#activities');
                const activitiesDataTable = activitiesDataTableEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'My Weekly Reports'
                            }
                        },
                    },
                    ajax: '{{ route('performance.activity.data') }}',
                    columns: [
                        { data: 'title', name: 'title'},
                        { data: 'status', name: 'status'},
                        { data: 'rating', name: 'rating'},
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                    ],
                    error: function (xhr, error, thrown) {
                        console.error('DataTables AJAX Error:', {
                            status: xhr.status,
                            message: xhr.responseText,
                            error,
                            thrown
                        });
                        //alert('Failed to load data. Check console for details.');
                        showToast('Failed to load data. Check console for details.', 'error');
                    },
                });

                // Reinitialize tooltips after DataTable redraw
                activitiesDataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });


            });
        });
    </script>
@endsection
