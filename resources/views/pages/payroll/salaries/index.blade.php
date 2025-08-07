@can( 'payroll-generate-salary-create' )
    <a class="btn btn-primary btn-sm text-white create-salary"
       data-bs-toggle="modal" data-bs-target="#addEditSalaryFormModal"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region_id="{{ $currentRegion }}"
       href="{{ route('payroll.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Generate
    </a>
@endcan

<div class="salaries-filters d-flex align-items-center" style="display: none; gap:10px;">
    <label class="form-label mb-0 pb-0">Filter by </label>
    <input type="month" class="form-control" data-column="0" style="max-width: 120px;">
    @if( $regions  && $isAdmin)
        <select id="filter_by_region_salary" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="1">
            <option value="" selected>Region</option>
            @foreach( $regions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    @endif
</div>

<table id="salariesDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th>Salary Month</th>
            <th>Office</th>
            <th>Generate on</th>
            <th>Generate by</th>
            <th>Status</th>
            <th>Approved on</th>
            <th>Approved by</th>
            <th width="170px" class="text-center">Action</th>
        </tr>
    </thead>
</table>
@can('settings-payroll')
    <div class="h3 fs-16 mb-3 mt-4">
        Quick Actions
    </div>
    <div class="d-flex">
        <a href="{{ route('settings.payroll') }}" class="btn btn-primary px-4"><i class="fa fa-gear me-2"></i> Payroll Settings</a>
    </div>
@endcan
<div class="modal fade" id="addEditSalaryFormModal" tabindex="-1" aria-labelledby="addEditSalaryFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('payroll.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditSalaryFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.payroll.salaries.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const salariesDataTableEl = $('#salariesDataTable');
            const salariesDataTable = salariesDataTableEl.DataTable({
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
                        _: 'salaries',
                        1: 'salary'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Payroll History'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('payroll.data') }}',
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
                    { data: 'region', name: 'region', visible: {{ $isAdmin ? 'true' : 'false' }}},
                    { data: 'generated_on', name: 'generated_on'},
                    { data: 'generated_by', name: 'generated_by' },
                    { data: 'status', name: 'status'},
                    { data: 'approved_on', name: 'approved_on'},
                    { data: 'approved_by', name: 'approved_by' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = salariesDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = salariesDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = salariesDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = salariesDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        search.hide();
                    }

                    const filters = layoutEnd.find('.salaries-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.salaries-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-salary');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-salary').show());
                    }
                }

            });

            $(document).on('change', '.salaries-filters select, .salaries-filters input', function () {
                $('select, input', '.salaries-filters').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        salariesDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        salariesDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                salariesDataTable.draw();
            });

            // Reinitialize tooltips after DataTable redraw
            salariesDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');

            });

            var addEditSalaryFormModal = document.getElementById('addEditSalaryFormModal')
            addEditSalaryFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditSalaryFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');

                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const name = button.getAttribute('data-bs-name');
                const region_id = button.getAttribute('data-bs-region_id');


                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputName = $thisModel.querySelector('input[name="name"]');
                const modalBodyInputRegion = $thisModel.querySelector('select[name="region_id"]');


                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = name ?? "";
                modalBodyInputRegion.value = region_id ?? "";

                $(modalBodyInputRegion).trigger('change');

                // Enable submit button
                submitButton.disabled = false;

            });





            const modalSalaryForm = addEditSalaryFormModal.querySelector('form');
            modalSalaryForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                const data = $($thisForm).serializeArray();

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            salariesDataTable.ajax.reload();
                            hideBootstrapModel(parentModel, 'hide');
                            submitButton.disabled = false;
                            $thisForm.reset();
                            $thisForm.classList.remove('was-validated');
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
