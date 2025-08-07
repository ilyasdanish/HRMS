@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="w-75">
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{!! $pageDescription ?? 'Page description goes here...' !!}</h3>
        </div>
        <div class="text-end">
            <div class="actions">
                <a href="{{ $redirectToPage }}" class="btn btn-primary-soft"><i class="fa fa-arrow-left"></i> Cancel</a>
            </div>
        </div>
    </div>
    <div class="card mb-3 {!! count($availableTabs) < 2 ? 'd-none' : '' !!}">
        <div class="card-body ">
            <div id="steps-container" class="steps-container" style="{!! count($availableTabs) > 3 ? 'max-width:850px;' : '' !!}"></div>
        </div>
    </div>
    <form method="POST" action="{{ route('performance.review.assessment.submit', [$review->uuid, $assessmentType]) }}" class="needs-validation" enctype="multipart/form-data" novalidate>
        <div class="card-body">
            <input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
            @csrf
            @if(in_array('meeting-notes', $availableTabs))
                @include('pages.performance.employee.partials.meeting-notes')
            @endif
            @if(in_array('learning-development-needs', $availableTabs))
                @include('pages.performance.employee.partials.learning-development-needs')
            @endif
            @if(in_array('pre-assessment', $availableTabs))
                @include('pages.performance.employee.partials.pre-assessment')
            @endif
            @if(in_array('ratings', $availableTabs))
                @include('pages.performance.employee.partials.performance-ratings')
            @endif
            @if(in_array('goals', $availableTabs))
                @include('pages.performance.employee.partials.goals')
            @endif
            @if(in_array('next-goals', $availableTabs))
                @include('pages.performance.employee.partials.next-goals')
            @endif
            @if(in_array('goals-review', $availableTabs))
                @include('pages.performance.employee.partials.review-goals')
            @endif
            @if(in_array('strengths', $availableTabs))
                @include('pages.performance.employee.partials.strengths')
            @endif
            @if(in_array('overall-performance-rating', $availableTabs))
                @include('pages.performance.employee.partials.overall-performance-rating')
            @endif
            @if(in_array('questions', $availableTabs))
                @include('pages.performance.employee.partials.questions')
            @endif
            @if(in_array('follow-up', $availableTabs))
                @include('pages.performance.employee.partials.follow-up')
            @endif

        </div>
        <div class="card-footer d-flex justify-content-end">
            <div class="buttons">
                <button type="button" class="btn btn-primary-soft btn-prev ms-auto" style="display: none;">Back</button>
                <button type="button" class="btn btn-primary btn-next ms-auto"  style="display: none;">Next</button>
                <button type="submit" data-status= "0" name="status" value="0" class="btn btn-primary-soft  btn-complete ms-auto">Save as Draft</button>
                <button type="submit" data-status= "1" name="status" value="1" class="btn btn-primary text-white btn-complete ms-auto">Submit</button>
            </div>
        </div>
    </form>


