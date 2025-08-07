@can( 'payroll-items-create'  )
    <a class="btn btn-primary btn-sm create-item" data-bs-toggle="modal" data-bs-target="#addEditItemsFormModal"
       data-bs-row-id=""
       data-bs-month=""
       data-bs-type=""
       data-bs-reason=""
       data-bs-amount=""
       data-bs-employee=""
       data-bs-attachments=""
       href="{{ e($routeCreate) }}"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
    </a>
@endcan

{{--<div class="items-filters d-flex align-items-center"  style="display: none;">--}}
{{--    <label for="filter_by_items_status" class="form-label mb-0 pb-0 me-2">Filter by </label>--}}
{{--    <select id="filter_by_items_status" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="4">--}}
{{--        <option value="">Status</option>--}}
{{--        @foreach( $documentStatuses as $key => $status )--}}
{{--            @if($key== 2) @continue @endif--}}
{{--            <option value="{{ $status[1] }}"> {{ $status[1] }} </option>--}}
{{--        @endforeach--}}
{{--    </select>--}}
{{--</div>--}}

<button id="archiveItemsButton" class="btn btn-primary-soft btn-sm ms-3" style="display: none;"><i class="fa fa-fa-archive"></i> Archives</button>

<table id="itemsDataTable" class="table table-hover table-bordered  align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Employee</th>
        <th>Type</th>
        <th>Amount</th>
        <th>Includes In</th>
        <th>Created By</th>
        <th>Status</th>
        <th>Attachments?</th>
        <th width="170px" class="text-center">Action</th>
    </tr>
    </thead>
</table>

<div class="modal fade" id="addEditItemsFormModal" tabindex="-1" aria-labelledby="addEditItemsFormModalLabel" aria-hidden="true">
    <form method="POST" action="{{ route('payroll.items.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditItemsFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.payroll.items.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            const fileTypes = {!! json_encode($fileTypes) !!};
            // Initialize DataTable
            let showItemsArchived = false; // default: don't show archived
            const itemsDataTableEl = $('#itemsDataTable');
            const itemsDataTable = itemsDataTableEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                order: [[3, 'desc']], // 👈 0 = first column, 'desc' = descending
                language: {
                    searchBuilder: {
                        title: false,
                        add: 'Filter +',
                    },
                    entries: {
                        _: 'items',
                        1: 'item'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Payroll Items'
                        }
                    },
                },
                ajax: function (data, callback, settings) {
                    // Add custom filters directly to the data object
                    data.archived = showItemsArchived ? 1 : 0;

                    // Delay actual request by 1 second
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('payroll.items.data') }}',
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
                    { data: 'type', name: 'type'},
                    { data: 'amount', name: 'amount' },
                    { data: 'applied_month', name: 'applied_month' },
                    { data: 'created_by', name: 'created_by'},
                    { data: 'status', name: 'status'},
                    { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = itemsDataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = itemsDataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = itemsDataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = itemsDataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');

                    // Hide search
                    const search = layoutEnd.find('.dt-search');
                    if (search.length) {
                        //search.hide();
                    }

                    const filters = layoutEnd.find('.items-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.items-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveItemsButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveItemsButton').show());
                    }

                    const createButton = layoutEnd.find('.create-item');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-item').show());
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

            $('#archiveItemsButton').on('click', function () {
                showItemsArchived = !showItemsArchived; // Toggle filter
                itemsDataTable.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showItemsArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            $(document).on('change', '.items-filters select, .items-filters input', function () {
                $('select, input', '.items-filters').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    //console.log(selectedValues);

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        itemsDataTable.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        itemsDataTable.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                itemsDataTable.draw();
            });

            // Reinitialize tooltips after DataTable redraw
            itemsDataTable.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
                // itemsDataTable.columns().every(function() {
                //
                //     var column = this;
                //     var allEmpty = column
                //         .data()
                //         .toArray()
                //         .every(function(value) {
                //             return value === null || value === "" || value === undefined;
                //         });
                //
                //     if (allEmpty) {
                //         column.visible(false);
                //     }else{
                //         column.visible(true);
                //     }
                // });
            });



            var addEditItemsFormModal = document.getElementById('addEditItemsFormModal')

            addEditItemsFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditItemsFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const $thisModel = event.target;
                const submitButton = $thisModel.querySelector('button[type="submit"], input[type="submit"]');

                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const month = button.getAttribute('data-bs-month');
                let employee = button.getAttribute('data-bs-employee');
                let type = button.getAttribute('data-bs-type');
                let reason = button.getAttribute('data-bs-reason');
                let amount = button.getAttribute('data-bs-amount');
                const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments




                // Select modal elements
                const modalBodyInputId = $thisModel.querySelector('input[name="row_id"]');
                const modalBodyInputAmount = $thisModel.querySelector('input[name="amount"]');
                const modalBodyInputMonth = $thisModel.querySelector('input[name="month"]');
                const modalBodyInputReason = $thisModel.querySelector('input[name="reason"]');
                const modalBodyInputEmployee = $thisModel.querySelector('select[name="employee_id"]');
                const modalBodyInputType = $thisModel.querySelector('select[name="type"]');
                const modalBodyInputAttachments = $thisModel.querySelector('input[name="attachments[]"]');
                const modalBodyFilesDiv = $thisModel.querySelector('.files');


                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputMonth.value = month ?? "";
                modalBodyInputAmount.value = amount ?? "";
                modalBodyInputReason.value = reason ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputType.value = type ?? "";
                //modalBodyInputDate.value = pDate ?? "";
                modalBodyInputAttachments.value = null;

                // Trigger change events for select2
                $(modalBodyInputEmployee).trigger('change');
                $(modalBodyInputType).trigger('change');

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

                // Event delegation for removing files
                $(document).on("click", '.remove-file', function (event) {
                    if (event.target.classList.contains("remove-file")) {
                        const fileItem = event.target.closest(".file-item");
                        const fileId = event.target.getAttribute("data-bs-id");

                        // Remove the file from the UI
                        fileItem.remove();
                        const url = '{{ $routeDeleteAttachment }}'.replace('attachment_id', fileId);
                        var method = 'DELETE';
                        var formData = [];
                        ajaxCall(formData, method, url)
                            .done((response) => {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                    itemsDataTable.ajax.reload();
                                } else {
                                    showToast(response.message, 'error');
                                }
                            })
                            .fail((xhr, status, error) => {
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
                            });
                    }
                });

            });




            var modalItemsForm = addEditItemsFormModal.querySelector('form');

            modalItemsForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const $thisForm = this;
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                $('html').addClass('loader');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                var formData = new FormData($thisForm);

                const method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            itemsDataTable.ajax.reload();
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
