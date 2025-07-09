@extends('layouts.app')
@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
                <div class="text-end">
                    <div class="actions">
                        <a class="btn btn-outline-secondary btn-sm mb-2" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('document.save.data') }}" class="needs-validation" enctype="multipart/form-data">
            <div class="card-body">
                @csrf
                @include('pages.compliance.safety-incidents.partials.form', ['routeSave' => route('safety.incident.save.data'), 'routeDeleteAttachment' => route('attachment.destroy', ['attachment_id']) ])

            </div>
            <div class="card-footer d-flex justify-content-end">
                <div class="buttons">
                    <button type="button" class="btn btn-primary-soft btn-prev ms-auto" style="display: none;">Back</button>
                    <button type="button" class="btn btn-primary btn-next ms-auto"  style="display: none;">Next</button>
                    <button type="submit" data-status= "1" class="btn btn-primary text-white btn-complete ms-auto">Submit</button>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {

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
@endsection
