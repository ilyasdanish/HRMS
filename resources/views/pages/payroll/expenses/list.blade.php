@canany( ['expenses-create', 'expenses-create-other'] )
    <a class="btn btn-primary btn-sm text-white create-expense"
       data-bs-toggle="modal" data-bs-target="#addEditExpenseFormModal"
       data-bs-row-id=""
       data-bs-date=""
       data-bs-amount=""
       data-bs-payment_mode=""
       data-bs-details=""
       data-bs-category=""
       data-bs-attachments=""
       data-bs-employee="{{ !(($isAdmin === true || auth()->user()->can('expenses-list-other') === true)) ? $currentEmployee->id : '' }}"
       href="{{ route('expenses.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-plus-circle"></i> Add
    </a>
@endcan

<div class="expenses-filters d-flex align-items-center" style="display: none; gap:10px;">
    <label class="form-label mb-0 pb-0">Filter by </label>
    @if( $expenseStatuses)
        <select id="filter_by_status_expense" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="5">
            <option value="" selected>Status</option>
            @foreach( $expenseStatuses as $key => $value )
                <option value="{{ $value[1] }}"> {{ $value[1] }} </option>
            @endforeach
        </select>
    @endif
</div>
@can( 'expenses-archive' )
    <button id="archiveExpensesButton" class="btn btn-primary-soft btn-sm ms-3" style="display: none;"><i class="fa fa-fa-archive"></i> Archives</button>
@endcan

<table id="expensesDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
        <tr>
            <th>Employee</th>
            <th>Expense Date</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Payment Mode</th>
            <th>Status</th>
            <th>Attachments?</th>
            <th width="200px" class="text-center">Action</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="addEditExpenseFormModal" tabindex="-1" aria-labelledby="addEditExpenseFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('expenses.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                <input name="row_id" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditExpenseFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.payroll.expenses.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk me-2"></i> Submit</button>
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
            const expensesDataTableEl = $('#expensesDataTable');
            const fileTypes = {!! json_encode($fileTypes) !!};
            let showExpensesArchived = false; // default: don't show archived
            const expensesDataTable = expensesDataTableEl.DataTable({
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
                        _: 'expenses',
                        1: 'expense'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Manage Expenses'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Add custom filters directly to the data object
                    data.archived = showExpensesArchived ? 1 : 0;

                    // Delay actual request by 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('expenses.data') }}',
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
                    { data: 'employee', name: 'employee'},
                    { data: 'date', name: 'date'},
                    { data: 'category', name: 'category' },
                    { data: 'amount', name: 'amount' },
                    { data: 'payment_mode', name: 'payment_mode' },
                    { data: 'status', name: 'status'},
                    { data: 'attachments', name: 'attachments', orderable: false, searchable: false, className: 'text-center'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = expensesDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = expensesDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = expensesDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = expensesDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        search.hide();
                    }

                    const filters = layoutEnd.find('.expenses-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.expenses-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveExpensesButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveExpensesButton').show());
                    }

                    const createButton = layoutEnd.find('.create-expense');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-expense').show());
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

            $('#archiveExpensesButton').on('click', function () {
                showExpensesArchived = !showExpensesArchived; // Toggle filter
                expensesDataTable.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showExpensesArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            $(document).on('change', '.expenses-filters select, .expenses-filters input', function () {
                $('select, input', '.expenses-filters').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        expensesDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        expensesDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                expensesDataTable.draw();
            });

            // Reinitialize tooltips after DataTable redraw
            expensesDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');

            });

            var addEditExpenseFormModal = document.getElementById('addEditExpenseFormModal')
            addEditExpenseFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditExpenseFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');

                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const employee = button.getAttribute('data-bs-employee');
                const amount = button.getAttribute('data-bs-amount');
                const details = button.getAttribute('data-bs-details');
                const payment_mode = button.getAttribute('data-bs-payment_mode');
                const category = button.getAttribute('data-bs-category');
                const date = button.getAttribute('data-bs-date');
                const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments


                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputAmount = $thisModel.querySelector('input[name="amount"]');
                const modalBodyInputDetails = $thisModel.querySelector('input[name="details"]');
                const modalBodyInputMode = $thisModel.querySelector('input[name="payment_mode"]');
                const modalBodyInputDate = $thisModel.querySelector('input[name="date"]');
                const modalBodyInputEmployee = $thisModel.querySelector('select[name="employee_id"]');
                const modalBodyInputCategory = $thisModel.querySelector('select[name="category_id"]');
                const modalBodyInputAttachments = $thisModel.querySelector('input[name="attachments[]"]');
                const modalBodyFilesDiv = $thisModel.querySelector('.files');

                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputAmount.value = amount ?? "";
                modalBodyInputDetails.value = details ?? "";
                modalBodyInputMode.value = payment_mode ?? "";
                modalBodyInputDate.value = date ?? "";
                modalBodyInputCategory.value = category ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputAttachments.value = null;

                $(modalBodyInputCategory).trigger('change');
                $(modalBodyInputEmployee).trigger('change');

                // Enable submit button
                submitButton.disabled = false;

                // Handle file attachments
                modalBodyFilesDiv.innerHTML = ""; // Clear previous files
                if (attachments) {
                    try {
                        const files = JSON.parse(attachments); // Parse JSON string
                        // Define a mapping of file extensions to Font Awesome icons
                        // Define a mapping of file extensions to Font Awesome icons and Bootstrap alert colors

                        files.forEach((file, index) => {
                            const fileUrl = `${file.path}`; // Adjust if your file storage path is different
                            const fileName = file.filename;
                            const fileId = file.id;
                            const fileType = file.filetype.toLowerCase(); // Convert to lowercase for consistency

                            // Get the Font Awesome icon and alert color based on the file extension
                            const fileData = fileTypes[fileType] || fileTypes['default'];

                            const fileItem = document.createElement("div");
                            fileItem.classList.add("file-item");
                            fileItem.innerHTML = `
                                <div class="alert ${fileData.color} alert-dismissible fade show mt-3" role="alert">
                                    <i class="fa fa-xl ${fileData.icon}"></i> <!-- Dynamic FontAwesome icon -->
                                    <a href="${fileUrl}" target="_blank">${fileName}</a>
                                    <a class="btn-close remove-file" data-bs-id="${fileId}" aria-label="Close"></a>
                                </div>
                            `;

                            modalBodyFilesDiv.appendChild(fileItem);
                        });


                    } catch (error) {
                        console.error("Error parsing attachments:", error);
                    }
                }

            });





            const modalExpenseForm = addEditExpenseFormModal.querySelector('form');
            modalExpenseForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                var formData = new FormData($thisForm);

                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            expensesDataTable.ajax.reload();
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
