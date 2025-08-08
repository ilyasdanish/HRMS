@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal text-muted mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-company-values-tab" data-bs-toggle="tab" data-bs-target="#company-values" type="button" role="tab" aria-controls="nav-company-values" aria-selected="true">Company Values</button>
            <button class="nav-link" id="nav-survey-tab" data-bs-toggle="tab" data-bs-target="#survey" type="button" role="tab" aria-controls="nav-survey" aria-selected="false">Company Survey</button>
            <button class="nav-link" id="nav-newsletter-tab" data-bs-toggle="tab" data-bs-target="#newsletter" type="button" role="tab" aria-controls="nav-newsletter" aria-selected="false">Company Newsletter</button>
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        <div class="tab-pane fade show active" id="company-values" role="tabpanel" aria-labelledby="nav-company-values-tab">
            @include('pages.engagement.partials.company-values')
        </div>
        <div class="tab-pane fade" id="survey" role="tabpanel" aria-labelledby="nav-survey-tab">
            @include('pages.engagement.partials.survey')
        </div>
        <div class="tab-pane fade" id="newsletter" role="tabpanel" aria-labelledby="nav-newsletter-tab">
            @include('pages.engagement.partials.company-newsletter')
        </div>
    </div>

@endsection
@section('custom-scripts-head')
    <!-- formBuilder -->
    <link type="text/css" rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css" />

