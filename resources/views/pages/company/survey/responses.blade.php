@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-content-center">
        <a class="btn btn-primary-soft btn-md mb-2" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
                class="fa fa-arrow-left"></i> Back</a>
        <a class="btn btn-primary btn-md mb-2" href="#"><i
                class="fa fa-print"></i> Print</a>
    </div>
    @php
        $now = \Carbon\Carbon::now();

        $hasActive = $survey->assignments->contains(function ($assignment) use ($now) {
            return optional($assignment->due_date)->isFuture() || optional($assignment->due_date)->isToday();
        });

        $statusClass = $hasActive ? 'text-success  border-success' : 'text-primary border-primary';
        $statusText = $hasActive ? 'Active' : 'Completed';
    @endphp
    <h1 class="fs-22 fw-semibold mb-4 mt-4">{{ $survey->title }} <span class="fs-14 fw-normal border rounded py-1 px-2 {{ $statusClass }}">{{ $statusText }}</span></h1>

    @foreach ($assignmentsGrouped as $batch => $assignments)
        <h2 class="fs-14 font-semibold mt-6">Date Sent: {{ $assignments->first()->assigned_at->format('d/m/Y') }}</h2>

        @php
            // Collect all field names dynamically from this batch
            $fieldNames = $assignments->flatMap(function ($assignment) {
                return $assignment->formData->pluck('label');
            })->unique()->values();
        @endphp

        <table  class="table table-hover table-bordered  align-middle dataTable no-footer">
            <thead class="table-light">
            <tr class="bg-gray-100">
                <th class="border px-2 py-1">Completed Date</th>
                <th class="border px-2 py-1">Name</th>
                <th class="border px-2 py-1">Status</th>
                @foreach ($fieldNames as $field)
                    <th class="border px-2 py-1">{{ $field }}</th>
                @endforeach
            </tr>
            </thead>
            <tbody>
            @foreach ($assignments as $assignment)
                <tr>
                    <td class="border px-2 py-1">
                        {{ $assignment->submitted_at ? $assignment->submitted_at->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td class="border px-2 py-1">{{ $assignment->user->name ?? '-' }}</td>
                    <td class="border px-2 py-1">
                        {!! $assignment->status == 'Pending' ? '<span class=" fs-12 text-warning border border-warning rounded px-2 py-1">'.$assignment->status.'</span>' : '<span class="fs-12 text-success border border-success rounded px-2 py-1">'.$assignment->status.'</span>' !!}
                    </td>

                    @foreach ($fieldNames as $field)
                        @php
                            $fieldValue = $assignment->formData->firstWhere('label', $field)?->value ?? '-';
                        @endphp
                        <td class="border px-2 py-1">{{ $fieldValue }}</td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    @endforeach

@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                const $allDataTables = $('.dataTable');

                $allDataTables.each(function (index, tableEl) {
                    const $table = $(tableEl);
                    const dataTable = $table.DataTable({
                        processing: false,
                        paging: true,
                        info: true,
                        ordering: true,
                        serverSide: false,
                        searching: false,
                        drawCallback: function (settings) {
                            const $container = $table.closest('.dt-container');
                            const dtPagination = $container.find('.dt-paging');
                            const dtInfo = $container.find('.dt-info');
                            const dtLength = $container.find('.dt-length');

                            const pages = Math.ceil(settings._iRecordsDisplay / settings._iDisplayLength);

                            // Show/hide pagination
                            if (pages < 2) {
                               // dtPagination.hide();
                            } else {
                                //dtPagination.show();
                            }

                            // Show/hide length and info
                            if (settings._iRecordsTotal <= settings._iDisplayLength) {
                                dtLength.hide();
                                // dtInfo.hide(); // you can enable this if needed
                            } else {
                                dtLength.show();
                                dtInfo.show();
                            }

                            console.log($table);
                            $table.parent().addClass('table-responsive');
                        }


                    });

                    dataTable.on('draw.dt', function () {
                        toolTipReInitialize?.();
                        toggleCheckboxInitialize?.();
                        $(this).parent().addClass('table-responsive');
                        console.log(dataTable);
                    });
                });
            });
        });
    </script>

@endsection