@endsection
@section('custom-scripts-tail')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <style>
        .step:last-child .title{margin-right: -40%;}
    </style>
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {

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

                function checkRequiredInputs($section){
                    return true;
                    var parent_fieldset = $cardSections.eq($section);
                    var form = parent_fieldset.parents('form');

                    var next_step = true;
                    // fields validation
                    parent_fieldset.find(".required-field").each(function () {
                        const $input = $(this);
                        const value = ($input.val() || "").toString().trim();
                        if (value === "") {
                            $(this).addClass("input-error");
                            console.log(this);
                            next_step = false;
                           form.addClass('was-validated');
                        } else {
                            $(this).removeClass("input-error");
                        }
                    });
                    // fields validation

                    return next_step;
                }


                // Button event handlers
                $('.btn-next').on('click', function() {
                    if(checkRequiredInputs(currentStep - 1)) {
                        if (currentStep <= totalSteps) {
                            currentStep++;
                            $cardSections.hide().eq(currentStep - 1).show();
                            updateButtons();
                            renderSteps();
                        }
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
                    const stepsContainer = document.getElementById('steps-container');
                    stepsContainer.innerHTML = '';


                    const progressBar = document.createElement('div');
                    progressBar.className = 'progress-bar';

                    const progressFill = document.createElement('div');
                    progressFill.className = 'progress-fill';

                    // Fix: each step gives equal percentage progress
                    const percentage = (currentStep / totalSteps) * 100;
                    progressFill.style.width = `${percentage}%`;

                    progressBar.appendChild(progressFill);
                    stepsContainer.appendChild(progressBar);

                    for (let i = 0; i < totalSteps; i++) {
                        const step = document.createElement('div');
                        step.className = 'step' + (i < currentStep ? ' active' : '');
                        const circle = document.createElement('div');
                        circle.className = 'circle fa fa-check';
                        circle.innerHTML = '';
                        step.appendChild(circle);
                        const sectionTitle = document.createElement('div');
                        sectionTitle.className = 'title';
                        sectionTitle.innerHTML = $cardSections.eq(i).data('title');
                        step.appendChild(sectionTitle);
                        stepsContainer.appendChild(step);
                    }
                }

                // Function to highlight stars up to a specific value
                function highlightStars($starsContainer, value) {
                    $starsContainer.find('.rate').each(function() {
                        const starValue = parseInt($(this).data('value'));
                        if (starValue <= value) {
                            $(this).removeClass('fa-regular text-secondary').addClass('fa-solid text-warning');
                        } else {
                            $(this).removeClass('fa-solid text-warning').addClass('fa-regular text-secondary');
                        }
                    });
                }

                // Hover: Highlight on mouseenter
                $(document).on('mouseenter', '.rate', function() {
                    const value = parseInt($(this).data('value'));
                    const $starsContainer = $(this).closest('.stars');
                    highlightStars($starsContainer, value);
                });

                // Mouse leave: Reset to selected value
                $(document).on('mouseleave', '.stars', function() {
                    const selectedValue = $(this).siblings('input').val() || 0;
                    highlightStars($(this), selectedValue);
                });

                // Click: Select rating and update hidden input
                $(document).on('click', '.rate', function(e) {
                    e.preventDefault();
                    const value = parseInt($(this).data('value'));
                    const $starsContainer = $(this).closest('.stars');

                    // Update hidden input
                    $starsContainer.siblings('input').val(value);

                    // Highlight selected stars
                    highlightStars($starsContainer, value);
                });

                // On page load, pre-fill stars based on input values
                $('.rating-starts').each(function () {
                    const $starsContainer = $(this).find('.stars');
                    const selectedValue = parseInt($(this).find('input[type="number"]').val()) || 0;
                    highlightStars($starsContainer, selectedValue);
                });

                // Click on Edit Button to enable input
                $(document).on('click', '.editGoalBtn', function() {
                    $('.goal-input').removeClass('bg-light');
                    const $row = $(this).closest('.row');
                    const $input = $row.find('.goal-input').first(); // Focus only on the first input (or adjust as needed)

                    $row.find('.goal-input').addClass('bg-light');
                    $input.focus(); // Focus first input only
                });

                // When input is clicked, make it editable
                $(document).on('click', '.goal-input', function() {
                    $(this)
                        .addClass('bg-light')
                        .focus();
                });

                // When input loses focus, make it readonly again
                $(document).on('focusout', '.goal-input', function() {
                    $(this).removeClass('bg-light');
                });

                // Optional: Blur on Enter key press
                $(document).on('keypress', '.goal-input', function(e) {
                    if (e.which === 13) {
                        e.preventDefault();
                        $(this).blur();
                    }
                });

                $(document).on('click', '.remove-checklist', function () {
                    const $item = $(this).closest('.section-item');
                    $item.remove();
                });

                // Initialize all sortable-todos
                $('.sortable-todos').each(function () {
                    const container = $(this);
                    new Sortable(this, {
                        animation: 150,
                        handle: '.drag-handle',
                        ghostClass: 'sortable-ghost',
                    });
                });

                $('.addPoint').on('click', function () {
                    const pointContainer = $(this).closest('.sortable-wrapper').find('.sortable-todos');
                    const group = pointContainer.data('group') || 'todos';
                    const count = pointContainer.find('.section-item').length;

                    const newItem = `
                                <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                                    <div class="drag-handle me-2 d-flex" style="cursor: move;">
                                    <span class="fa fa-ellipsis-vertical me-1"></span>
                                    <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="text" name="${group}[]" class="form-control-plaintext me-2" placeholder="Edit bullet point" required>
                                    <button type="button" class="btn btn p-0 remove-checklist">
                                        <i class="fa fa-trash text-danger"></i>
                                    </button>
                                </div>`;
                    pointContainer.append(newItem);
                });

            });
        });
    </script>
@endsection
