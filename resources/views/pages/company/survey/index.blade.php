@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="nav-overview-tab">
            @can( $permissionCreate )
                <a class="btn btn-primary text-white btn-sm create-new"
                   data-bs-toggle="modal" data-bs-target="#addEditFormModalSurvey"
                   data-bs-row-id=""
                   data-bs-title=""
                   data-bs-template-id=""
                   data-bs-form-data=""
                   data-bs-start=""
                   data-bs-end=""
                   href="{{ $routeCreate }}"
                   style="display: none"
                >
                    <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
                </a>
            @endcan
                <button id="archiveSurveyButton" class="btn btn-secondary btn-sm ms-3" style="display: none;"><i class="fa fa-archive"></i> Archives</button>

                <table id="dataTable" class="table table-hover table-bordered  align-middle dataTable no-footer">
                <thead class="table-light">
                <tr>
                    <th>Survey's Name</th>
                    <th>Author</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>No, of Responses</th>
                    <th>Status</th>
                    <th width="120px" class="text-center">Action</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addEditFormModalSurvey" tabindex="-1" aria-labelledby="addEditFormModalLabelSurvey" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ e($routeSave) }}" enctype="multipart/form-data"  class="needs-validation">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEditFormModalLabelSurvey">Add/Edit Survey</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0">
                        @include('pages.company.survey.form')
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary btn-prev me-auto" style="display: none;">Previous</button>
                        <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-outline-primary btn-next"  style="display: none;">Next</button>
                        <button type="submit" data-status= "2" class="btn btn-outline-primary btn-complete">Save as draft</button>
                        <button type="submit" data-status= "1" class="btn btn-primary text-white btn-complete">Publish</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@section('custom-scripts-head')
    <!-- formBuilder -->
    <link type="text/css" rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css" />

@endsection

@section('custom-scripts-tail')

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
                // Initialize DataTable
                let showSurveyArchived = false; // default: don't show archived
                const dataTableEl = $('#dataTable');
                const dataTable = dataTableEl.DataTable({
                    processing: true,
                    paging: true,
                    info: true,
                    ordering: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ e($routeGetData) }}',
                        data: function (d) {
                            d.archived = showSurveyArchived ? 1 : 0;
                        }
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
                        { data: 'start', name: 'start'},
                        { data: 'end', name: 'end'},
                        { data: 'responses', name: 'responses', className: 'text-center' },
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
                        const createCompanyValueButton = layoutEnd.find('.create-new');
                        if (createCompanyValueButton.length === 0) {
                            $(layoutEnd).append($('.create-new').show());
                        }

                        const archiveButton = layoutEnd.find('#archiveSurveyButton');
                        if (archiveButton.length === 0) {
                            $(layoutEnd).append($('#archiveSurveyButton').show());
                        }
                    },

                });

                $('#archiveSurveyButton').on('click', function () {
                    showSurveyArchived = !showSurveyArchived; // Toggle filter
                    dataTable.ajax.reload(); // Reload DataTable with new archived filter

                    // Optionally change the button label
                    $(this).html(!showSurveyArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
                });

                // Reinitialize tooltips after DataTable redraw
                dataTable.on('draw.dt', function () {
                    toolTipReInitialize();
                    toggleCheckboxInitialize();
                    $(this).parent().addClass('table-responsive');

                });



                var addEditFormModal = document.getElementById('addEditFormModalSurvey')
                var submitButton = addEditFormModal.querySelector('button[type="submit"], input[type="submit"]');
                addEditFormModal.addEventListener('hidden.bs.modal', function () {
                    $(this).attr('aria-hidden', 'true');
                });
                addEditFormModal.addEventListener('show.bs.modal', function (event) {
                    $(this).removeAttr('aria-hidden');
                    const button = event.relatedTarget;

                    // Extract info from data attributes
                    const row_id = button.getAttribute('data-bs-row-id');
                    const title = button.getAttribute('data-bs-title');
                    const start = button.getAttribute('data-bs-start');
                    const end = button.getAttribute('data-bs-end');
                    const template_id = button.getAttribute('data-bs-template-id');
                    const form_data = button.getAttribute('data-bs-form-data');


                    // Select modal elements
                    const modalBodyInputId = addEditFormModal.querySelector('input[name="row_id"]');
                    const modalBodyInputTitle = addEditFormModal.querySelector('input[name="title"]');
                    const modalBodyInputStart = addEditFormModal.querySelector('input[name="start"]');
                    const modalBodyInputEnd = addEditFormModal.querySelector('input[name="end"]');
                    const modalBodyInputTemplateId = addEditFormModal.querySelector('select[name="template_id"]');




                    // Set input values
                    modalBodyInputId.value = row_id ?? "";
                    modalBodyInputTitle.value = title ?? "";
                    modalBodyInputStart.value = start ?? "";
                    modalBodyInputEnd.value = end ?? "";
                    modalBodyInputTemplateId.value = template_id ?? "";

                    // Trigger change events for select2
                    $(modalBodyInputTemplateId).trigger('change');

                    formBuilder.actions.setData(form_data)

                    // Enable submit button
                    submitButton.disabled = false;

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