@endsection
@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                const itemPerPage = 10;
                // Initialize DataTable
                const dataTableEl = $('#companyValuesDataTable');
                const dataTable = dataTableEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Company Values'
                            }
                        },
                    },
                    ajax: function (data, callback, settings) {

                        setTimeout(function () {
                            $.ajax({
                                url: '{{ route('company.values.data') }}',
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
                        { data: 'user', name: 'user'},
                        { data: 'attachments', name: 'attachments', orderable: false, className: 'text-center'},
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
                        const createCompanyValueButton = layoutEnd.find('.create-company-values');
                        if (createCompanyValueButton.length === 0) {
                            $(layoutEnd).append($('.create-company-values').show());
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
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');
                });



                var addEditFormModal = document.getElementById('addEditFormModal')
                var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
                addEditFormModal.addEventListener('hidden.bs.modal', function () {
                    $(this).attr('aria-hidden', 'true');
                });
                addEditFormModal.addEventListener('show.bs.modal', function (event) {
                    $(this).removeAttr('aria-hidden');
                    const button = event.relatedTarget;

                    // Extract info from data attributes
                    const row_id = button.getAttribute('data-bs-row-id');
                    const name = button.getAttribute('data-bs-name');
                    const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments


                    // Select modal elements
                    const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                    const modalBodyInputName = addEditFormModal.querySelector('input[name="name"]');
                    const modalBodyInputAttachments = addEditFormModal.querySelector('input[name="attachments[]"]');
                    const modalBodyFilesDiv = addEditFormModal.querySelector('.files');


                    // Set input values
                    if(modalBodyInputId)
                        modalBodyInputId.value = row_id ?? "";
                    if(modalBodyInputName)
                        modalBodyInputName.value = name ?? "";
                    // Enable submit button
                    submitButton.disabled = false;

                    // Handle file attachments
                    modalBodyFilesDiv.innerHTML = ""; // Clear previous files
                    if (attachments) {
                        try {
                            const files = JSON.parse(attachments); // Parse JSON string
                            // Define a mapping of file extensions to Font Awesome icons
                            // Define a mapping of file extensions to Font Awesome icons and Bootstrap alert colors
                            const fileTypes = {!! json_encode($fileTypes) !!};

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
                                        <a class="btn-close remove-file" data-bs-url="{{route('company.values.attachment.destroy', ['attachment_id'])}}" data-bs-id="${fileId}" aria-label="Close"></a>
                                    </div>
                                `;

                                modalBodyFilesDiv.appendChild(fileItem);
                            });


                        } catch (error) {
                            console.error("Error parsing attachments:", error);
                        }
                    }



                });

                // Event delegation for removing files
                $(document).on("click", '.remove-file', function (event) {
                    if (event.target.classList.contains("remove-file")) {
                        const fileItem = event.target.closest(".file-item");
                        const fileId = event.target.getAttribute("data-bs-id");
                        let url = event.target.getAttribute("data-bs-url");

                        // Remove the file from the UI
                        fileItem.remove();
                        url = url.replace('attachment_id', fileId);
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
                            .fail(handleAjaxError);
                    }
                });

                var modalForm = addEditFormModal.querySelector('form');

                modalForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    console.log('Form submitted');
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
                                dataTable.ajax.reload();
                                hideBootstrapModel(addEditFormModal, 'hide');
                                modalForm.reset();
                                modalForm.classList.remove('was-validated');
                            } else {
                                showToast(response.message, 'error');
                            }

                        })
                        .fail((xhr, status, error) => {
                            handleAjaxError(xhr, status, error);
                            submitButton.disabled = false; // ✅ Also re-enable on failure
                        });
                }); // form closed
            });
        });
    </script>

    <script>
        function loadScript(src) {
            return new Promise(function(resolve, reject) {
                const script = document.createElement('script');
                script.src = src;
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        window.addEventListener('load', async function () {
            const $ = window.jQuery;

            try {
                await loadScript('https://code.jquery.com/ui/1.13.2/jquery-ui.min.js');
                await loadScript('https://formbuilder.online/assets/js/form-builder.min.js');
            } catch (err) {
                console.error('❌ Failed to load formBuilder scripts', err);
                return;
            }

            jQuery(document).ready(function ($) {

                var $fbSections = $(document.getElementById("form-builder-Sections")); // tabs
                var fbEditor = document.getElementById('form-builder-Sections');

                var options = {
                    replaceFields: [
                        {
                            type: "checkbox-group",
                            label: "Multiple Choices",
                            icon: "☑"
                        },
                        {
                            type: "radio-group",
                            label: "Single Choice",
                        }
                    ],
                    disabledActionButtons: ['data', 'save'],
                    disableFields: ['autocomplete', 'button', 'hidden', 'number'],
                    disabledAttrs: [
                        'access',
                        'className',
                        'description',
                        'inline',
                        'name',
                        'rows',
                        'step',
                        'style',
                        'toggle'
                    ],
                    disabledSubtypes: {
                        text: ['password'],
                        textarea: ['tinymce', 'quill'],
                        date: ['datetime-local']
                    },
                    fields: [
                        {
                            type: 'radio-group',
                            label: 'Yes/No',
                            className: '',
                            values: [
                                {
                                    label: 'Yes',
                                    value: 'Yes',
                                    selected: false
                                },
                                {
                                    label: 'No',
                                    value: 'No',
                                    selected: false
                                }
                            ]
                        },

                    ],
                    // subtypes: {
                    //     text: ['dob', 'currency']
                    // },
                    i18n: {
                        override: {
                            'en-US': {
                                label: 'Question',
                            }
                        }
                    },
                };


                var formBuilder = $(fbEditor).formBuilder(options);

                $fbSections.tabs();

                $(document).on("click", '.btn-complete', function () {
                    document.getElementById("form_data").value = formBuilder.actions.getData('json', true);
                    document.getElementById("survey_status").value = $(this).data('status');
                });

                const itemPerPage = 10;
                let showSurveyArchived = false; // default: don't show archived
                // Initialize DataTable
                const dataTableElSurvey = $('#companySurveyDataTable');

                const dataTableSurvey = dataTableElSurvey.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    ajax: function (data, callback, settings) {
                        data.archived = showSurveyArchived ? 1 : 0;
                        setTimeout(function () {
                            $.ajax({
                                url: '{{ route('survey.data') }}',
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
                    layout: {
                        topStart: {
                            div: {
                                className: 'h3 fs-16 mb-0',
                                text: 'Company Survey'
                            }
                        },
                    },
                    columns: [
                        { data: 'title', name: 'title'},
                        { data: 'user', name: 'user'},
                        { data: 'repeat_period', name: 'repeat_period'},
                        { data: 'initial_sent_out_date', name: 'initial_sent_out_date'},
                        { data: 'visibility_days', name: 'visibility_days'},
                        { data: 'submission_status', name: 'submission_status', className: 'text-center' },
                        { data: 'status', name: 'status'},
                        { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                    ],
                    drawCallback: function (settings) {
                        // Select pagination and info elements specifically for this DataTable instance
                        const dtPagination = dataTableElSurvey.closest('.dt-container').find('.dt-paging');
                        const dtInfo = dataTableElSurvey.closest('.dt-container').find('.dt-info');
                        const dtLength = dataTableElSurvey.closest('.dt-container').find('.dt-length');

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
                        const layoutEnd = dataTableElSurvey.closest('.dt-container').find('.dt-layout-end:eq(0)');

                        const archiveButton = layoutEnd.find('#archiveSurveyButton');
                        if (archiveButton.length === 0) {
                            $(layoutEnd).append($('#archiveSurveyButton').show());
                        }

                        const createCompanyValueButton = layoutEnd.find('.create-company-survey');
                        if (createCompanyValueButton.length === 0) {
                            $(layoutEnd).append($('.create-company-survey').show());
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
                dataTableSurvey.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');

                });

                $('#archiveSurveyButton').on('click', function () {
                    showSurveyArchived = !showSurveyArchived; // Toggle filter
                    dataTableSurvey.ajax.reload(); // Reload DataTable with new archived filter

                    // Optionally change the button label
                    $(this).html(!showSurveyArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
                });

                var addEditFormModalSurvey = document.getElementById('addEditFormModalSurvey')
                var submitButtonSurvey = addEditFormModalSurvey.querySelector('button[type="submit"], input[type="submit"]');
                addEditFormModalSurvey.addEventListener('hidden.bs.modal', function () {
                    $(this).attr('aria-hidden', 'true');
                });
                addEditFormModalSurvey.addEventListener('show.bs.modal', function (event) {
                    $(this).removeAttr('aria-hidden');
                    const button = event.relatedTarget;

                    // Extract info from data attributes
                    const row_id = button.getAttribute('data-bs-row-id');
                    const title = button.getAttribute('data-bs-title');
                    const start = button.getAttribute('data-bs-start');
                    const end = button.getAttribute('data-bs-end');
                    const sent_to_employee = button.getAttribute('data-bs-sent_to_employee');
                    const initial_sent_out_date = button.getAttribute('data-bs-initial_sent_out_date');
                    const repeat_period = button.getAttribute('data-bs-repeat_period');
                    const visibility_days = button.getAttribute('data-bs-visibility_days');
                    const template_id = button.getAttribute('data-bs-template-id');
                    const form_data = button.getAttribute('data-bs-form-data');


                    // Select modal elements
                    const modalBodyInputId = addEditFormModalSurvey.querySelector('input[name="row_id"]');
                    const modalBodyInputTitle = addEditFormModalSurvey.querySelector('input[name="title"]');
                    const modalBodyInputStart = addEditFormModalSurvey.querySelector('input[name="start"]');
                    const modalBodyInputEnd = addEditFormModalSurvey.querySelector('input[name="end"]');
                    const modalBodyInputSTE = addEditFormModalSurvey.querySelector('input[name="sent_to_employee"]');
                    const modalBodyInputISOD = addEditFormModalSurvey.querySelector('input[name="initial_sent_out_date"]');
                    const modalBodyInputRP = addEditFormModalSurvey.querySelector('select[name="repeat_period"]');
                    const modalBodyInputVD = addEditFormModalSurvey.querySelector('input[name="visibility_days"]');
                    const modalBodyInputTemplateId = addEditFormModalSurvey.querySelector('select[name="template_id"]');




                    // Set input values
                    modalBodyInputId.value = row_id ?? "";
                    modalBodyInputTitle.value = title ?? "";
                    modalBodyInputStart.value = start ?? "";
                    modalBodyInputEnd.value = end ?? "";

                    modalBodyInputISOD.value = initial_sent_out_date ?? "";
                    modalBodyInputRP.value = repeat_period ?? "";
                    modalBodyInputVD.value = visibility_days ?? "";
                    modalBodyInputTemplateId.value = template_id ?? "";

                    // Trigger change events for select2
                    $(modalBodyInputTemplateId).trigger('change');
                    $(modalBodyInputRP).trigger('change');

                    formBuilder.actions.setData(form_data)

                    if (sent_to_employee === '1') {
                        $(modalBodyInputSTE).prop('checked', true).change();
                        //toggleCheckbox(modalBodyInputStatus)
                    } else {
                        //toggleCheckbox(modalBodyInputStatus, 'off')
                        $(modalBodyInputSTE).prop('checked', false).change();
                    }



                    // Enable submit button
                    submitButtonSurvey.disabled = false;

                });




                var modalFormSurvey = addEditFormModalSurvey.querySelector('form');

                modalFormSurvey.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitButtonSurvey.disabled = true;
                    $('html').addClass('loader');
                    var url = modalFormSurvey.getAttribute('action');
                    // Create a FormData object
                    var formData = new FormData(modalFormSurvey);

                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(formData, method, url)
                        .done((response) => {
                            $('html').removeClass('loader');
                            if (response.success) {
                                showToast(response.message, 'success');
                                dataTableSurvey.ajax.reload();
                                hideBootstrapModel(addEditFormModalSurvey, 'hide');
                                submitButtonSurvey.disabled = false;
                                modalFormSurvey.reset();
                                modalFormSurvey.classList.remove('was-validated');
                            } else {
                                showToast(response.message, 'error');
                                submitButtonSurvey.disabled = false;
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
                            submitButtonSurvey.disabled = false;
                        });
                }); // form closed

                const $cardSections = $('.card-section');
                let totalSteps = $cardSections.length; // Change this to set number of steps
                let currentStep = 1;
                $cardSections.eq(currentStep - 1).show();


                // Initial setup
                updateButtons();
                renderSteps();

                // Function to update button visibility
                function updateButtons() {
                    //console.log(sectionLength);
                    $('.btn-complete').toggle(currentStep === totalSteps);
                    $('.btn-next').toggle(currentStep < totalSteps);
                    $('.btn-prev').toggle(currentStep > 1);
                }




                // Button event handlers
                $('.btn-next').on('click', function() {
                    if (currentStep <= totalSteps) {
                        currentStep++;
                        $cardSections.hide().eq(currentStep - 1).show();
                        updateButtons();
                        renderSteps();
                    }
                });

                $('.btn-prev').on('click', function() {
                    if (currentStep > 0) {
                        currentStep--;
                        $cardSections.hide().eq(currentStep - 1).show();
                        updateButtons();
                        renderSteps();
                    }
                });

                function renderSteps() {
                    const container = document.getElementById('steps-container');
                    container.innerHTML = '';

                    const progressBar = document.createElement('div');
                    progressBar.className = 'progress-bar';

                    const progressFill = document.createElement('div');
                    progressFill.className = 'progress-fill';

                    // Fix: each step gives equal percentage progress
                    const percentage = (currentStep / totalSteps) * 100;
                    progressFill.style.width = `${percentage}%`;

                    progressBar.appendChild(progressFill);
                    container.appendChild(progressBar);

                    for (let i = 0; i < totalSteps; i++) {
                        const step = document.createElement('div');
                        step.className = 'step' + (i < currentStep ? ' active' : '');
                        const circle = document.createElement('div');
                        circle.className = 'circle';
                        circle.textContent = i + 1;
                        step.appendChild(circle);
                        container.appendChild(step);
                    }
                }




            }); // Ready closed
        });
    </script>
@endsection
