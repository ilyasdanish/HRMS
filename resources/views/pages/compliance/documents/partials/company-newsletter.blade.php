
@can( 'newsletter-create' )
    <a class="btn btn-primary text-white btn-sm create-nd-document"
       data-bs-toggle="modal"
       data-bs-target="#addEditNewsletterFormModal"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region=""
       data-bs-type="company-newsletter"
       data-bs-attachments=""
       href="{{ route('document.create', ['company-newsletter']) }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Upload newsletter
    </a>
@endcan
<div class="nd-filters d-flex align-items-center"  style="display: none;">
    <label for="filter_by_status_newsletter" class="form-label mb-0 pb-0 me-2">Filter by </label>
    <select id="filter_by_status_newsletter" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="4">
        <option value="">Status</option>
        @foreach( $documentStatuses as $key => $status )
            @if($key== 2) @continue @endif
            <option value="{{ $status[1] }}"> {{ $status[1] }} </option>
        @endforeach
    </select>
</div>

<button id="archiveNdButton" class="btn btn-primary-soft btn-sm ms-3" style="display: none;"><i class="fa fa-fa-archive"></i> Archives</button>
<table id="ndDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Name</th>
        <th>Last update</th>
        <th>Updated By</th>
        <th>Attachments?</th>
        <th>Status</th>
        <th width="170px" class="text-center">Action</th>
    </tr>
    </thead>
</table>

