@can( 'expense-category-create' )
    <a class="btn btn-primary btn-sm text-white create-expense-category"
       data-bs-toggle="modal" data-bs-target="#addEditFormExpenseCategoryModal"
       data-bs-row-id="" data-bs-name="" data-bs-region=""
       href="{{ route('expense.category.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add New
    </a>
@endcan
<table id="expenseCategoryDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>

        <th>Name</th>
        <th width="130px">Action</th>
    </tr>
        </thead>
</table>
<div class="modal fade" id="addEditFormExpenseCategoryModal" tabindex="-1" aria-labelledby="addEditFormExpenseCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('expense.category.save.data') }}" class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormExpenseCategoryModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('pages.expense-category.partials.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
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
            const expenseCategoryDataTableEl = $('#expenseCategoryDataTable');
            const expenseCategoryDataTable = expenseCategoryDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                language: {
                    entries: {
                        _: 'entries',
                        1: 'entry'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Expanse categories'
                        }
                    },
                },
                ajax: '{{ route('expense.category.data') }}',
                columns: [
                    { data: 'name', name: 'name'},
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = expenseCategoryDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = expenseCategoryDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = expenseCategoryDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = expenseCategoryDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    const filters = layoutEnd.find('.expense-category-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.expense-category-filters').show());
                    }

                    const createButton = layoutEnd.find('.create-expense-category');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-expense-category').show());
                    }
                },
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
            expenseCategoryDataTable.on('draw.dt', function () {
               toolTipReInitialize();
            });

            $(document).on('change', '.expense-category-filters select', function () {
                $('.expense-category-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        expenseCategoryDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        expenseCategoryDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                expenseCategoryDataTable.draw();
            });

            const addEditFormExpenseCategoryModal = document.getElementById('addEditFormExpenseCategoryModal');
            addEditFormExpenseCategoryModal.addEventListener('show.bs.modal', function (event) {
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');
                // Button that triggered the modal
                const button = event.relatedTarget;
                const row_id = button.getAttribute('data-bs-row-id');
                const name = button.getAttribute('data-bs-name');
                //let region = button.getAttribute('data-bs-region');

                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputName = $thisModel.querySelector('input[name="name"]');
                //const modalBodyInputRegion = $thisModel.querySelector('select[name="region_id[]"]');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = name ?? "";
                //region = region ? region.split(',') : 0;
                // Enable submit button
                submitButton.disabled = false;

                // Trigger change events for select2
                //$(modalBodyInputRegion).val(region).trigger('change');

            }); // Model closed
            const modalFormExpenseCategory = addEditFormExpenseCategoryModal.querySelector('form');
            modalFormExpenseCategory.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                const data = $($thisForm).serializeArray();

                // console.log(formDataArray);
                //
                // // Convert formDataArray to an object (if needed)
                // const data = {};
                // formDataArray.forEach(function (field) {
                //     data[field.name] = field.value;
                // });

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(data, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            expenseCategoryDataTable.ajax.reload();
                            select2Initialize();
                            hideBootstrapModel(parentModel, 'hide');
                            submitButton.disabled = false;
                            $thisForm.reset();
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
