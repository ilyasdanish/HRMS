
@section('title', 'Notifications')
@extends('layouts.app')

@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
            </div>
        </div>
        <div class="card-body">
            <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Time</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                @if(count($notifications))
                    @foreach($notifications as $row)
                        <tr>
                            <td>{{$row->id}}</td>
                            <td class="desc {!! $row->read ? "" : "fw-bolder" !!}">{{ $row->title }}</td>
                            <td class="desc">{!! $row->content !!}</td>
                            <td class="desc">{!! date('D, d M Y h:i A', strtotime($row->created_at)) !!}</td>
                            <td>
                                <div class="table-data-feature">
                                    <form class="item" action="{{ route("{$routeName}.view", $row->id) }}" method="post" style="display: inline">
                                        @csrf
                                        @method('GET')
                                        <button class="btn btn-primary-soft btn-sm me-1" data-bs-toggle="tooltip"
                                                data-bs-placement="top" title="{{ $row->read ? 'Read' : 'Not Read yet!' }}">
                                            @if($row->read)
                                                <i class="fa-regular fa-eye"></i>
                                            @else
                                                <i class="fa-regular fa-eye-slash"></i>
                                            @endif

                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @endforeach
                @else
                    <tr><td  class="text-center">No process found!</td><td></td><td></td><td></td></tr>
                @endif
                </tbody>
            </table>
        </div>
        <!-- END DATA TABLE -->
    </div>
@endsection
@section('custom-scripts-tail')
    <script>document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                const itemPerPage = 10;
                // Initialize DataTable
                const dataTableEl = $('#dataTable');
                const dataTable = dataTableEl.DataTable({
                    processing: true,
                    serverSide: false,
                    ordering:  true,
                    order: [[0, 'desc']],
                    columnDefs: [
                        {
                            targets: 2,
                            visible: 0,
                            searchable: false,
                            orderable: false,
                        },
                        {
                            targets: 4,
                            searchable: false,
                            orderable: false,
                        },
                    ],
                    search: {
                        return: false,
                    },
                    language: {
                        entries: {
                            _: 'Messages',
                            1: 'Message'
                        }
                    },
                    paging: true,
                    info: true,
                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = dataTableEl.closest('.dt-container').find('.dt-paging');
                        const dtInfo = dataTableEl.closest('.dt-container').find('.dt-info');
                        const dtLength = dataTableEl.closest('.dt-container').find('.dt-length');
                        // Check if pagination is needed (i.e., more records than the items per page)
                        if (Math.ceil(settings.aoData.length / settings._iDisplayLength) < 2) {
                            // Hide pagination if only 1 page of records exists
                            dtPagination.hide();
                        }else{
                            dtPagination.show();
                        }

                        if (settings.aoData.length <= settings._iDisplayLength) {
                            // Hide Info if only 1 page of records exists
                            //dtInfo.hide();
                            dtLength.hide();
                        }else{
                            dtInfo.show();
                            dtLength.show();
                        }

                        $(this).parent().addClass('table-responsive');

                    }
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
