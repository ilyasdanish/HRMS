@extends('layouts.app')
@section('main-content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ $goBackPage }}" class="btn btn-primary"><i class="fa fa-arrow-left"></i> Back</a>
        </div>

            <div class="filters d-flex align-items-center" style="display: none; gap: 10px;">
                <label for="filter_by_region" class="form-label mb-0 pb-0">Filter by </label>
                @if( $filterRegions && $filterRegions->count() > 1 )
                    <select id="filter_by_region" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="2">
                        <option value="" selected>Region</option>
                        @foreach( $filterRegions as $region )
                            <option value="{{ $region->name }}"> {{ $region->name }} </option>
                        @endforeach
                    </select>
                @endif
                <select id="filter_by_status" class="form-select select2 basic-select2" placeholder="Status" data-column="{{ $regions->isEmpty() || $regions->count() > 1 ? 3 : 2 }}">
                    <option value="">Status</option>
                    @foreach( $statuses as $key => $status )
                        @if($key== 2) @continue @endif
                        <option value="{{ $status[1] }}"> {{ $status[1] }} </option>
                    @endforeach
                </select>
            </div>

    </div>
    <table id="dataTable" class="table table-hover align-middle dataTable no-footer">
        <thead class="table-light">
        <tr>
            <th>Name</th>
            <th>Date Signed</th>
            @if( $regions->isEmpty() || $regions->count() > 1 )
                <th>Region</th>
            @endif
            <th>Status</th>
            <th width="170px" class="text-center">Action</th>
        </tr>
        </thead>
        <tbody>
            @foreach( $employees as $employee)
                @php
                    $signedDocument = '';
                    $actions = '';
                @endphp
                @if( $employee->signedDocuments->isNotEmpty() )
                    @php
                        $signedDocument = $employee->signedDocuments->first();
                    @endphp
                @endif
                <tr>
                    <td>{{ $employee->full_name }}</td>
                    <td>
                        {{ $signedDocument->signed_date ?? '-' }}
                    </td>
                    @if( $regions->isEmpty() || $regions->count() > 1 )
                        <td>{{ $employee->region->name ?? 'N/A' }}</td>
                    @endif
                    <td>
                        @if( $signedDocument )
                            <span class="px-2 fs-12 py-1 border rounded text-{{$statuses[$signedDocument->status][0]}} border-{{$statuses[$signedDocument->status][0]}}">{{$statuses[$signedDocument->status][1]}}</span>
                        @else
                            <span class="px-2 fs-12 py-1 border rounded text-warning border-warning text-uppercase">Pending</span>
                        @endif

                    </td>
                    <td class="text-center">
                        @if( $signedDocument && $signedDocument->attachments)
                            @foreach ( $signedDocument->attachments as $attachment )
                                @if ( $attachment )
                                    <a  href="{{ URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]) }}"
                                        target="_blank"
                                        class="btn btn-success-soft btn-sm me-1"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="View attachment"
                                    >
                                        <i class="fa fa-eye"></i>
                                    </a>
                                @endif
                            @endforeach
                        @else

                            <button data-route="{{ route('document.send.reminder', [$row->uuid, $employee->id]) }}"
                                data-csrf="{{ csrf_token() }}"
                                class="btn btn-warning-soft btn-sm me-1 reminder-confirm"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Remind Employee"
                            >
                                <i class="fa fa-paper-plane"></i>
                            </button>
                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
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
                    serverSide: false,
                    language: {
                        searchBuilder: {
                            title: false,
                            add: 'Filter +',
                        },
                        entries: {
                            _: 'employees',
                            1: 'employee'
                        }
                    },
                    layout: {
                        topStart: [
                            {
                                div: {
                                    className: 'h3 fs-20 mb-0 text-capitalize',
                                    text: '{{ str_replace('-', ' ', $row->type) }}'
                                }
                            },
                            {
                                div: {
                                    className: 'px-2 fs-12 py-1 border rounded text-{{ $documentStatuses[$row->status][0] }} border-{{ $documentStatuses[$row->status][0] }}',
                                    text: '{{ $documentStatuses[$row->status][1] }}'
                                }
                            },
                            {
                                div: {
                                    className: 'fs-12 {{ $regions->isNotEmpty() &&  $regions->count() == 1 ? '' : 'd-none' }}',
                                    text: '{{ $regions->pluck("short_name")->join(", ") }}'
                                }
                            }
                        ]
                    },



                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = dataTableEl.closest('.dt-container').find('.dt-paging');
                        const dtInfo = dataTableEl.closest('.dt-container').find('.dt-info');
                        const dtLength = dataTableEl.closest('.dt-container').find('.dt-length');

                        dtLength.hide();


                        // Add column visibility button if it doesn't already exist
                        const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                        const searchEl = layoutEnd.find('.dt-search');
                        if(searchEl.length) searchEl.hide();
                        const filters = layoutEnd.find('.filters');
                        if (filters.length === 0) {
                            $(layoutEnd).append($('.filters').show());
                        }

                    },

                });
                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });

                $(document).on('change', '.filters select', function () {
                    $('.filters select').each(function () {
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
            });
        });

    </script>
@endsection



