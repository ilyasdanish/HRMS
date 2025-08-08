@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
            @can( 'document-onboarding-list' )
                <button class="nav-link" id="nav-onboarding-tab" data-bs-toggle="tab" data-bs-target="#onboarding" type="button" role="tab" aria-controls="nav-onboarding" aria-selected="true">Onboarding Documents</button>
            @endcan
            @can( 'document-list' )
                <button class="nav-link" id="nav-company-tab" data-bs-toggle="tab" data-bs-target="#company" type="button" role="tab" aria-controls="nav-company" aria-selected="true">Company Documents</button>
            @endcan
            @can( 'policy-list' )
                <button class="nav-link" id="nav-policy-tab" data-bs-toggle="tab" data-bs-target="#policy" type="button" role="tab" aria-controls="nav-policy" aria-selected="true">SOPs/Policies</button>
            @endcan
            @can( 'safety-incident-list' )
                <button class="nav-link" id="nav-safety-incidents-tab" data-bs-toggle="tab" data-bs-target="#safety-incidents" type="button" role="tab" aria-controls="nav-safety-incidents" aria-selected="true">Safety Incidents</button>
            @endcan
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        @can( 'document-onboarding-list' )
            <div class="tab-pane fade" id="onboarding" role="tabpanel" aria-labelledby="nav-onboarding-tab">
                @include('pages.compliance.documents.partials.onboarding')
            </div>
        @endcan
        @can( 'document-list' )
            <div class="tab-pane fade" id="company" role="tabpanel" aria-labelledby="nav-company-tab">
                @include('pages.compliance.documents.partials.company')
            </div>
        @endcan
        @can( 'policy-list' )
            <div class="tab-pane fade" id="policy" role="tabpanel" aria-labelledby="nav-policy-tab">
                @include('pages.compliance.policy.partials.list')
            </div>
        @endcan
        @can( 'safety-incident-list' )
            <div class="tab-pane fade " id="safety-incidents" role="tabpanel" aria-labelledby="nav-safety-incidents-tab">
                @include('pages.compliance.safety-incidents.partials.list')
            </div>
        @endcan

    </div>

    <div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('document.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                    <input name="status" value="0" type="hidden">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        @include('pages.compliance.documents.partials.form', ['routeSave' => route('document.save.data'), 'routeDeleteAttachment' => route('attachment.destroy', ['attachment_id']) ])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" data-status= "0" class="btn btn-outline-primary btn-complete">Save as draft</button>
                        <button type="submit" data-status= "1" class="btn btn-primary text-white btn-complete">Publish</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection

@section('custom-scripts-tail')
<script>

    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            const itemPerPage = 10;
            // Initialize DataTable
            const dataTableEl = $('#obDataTable');
            const fileTypes = {!! json_encode($fileTypes) !!};
            let showObArchived = false; // default: don't show archived
            const dataTable = dataTableEl.DataTable({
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
                        _: 'documents',
                        1: 'document'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Onboarding Documents'
                        }
                    },
                },
                ajax: {
                    url: '{{ route('document.data', ['onboarding-document']) }}',
                    data: function (d) {
                        d.archived = showObArchived ? 1 : 0;
                    }
                },
                columns: [
                    { data: 'name', name: 'name'},
                    { data: 'last_update', name: 'last_update'},
                    { data: 'user', name: 'user' },
                    { data: 'region', name: 'region'},
                    { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
                    { data: 'status', name: 'status'},
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],

                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = dataTableEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                    const searchEl = layoutEnd.find('.dt-search');
                    if(searchEl.length) searchEl.hide();
                    const filters = layoutEnd.find('.ob-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.ob-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveObButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveObButton').show());
                    }

                    const createButton = layoutEnd.find('.create-ob-document');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-ob-document').show());
                    }
                },

            });

            $('#archiveObButton').on('click', function () {
                showObArchived = !showObArchived; // Toggle filter
                dataTable.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showObArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            $(document).on('change', '.ob-filters select', function () {
                $('.ob-filters select').each(function () {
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





            let showCdArchived = false;
            const dataTableCdEl = $('#cdDataTable');
            const dataTableCd = dataTableCdEl.DataTable({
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
                        _: 'documents',
                        1: 'document'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Company Documents'
                        }
                    },
                },
                ajax: {
                    url: '{{ route('document.data', ['company-document']) }}',
                    data: function (d) {
                        d.archived = showCdArchived ? 1 : 0;
                    }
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
                    const dtPagination = dataTableCdEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableCdEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableCdEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = dataTableCdEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                    const searchEl = layoutEnd.find('.dt-search');
                    if(searchEl.length) searchEl.hide();
                    const filters = layoutEnd.find('.cd-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.cd-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveCdButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveCdButton').show());
                    }

                    const createButton = layoutEnd.find('.create-cd-document');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-cd-document').show());
                    }
                },

            });



            $('#archiveCdButton').on('click', function () {
                showCdArchived = !showCdArchived; // Toggle filter
                dataTableCd.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showCdArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            // Reinitialize tooltips after DataTable redraw
            dataTableCd.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });

            $(document).on('change', '.cd-filters select', function () {
                $('.cd-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        dataTableCd.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        dataTableCd.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                dataTableCd.draw();
            });




            var addEditFormModal = document.getElementById('addEditFormModal')
            var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
            const submitButtons = addEditFormModal.querySelectorAll('button[type="submit"], input[type="submit"]');
            addEditFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditFormModal.addEventListener('show.bs.modal', function (event) {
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
                const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                const modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                const modalBodyInputType = addEditFormModal.querySelector('input[name="type"]');
                const modalBodyInputRegion = addEditFormModal.querySelector('select[name="region_id[]"]');
                const modalBodyInputStatus = addEditFormModal.querySelector('input[name="status"]');
                const modalBodyInputAttachments = addEditFormModal.querySelector('input[name="attachments[]"]');
                const modalBodyInputBackgroundImage = addEditFormModal.querySelector('input[name="background_image"]');
                const modalBodyFilesDiv = addEditFormModal.querySelector('.files');
                const modalBodyBackgroundFilesDiv = addEditFormModal.querySelector('.background_files');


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
                                    <button type="button" class="btn-close remove-file" data-bs-id="${fileId}" aria-label="Close"></button>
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
                                    <button type="button" class="btn-close remove-file" data-bs-id="${fileId}" aria-label="Close"></button>
                                </div>
                            `;

                            modalBodyBackgroundFilesDiv.appendChild(fileItem);
                        });


                    } catch (error) {
                        console.error("Error parsing attachments:", error);
                    }
                }


            });




            var modalForm = addEditFormModal.querySelector('form');

            modalForm.addEventListener('submit', function (e) {
                e.preventDefault();


                submitButton.disabled = true;
                $('html').addClass('loader');
                var url = modalForm.getAttribute('action');
                // Create a FormData object
                var formData = new FormData(modalForm);


                var method = 'POST';

                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            if(dataTableCd)
                                dataTableCd.ajax.reload();

                            if(dataTable)
                                dataTable.ajax.reload();

                            hideBootstrapModel(addEditFormModal, 'hide');
                            submitButton.disabled = false;
                            modalForm.reset();
                            modalForm.classList.remove('was-validated');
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
                                dataTable.ajax.reload();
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
    });
</script>
@endsection
