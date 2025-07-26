<div class="border-0 border-start border-4 border-primary bg-primary p-4" style="--bs-bg-opacity: .1;">
    Requirements of <u>injury notification:</u>
    <ul>
        <li>Employers must keep a Register of Injuries at each workplace for employees to record any workplace injury or illness.</li>
        <li>An injured worker (or someone acting on their behalf) must notify the employer in writing of any work-related injury or illness within 30 days of becoming aware of the injury or illness.</li>
        <li>Employer must provide written confirmation to the injured worker that they received notification of the injury or illness.</li>
        <li>Employers should provide a signed and dated copy of this entry to the injured worker.</li>
    </ul>
</div>
@can( 'safety-incident-create' )
    <a class="btn btn-primary text-white btn-sm create-si-document"
       data-bs-toggle="modal"
       data-bs-target="#addEditSiFormModal"
       data-bs-row-id=""
       data-bs-employee=""
       data-bs-incident_date=""
       data-bs-incident_time=""
       data-bs-incident_to_time=""
       data-bs-location=""
       data-bs-description=""
       data-bs-injured_body=""
       data-bs-injury_description=""
       data-bs-treatment="0"
       data-bs-region=""
       data-bs-witness=""
       data-bs-type=""
       data-bs-attachments=""
       href="{{ route('safety.incident.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Report an incident
    </a>