<div class="modal fade" id="addEditNewsletterFormModal" tabindex="-1" aria-labelledby="addEditNewsletterFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('document.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                <input name="status" value="0" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditNewsletterFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.compliance.documents.partials.form', ['formActionType' => 'company-newsletter', 'routeSave' => route('document.save.data'), 'routeDeleteAttachment' => route('attachment.destroy', ['attachment_id']) ])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" data-status= "0" class="btn btn-outline-primary ">Save as draft</button>
                    <button type="submit" data-status= "1" class="btn btn-primary text-white">Publish</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            let showNdArchived = false;
            const dataTableNdEl = $('#ndDataTable');
            const dataTableNd = dataTableNdEl.DataTable({
                processing: true,
                paging: true,
                info: true,
                ordering: true,
                serverSide: true,
                language: {
                    searchBuilder: {
                        title: false,
                        add: 'Filter +',
                    },
                    entries: {
                        _: 'newsletters',
                        1: 'newsletter'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Company Newsletter'
                        }
                    },
                },

                ajax: function (data, callback, settings) {
                    data.archived = showNdArchived ? 1 : 0;
                    setTimeout(function () {
                        $.ajax({
                            url: '{{ route('document.data', ['company-newsletter']) }}',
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
                    { data: 'last_update', name: 'last_update'},
                    { data: 'user', name: 'user' },
                    { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
                    { data: 'status', name: 'status'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],

                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableNdEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableNdEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableNdEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = dataTableNdEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                    const searchEl = layoutEnd.find('.dt-search');
                    if(searchEl.length) searchEl.hide();
                    const filters = layoutEnd.find('.nd-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.nd-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveNdButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveNdButton').show());
                    }

                    const createButton = layoutEnd.find('.create-nd-document');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-nd-document').show());
                    }
                },

            });



            $('#archiveNdButton').on('click', function () {
                showNdArchived = !showNdArchived; // Toggle filter
                dataTableNd.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showNdArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            // Reinitialize tooltips after DataTable redraw
            dataTableNd.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });

            $(document).on('change', '.nd-filters select', function () {
                $('.nd-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        dataTableNd.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        dataTableNd.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                dataTableNd.draw();
            });

            var addEditNewsletterFormModal = document.getElementById('addEditNewsletterFormModal')
            var submitButton = addEditNewsletterFormModal.querySelector('button[type="submit"], input[type="submit"]');
            const submitButtons = addEditNewsletterFormModal.querySelectorAll('button[type="submit"], input[type="submit"]');
            addEditNewsletterFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditNewsletterFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const name = button.getAttribute('data-bs-name');
                let type = button.getAttribute('data-bs-type');
                let reg = button.getAttribute('data-bs-region');
                const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments
                const backgrounds = button.getAttribute('data-bs-backgrounds'); // JSON-encoded attachments


                // Select modal elements
                const modalBodyInputId = addEditNewsletterFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputName = addEditNewsletterFormModal.querySelector('input[name="name"]');
                const modalBodyInputType = addEditNewsletterFormModal.querySelector('input[name="type"]');
                const modalBodyInputRegion = addEditNewsletterFormModal.querySelector('select[name="region_id[]"]');
                const modalBodyInputStatus = addEditNewsletterFormModal.querySelector('input[name="status"]');
                const modalBodyInputAttachments = addEditNewsletterFormModal.querySelector('input[name="attachments[]"]');
                const modalBodyInputBackgroundImage = addEditNewsletterFormModal.querySelector('input[name="background_image"]');
                const modalBodyFilesDiv = addEditNewsletterFormModal.querySelector('.files');
                const modalBodyBackgroundFilesDiv = addEditNewsletterFormModal.querySelector('.background_files');


                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputName.value = name ?? "";
                modalBodyInputType.value = type ?? "";
                reg = reg ? reg.split(',') : 0;
                //modalBodyInputDate.value = pDate ?? "";
                modalBodyInputAttachments.value = null;
                modalBodyInputBackgroundImage.value = null;

                if(row_id){
                    modalBodyInputAttachments.required = false;
                    modalBodyInputBackgroundImage.required = false;
                }

                // Trigger change events for select2
                $(modalBodyInputRegion).val(reg).trigger('change');

                // Enable submit button
                submitButton.disabled = false;
                submitButtons.forEach(button => {
                    button.addEventListener("click", function () {
                        modalBodyInputStatus.value = this.getAttribute('data-status');
                    });
                });

                const fileTypes = {!! json_encode($fileTypes) !!};
                // Handle file attachments
                modalBodyFilesDiv.innerHTML = ""; // Clear previous files
                if (attachments) {
                    try {
                        const files = JSON.parse(attachments); // Parse JSON string
                        // Define a mapping of file extensions to Font Awesome icons
                        // Define a mapping of file extensions to Font Awesome icons and Bootstrap alert colors
                        files.forEach((file, index) => {
                            const fileUrl = `${file.secure_url}`; // Adjust if your file storage path is different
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
                                    <button type="button" class="btn-close remove-file" data-bs-url="{{ route('attachment.destroy', ['attachment_id']) }}"  data-bs-id="${fileId}" aria-label="Close"></button>
                                </div>
                            `;

                            modalBodyFilesDiv.appendChild(fileItem);
                        });


                    } catch (error) {
                        console.error("Error parsing attachments:", error);
                    }
                }

                // Handle file attachments
                modalBodyBackgroundFilesDiv.innerHTML = ""; // Clear previous files
                if (backgrounds) {
                    try {
                        const files = JSON.parse(backgrounds); // Parse JSON string
                        // Define a mapping of file extensions to Font Awesome icons
                        // Define a mapping of file extensions to Font Awesome icons and Bootstrap alert colors
                        files.forEach((file, index) => {
                            const fileUrl = `${file.secure_url}`; // Adjust if your file storage path is different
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
                                    <button type="button" class="btn-close remove-file" data-bs-url="{{ route('attachment.destroy', ['attachment_id']) }}" data-bs-id="${fileId}" aria-label="Close"></button>
                                </div>
                            `;

                            modalBodyBackgroundFilesDiv.appendChild(fileItem);
                        });


                    } catch (error) {
                        console.error("Error parsing attachments:", error);
                    }
                }


            });




            var modalNewsletterForm = addEditNewsletterFormModal.querySelector('form');

            modalNewsletterForm.addEventListener('submit', function (e) {
                e.preventDefault();


                submitButton.disabled = true;
                $('html').addClass('loader');
                var url = modalNewsletterForm.getAttribute('action');
                // Create a FormData object
                var formData = new FormData(modalNewsletterForm);


                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            if(dataTableNd)
                                dataTableNd.ajax.reload();

                            hideBootstrapModel(addEditNewsletterFormModal, 'hide');
                            submitButton.disabled = false;
                            modalNewsletterForm.reset();
                            modalNewsletterForm.classList.remove('was-validated');
                        } else {
                            showToast(response.message, 'error');
                            submitButton.disabled = false;
                        }
                    })
                    .fail((jqXHR, textStatus, errorThrown) => {
                        $('html').removeClass('loader');
                        handleAjaxError(jqXHR, textStatus, errorThrown); // Your custom error handler
                        // Optionally re-enable or keep disabled
                        submitButton.disabled = false;
                    });
            }); // form closed


        });
    });
</script>


