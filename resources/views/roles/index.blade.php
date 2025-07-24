@extends('layouts.app')
@section('main-content')

    <div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fs-17 fw-semi-bold mb-0">Role Management</h6>
            </div>
            <div class="text-end">
                <div class="actions">
                    @can( 'role-create' )
                    <a class="btn btn-success btn-sm" href="{{ route('roles.create') }}"><i class="fa-sharp fa-solid fa-circle-plus"></i> Add Role</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table id="dataTable" class="table table-hover table-bordered align-middle dataTable no-footer">
            <thead class="table-light">
            <tr>
                <th width="70px">No</th>
                <th>Name</th>
                <th>Color Scheme</th>
                <th width="100px">Action</th>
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
                var dataTable = $('#dataTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('roles.data') }}',
                    layout: {
                        topStart: {
                            buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdfHtml5']
                        }
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Serial Number
                        { data: 'name', name: 'name' },
                        { data: 'color', name: 'color' },
                        { data: 'action', name: 'action', orderable: false, searchable: false }
                    ]
                });

                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                });
            });
        });

    </script>
@endsection