@endcan
@if( $groupedRegions && $isAdmin)
    <div class="si-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region2" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region2" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="2">
            <option value="" selected>Region</option>
            @foreach( $groupedRegions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif

<button id="archiveSiButton" class="btn btn-secondary btn-sm ms-3" style="display: none;"><i class="fa fa-archive"></i> Archives</button>

<table id="sIDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Date Submitted</th>
        <th>Injured worker</th>
        <th>Approved by</th>
        <th>Region</th>
        <th>Type</th>
        <th>Status</th>
        <th width="230px" class="text-center">Action</th>
    </tr>
    </thead>
</table>

<div class="modal fade" id="addEditSiFormModal" tabindex="-1" aria-labelledby="addEditSiFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('safety.incident.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                <input name="status" value="0" type="hidden">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditSiFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.compliance.safety-incidents.partials.form', ['routeSave' => route('safety.incident.save.data'), 'routeDeleteAttachment' => route('attachment.destroy', ['attachment_id']) ])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary btn-prev me-auto" style="display: none;">Previous</button>
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-outline-primary btn-next"  style="display: none;">Next</button>
                    <button type="submit" data-status= "1" class="btn btn-primary text-white btn-complete">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            let showsIArchived = false;
            const dataTableSiEl = $('#sIDataTable');
            const dataTableSi = dataTableSiEl.DataTable({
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
                        _: 'incidents',
                        1: 'incident'
                    }
                },
                layout: {
                    topStart: {
                        div: {
                            className: 'h3 fs-16 mb-0',
                            text: 'Safety Incidents'
                        }
                    },
                },
                ajax: {
                    url: '{{ route('safety.incident.data') }}',
                    data: function (d) {
                        d.archived = showsIArchived ? 1 : 0;
                    }
                },
                columns: [
                    {data: 'submitted_date', name: 'submitted_date'},
                    {data: 'employee', name: 'employee'},
                    {data: 'approver', name: 'approver'},
                    {data: 'region', name: 'region', visible: {{ $isAdmin ?  'true' : 'false' }}},
                    {data: 'type', name: 'type'},
                    {data: 'status', name: 'status'},
                    {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
                ],

                drawCallback: function (settings) {
                    // Select pagination and info elements specifically for this DataTable instance
                    const dtPagination = dataTableSiEl.closest('.dt-container').find('.dt-paging');
                    const dtInfo = dataTableSiEl.closest('.dt-container').find('.dt-info');
                    const dtLength = dataTableSiEl.closest('.dt-container').find('.dt-length');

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
                    const layoutEnd = dataTableSiEl.closest('.dt-container').find('.dt-layout-end:eq(0)');
                    const searchEl = layoutEnd.find('.dt-search');
                    if (searchEl.length) searchEl.hide();
                    const filters = layoutEnd.find('.si-filters');
                    if (filters.length === 0) {
                        $(layoutEnd).append($('.si-filters').show());
                    }

                    const archiveButton = layoutEnd.find('#archiveSiButton');
                    if (archiveButton.length === 0) {
                        $(layoutEnd).append($('#archiveSiButton').show());
                    }

                    const createButton = layoutEnd.find('.create-si-document');
                    if (createButton.length === 0) {
                        $(layoutEnd).append($('.create-si-document').show());
                    }
                },

            });


            $('#archiveSiButton').on('click', function () {
                showsIArchived = !showsIArchived; // Toggle filter
                dataTableSi.ajax.reload(); // Reload DataTable with new archived filter

                // Optionally change the button label
                $(this).html(!showsIArchived ? '<i class="fa fa-archive"></i> Archives' : '<i class="fa fa-close"></i> Archives');
            });

            // Reinitialize tooltips after DataTable redraw
            dataTableSi.on('draw.dt', function () {
                toolTipReInitialize();
                toggleCheckboxInitialize();
                $(this).parent().addClass('table-responsive');
            });

            $(document).on('change', '.si-filters select', function () {
                $('.si-filters select').each(function () {
                    const columnIndex = $(this).data('column');
                    let selectedValues = $(this).val();

                    // Make sure it's always an array
                    selectedValues = Array.isArray(selectedValues) ? selectedValues : [selectedValues];
                    selectedValues = selectedValues.filter(val => val && val.trim() !== "");

                    if (selectedValues.length > 0) {
                        let regex = selectedValues.join('|');
                        dataTableSi.column(columnIndex).search(regex, false, false); // regex=true, smart=false
                    } else {
                        dataTableSi.column(columnIndex).search('');
                    }
                });

                // Redraw table after all filters applied
                dataTableSi.draw();
            });

            var addEditSiFormModal = document.getElementById('addEditSiFormModal')
            var submitSiButton = addEditSiFormModal.querySelector('button[type="submit"], input[type="submit"]');
            const submitSiButtons = addEditSiFormModal.querySelectorAll('button[type="submit"], input[type="submit"]');
            addEditSiFormModal.addEventListener('hidden.bs.modal', function () {
                $(this).attr('aria-hidden', 'true');
            });
            addEditSiFormModal.addEventListener('show.bs.modal', function (event) {
                $(this).removeAttr('aria-hidden');
                const button = event.relatedTarget;

                // Extract info from data attributes
                const row_id = button.getAttribute('data-bs-row-id');
                const employee = button.getAttribute('data-bs-employee');
                const incident_date = button.getAttribute('data-bs-incident_date');
                const incident_time = button.getAttribute('data-bs-incident_time');
                const location = button.getAttribute('data-bs-location');
                const description = button.getAttribute('data-bs-description');
                //const injured_body = button.getAttribute('data-bs-injured_body');
                const injury_description = button.getAttribute('data-bs-injury_description');
                const treatment = button.getAttribute('data-bs-treatment');
                const treatment_description = button.getAttribute('data-bs-treatment_description');
                let type = button.getAttribute('data-bs-type');
                let reg = button.getAttribute('data-bs-region');
                let witness = button.getAttribute('data-bs-witness');
                const is_reported_supervisor = button.getAttribute('data-bs-is_reported_supervisor');
                const is_return_work = button.getAttribute('data-bs-is_return_work');
                const is_witnesses = button.getAttribute('data-bs-is_witnesses');
                const return_work_description = button.getAttribute('data-bs-return_work_description');
                const attachments = button.getAttribute('data-bs-attachments'); // JSON-encoded attachments


                // Select modal elements
                const modalBodyInputId = addEditSiFormModal.querySelector('[name="row_id"]');
                const modalBodyInputIncidentDate = addEditSiFormModal.querySelector('[name="incident_date"]');
                const modalBodyInputIncidentTime = addEditSiFormModal.querySelector('[name="incident_time"]');
                const modalBodyInputLocation = addEditSiFormModal.querySelector('[name="location"]');
                const modalBodyInputDescription = addEditSiFormModal.querySelector('[name="description"]');
                //const modalBodyInputInjuredBody = addEditSiFormModal.querySelector('[name="injured_body"]');
                const modalBodyInputInjuryDescription = addEditSiFormModal.querySelector('[name="injury_description"]');
                const modalBodyInputType = addEditSiFormModal.querySelector('[name="type"]');
                const modalBodyInputEmployee = addEditSiFormModal.querySelector('[name="employee_id"]');
                const modalBodyInputRegion = addEditSiFormModal.querySelector('[name="region_id"]');
                const modalBodyInputWitness = addEditSiFormModal.querySelector('[name="witness_id[]"]');
                const modalBodyInputIsWitnesses = addEditSiFormModal.querySelectorAll('[name="is_witnesses"]');
                const modalBodyInputStatus = addEditSiFormModal.querySelector('[name="status"]');
                const modalBodyInputTreatment = addEditSiFormModal.querySelectorAll('[name="treatment"]');
                const modalBodyInputTreatmentDescription = addEditSiFormModal.querySelector('[name="treatment_description"]');
                const modalBodyInputIsReportedSupervisor = addEditSiFormModal.querySelectorAll('[name="is_reported_supervisor"]');
                const modalBodyInputIsReturnWork = addEditSiFormModal.querySelectorAll('[name="is_return_work"]');
                const modalBodyInputIsReturnWorkDescription = addEditSiFormModal.querySelector('[name="return_work_description"]');
                const modalBodyInputAttachments = addEditSiFormModal.querySelectorAll('[name="attachments[]"]');
                const modalBodyFilesDiv = addEditSiFormModal.querySelector('.files');



                // Set input values
                modalBodyInputId.value = row_id ?? "";
                modalBodyInputIncidentDate.value = incident_date ?? "";
                modalBodyInputIncidentTime.value = incident_time ?? "";
                modalBodyInputLocation.value = location ?? "";
                modalBodyInputDescription.value = description ?? "";
                //modalBodyInputInjuredBody.value = injured_body ?? "";
                modalBodyInputInjuryDescription.value = injury_description ?? "";
                modalBodyInputType.value = type ?? "";
                modalBodyInputEmployee.value = employee ?? "";
                modalBodyInputIsReturnWorkDescription.value = return_work_description ?? "";
                modalBodyInputTreatmentDescription.value = treatment_description ?? "";
                witness = witness ? witness.split(',') : 0;
                reg = reg ? reg.split(',') : 0;


                //modalBodyInputDate.value = pDate ?? "";
                modalBodyInputAttachments.value = null;
                modalBodyInputTreatment.value = treatment ?? "";

                if(row_id){
                    modalBodyInputAttachments.forEach((file) => {
                        file.required = false;
                    });
                }

                if (modalBodyInputTreatment.length > 0) {
                    modalBodyInputTreatment.forEach((radio) => {
                        if (radio.value == "1") {
                            radio.checked = (treatment > 0);
                        } else if (radio.value == "0") {
                            radio.checked = (treatment <= 0);
                        }
                        radio.dispatchEvent(new Event('change')); // Trigger change event
                    });
                }

                if (modalBodyInputIsWitnesses.length > 0) {
                    modalBodyInputIsWitnesses.forEach((radio) => {
                        if (radio.value == "1") {
                            radio.checked = (is_witnesses > 0);
                        } else if (radio.value == "0") {
                            radio.checked = (is_witnesses <= 0);
                        }
                        radio.dispatchEvent(new Event('change')); // Trigger change event
                    });
                }

                if (modalBodyInputIsReportedSupervisor.length > 0) {
                    modalBodyInputIsReportedSupervisor.forEach((radio) => {
                        if (radio.value == "1") {
                            radio.checked = (is_reported_supervisor > 0);
                        } else if (radio.value == "0") {
                            radio.checked = (is_reported_supervisor <= 0);
                        }
                        radio.dispatchEvent(new Event('change')); // Trigger change event
                    });
                }

                if (modalBodyInputIsReturnWork.length > 0) {
                    modalBodyInputIsReturnWork.forEach((radio) => {
                        if (radio.value == "1") {
                            radio.checked = (is_return_work > 0);
                        } else if (radio.value == "0") {
                            radio.checked = (is_return_work <= 0);
                        }
                        radio.dispatchEvent(new Event('change')); // Trigger change event
                    });
                }


                // Trigger change events for select2
                $(modalBodyInputWitness).val(witness).trigger('change');
                $(modalBodyInputEmployee).val(employee).trigger('change');
                $(modalBodyInputRegion).val(reg).trigger('change');
                $(modalBodyInputType).val(type).trigger('change');

                // Enable submit button
                submitSiButton.disabled = false;
                // submitSiButtons.forEach(button => {
                //     button.addEventListener("click", function () {
                //         modalBodyInputStatus.value = this.getAttribute('data-status');
                //     });
                // });

                // Handle file attachments
                modalBodyFilesDiv.innerHTML = ""; // Clear previous files
                if (attachments) {
                    try {
                        const files = JSON.parse(attachments); // Parse JSON string
                        // Define a mapping of file extensions to Font Awesome icons
                        // Define a mapping of file extensions to Font Awesome icons and Bootstrap alert colors


                        files.forEach((file, index) => {
                            const fileUrl = `/storage/${file.path}`; // Adjust if your file storage path is different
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

            });

            var modalFormSi = addEditSiFormModal.querySelector('form');

            modalFormSi.addEventListener('submit', function (e) {
                e.preventDefault();

                const $thisForm = this;
                const parentModel = $thisForm.closest('.modal');
                const url = this.getAttribute('action');
                const submitButton = $thisForm.querySelector('button[type="submit"], input[type="submit"]');

                // Serialize the form data to an object
                var formData = new FormData($thisForm);

                var method = 'POST';

                submitButton.disabled = true;


                // Call the ajaxCall function with the data object
                ajaxCall(formData, method, url)
                    .done((response) => {
                        $('html').removeClass('loader');
                        if (response.success) {
                            showToast(response.message, 'success');
                            if(dataTableSi)
                                dataTableSi.ajax.reload();

                            hideBootstrapModel(addEditSiFormModal, 'hide');
                            submitSiButton.disabled = false;
                            modalFormSi.reset();
                            modalFormSi.classList.remove('was-validated');
                        } else {
                            showToast(response.message, 'error');
                            submitSiButton.disabled = false;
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
                        submitSiButton.disabled = false;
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
                $('.btn-complete', addEditSiFormModal).toggle(currentStep === totalSteps);
                $('.btn-next', addEditSiFormModal).toggle(currentStep < totalSteps);
                $('.btn-prev', addEditSiFormModal).toggle(currentStep > 1);
            }




            // Button event handlers
            $('.btn-next', addEditSiFormModal).on('click', function() {
                if (currentStep <= totalSteps) {
                    currentStep++;
                    $cardSections.hide().eq(currentStep - 1).show();
                    updateButtons();
                    renderSteps();
                }
            });

            $('.btn-prev', addEditSiFormModal).on('click', function() {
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
                    circle.className = 'circle fa fa-check';
                    circle.textContent = '';
                    step.appendChild(circle);
                    const sectionTitle = document.createElement('div');
                    sectionTitle.className = 'title';
                    sectionTitle.textContent = $cardSections.eq(i).data('title');
                    step.appendChild(sectionTitle);
                    container.appendChild(step);
                }
            }
        });
    });
</script>
