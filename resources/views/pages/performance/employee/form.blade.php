@extends('layouts.app')
@section('main-content')
<div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <div>
        <h3 class="fs-24 fw-semi-bold">{{ $assignment->activity->title }}</h3>
    </div>
    <div class="text-end">
        <div class="actions">
            @can( 'performance-activity-submit' )
                <a class="btn btn-primary btn-sm ms-2" href="#" data-bs-toggle="modal" data-bs-target="#addEditFormModal">
                    <i class="fa-sharp fa-solid fa-plus-circle"></i> Add Section
                </a>
            @endcan
        </div>
    </div>
</div>
<div class="row g-4">

        @if( $assignment->sections->count())
            @foreach( $assignment->sections as $key => $section )
                <form action="{{ route('performance.activity.section.update', [$section->uuid]) }}" method="post" class="auto-submit-form">
                    @csrf
                    <div class="section" data-section-id="{{ $section->uuid }}">
                        <h4 class="card-title d-flex align-items-center justify-content-between">
                            <div class="title-area d-flex align-items-center">
                                <input style="width: auto;" type="text" name="title" value="{{ $section->title ?? '' }}" data-id="{{ $section->id }}" class="form-control-plaintext fs-22 text-muted me-2 px-2 mb-2 section_title" placeholder="Plan for the week">
                                <button type="button" class="btn rounded-circle p-0 edit-section"><span class="fa fa-edit text-muted fs-20"></span> </button>
                            </div>
                            <button
                                type="button"
                                class="btn rounded-circle p-0 delete-confirm"
                                data-route="{{ route("performance.activity.section.destroy", $section->uuid) }}"
                                data-csrf="{{ csrf_token() }}"
                            >
                                <span class="fa fa-trash text-danger fs-20"></span>
                            </button>
                        </h4>
                        <div class="col-12 card">
                            <div class="card-body">
                                <div class="todo-wrapper" >
                                    <div class="card-title d-flex justify-content-between align-items-center">
                                        <h4 class="fs-14 fw-semibold">Task list</h4>
                                        <button type="button" class="btn rounded-circle p-0 add-todos"><span class="fa fa-plus-circle text-primary fs-20"></span> </button>
                                    </div>
                                    <div class="sortable-todos">
                                        @if( $section->tasks ->count())
                                            @foreach( $section->tasks as $index => $task )
                                                <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                                                    <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                                                    <input type="text" name="tasks[{{ $index }}][title]" value="{{ $task->title }}" class="form-control-plaintext me-2" placeholder="Edit task..." required>
                                                    <input type="hidden" name="tasks[{{ $index }}][menu_order]" value="{{ $task->menu_order }}">
                                                    <button type="button" class="btn p-0 remove-checklist">
                                                        <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                                                    </button>
                                                </div>
                                            @endforeach
                                        @else
                                            @for( $row = 0; $row  < 2; $row ++ )
                                                <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                                                    <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                                                    <input type="text" name="tasks[{{ $row }}][title]" value="" class="form-control-plaintext me-2" placeholder="Edit task..." required>
                                                    <input type="hidden" name="tasks[{{ $row }}][menu_order]" value="{{ $row }}">
                                                    <button type="button" class="btn p-0 remove-checklist">
                                                        <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                                                    </button>
                                                </div>
                                            @endfor
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            @endforeach
            <form method="post" action="{{ route('performance.activity.submit') }}">
                @csrf
                <input type="hidden" name="assignment_id" value="{{ $assignment->uuid }}">
                <button type="submit" class="btn btn-primary pull-right float-end mt-3">Submit Report</button>
            </form>
        @else
        <div class="text-center card"><div class="card-body">Please add sections and tasks!</div></div>
        @endif

</div>

<div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('performance.activity.section.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add Section</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    <input name="assignment_id" value="{{ $assignment->id ?? '' }}" type="hidden">
                    <div class="row mb-3 align-items-center">
                        <label for="title" class="col-sm-2 form-label">Section Title</label>
                        <div class="col-sm-10">
                            <input type="text" name="title" id="title" placeholder="Plan for the week" class="form-control  required-field"  required>
                        </div>
                    </div>

                    <div class="row ">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <h2 class="fs-16">task list</h2>
                                <div class="todo-wrapper" >
                                    <div class="sortable-todos">
                                        <div class="section-item d-flex mb-2 align-items-center">
                                            <div class="drag-handle me-2" style="cursor: move;"><span class="fa fa-ellipsis-vertical"></span> </div>
                                            <input type="text" name="tasks[0][title]" class="form-control me-2" placeholder="Edit field" required>
                                            <input type="hidden" name="tasks[0][menu_order]" value="0">
                                            <button type="button" class="btn btn-outline-danger btn-sm remove-checklist">
                                                <i class="fa fa-trash"></i> {{-- Bootstrap icon or use a span with "×" --}}
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="add-task btn btn-outline-primary mt-2">
                                        <i class="fa fa-plus"></i> Add task
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary">Add Section</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts-head')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                function reindexTodos(container) {
                    container.find('.section-item').each(function (index) {
                        const group = container.data('group') || 'tasks';

                        $(this).find('input[name$="[title]"]')
                            .attr('name', `${group}[${index}][title]`);

                        $(this).find('input[name$="[menu_order]"]')
                            .attr('name', `${group}[${index}][menu_order]`)
                            .val(index);

                    });
                }

                // function reindexTodos(container) {
                //     const sectionDiv = container.closest('.section');
                //     const sectionId = sectionDiv.find('.section_title').data('id'); // Use numeric ID from input
                //
                //     container.find('.section-item').each(function (index) {
                //         $(this).find('input[name$="[title]"]')
                //             .attr('name', `section[${sectionId}][tasks][${index}][title]`);
                //
                //         $(this).find('input[name$="[menu_order]"]')
                //             .attr('name', `section[${sectionId}][tasks][${index}][menu_order]`)
                //             .val(index);
                //     });
                // }


                // $('.edit-section').on('click', function () {
                //     const $input = $(this).parent().find('input.section_title');
                //     $input.addClass('bg-white').focus();
                //
                //     // Ensure focusout handler is not added multiple times
                //     $input.off('focusout').on('focusout', function () {
                //         $(this).removeClass('bg-white');
                //     });
                // });

                $('input.section_title, .edit-section').on('click', function () {
                    const $input = $(this).parent().find('input.section_title');
                    $input.addClass('bg-light').focus();

                    // Ensure focusout handler is not added multiple times
                    $input.off('focusout').on('focusout', function () {
                        $(this).removeClass('bg-light');
                    });
                });


                $('.add-task').on('click', function () {
                    const container = $(this).closest('.todo-wrapper').find('.sortable-todos');
                    // console.log(container);
                    const group = container.data('group') || 'tasks';
                    const count = container.find('.section-item').length;

                    const newChecklist = `
                                <div class="section-item d-flex mb-2 align-items-center">
                                    <div class="drag-handle me-2" style="cursor: move;">
                                        <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="text" name="${group}[${count}][title]" class="form-control me-2" placeholder="Edit text..." required>
                                    <input type="hidden" name="${group}[${count}][menu_order]" value="${count}">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-checklist">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>`;
                    container.append(newChecklist);
                    reindexTodos(container);
                });

                $('.add-todos').on('click', function () {
                    const container = $(this).closest('.todo-wrapper').find('.sortable-todos');
                    const group = container.data('group') || 'tasks';
                    const count = container.find('.section-item').length;
                    const newChecklist = `
                                <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                                    <div class="drag-handle me-2 d-flex" style="cursor: move;">
                                    <span class="fa fa-ellipsis-vertical me-1"></span>
                                    <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="text" name="${group}[${count}][title]" class="form-control-plaintext me-2" placeholder="Edit text..." required>
                                    <input type="hidden" name="${group}[${count}][menu_order]" value="${count}">
                                    <button type="button" class="btn btn p-0 remove-checklist">
                                        <i class="fa fa-trash text-danger"></i>
                                    </button>
                                </div>`;
                    container.append(newChecklist);
                    reindexTodos(container);
                });


                $(document).on('click', '.remove-checklist', function () {
                    const container = $(this).closest('.sortable-todos');
                    const $form = $(this).closest('form');
                    const $item = $(this).closest('.section-item');
                    let $inputValue = $item.find('input[type=text]').val();
                    $item.remove();
                    if($form.hasClass('auto-submit-form') && $inputValue !== '') {
                        autoSubmitForm($form);
                    }
                    reindexTodos(container);
                });

                // Initialize all sortable-todos
                $('.sortable-todos').each(function () {
                    const container = $(this);
                    new Sortable(this, {
                        animation: 150,
                        handle: '.drag-handle',
                        ghostClass: 'sortable-ghost',
                        onEnd: () => reindexTodos(container)
                    });
                });


                // Store separate timers per form to avoid cross-form conflicts
                const submitTimers = new Map();

                $(document).on('input', '.auto-submit-form input[type="text"], .auto-submit-form textarea', function () {
                    const $form = $(this).closest('form');
                    const formId = $form[0]; // use DOM element as key

                    // Clear any existing timer for this form
                    clearTimeout(submitTimers.get(formId));

                    // Set new timer for 800ms after typing stops
                    const timer = setTimeout(() => autoSubmitForm($form), 2000);
                    submitTimers.set(formId, timer);
                });

                // For checkboxes, selects etc., submit immediately on change
                $(document).on('change', '.auto-submit-form input:not([type="text"]), .auto-submit-form select', function () {
                    const $thisEl = $(this);
                    const $form = $thisEl.closest('form');

                    // Remove item after checkbox checked
                    const container = $thisEl.closest('.sortable-todos');
                    const $item = $thisEl.closest('.section-item');

                    // Check if the checkbox is checked before removing the item
                    if ($thisEl.prop('checked')) {
                        $item.addClass('sr-only');
                    }

                    autoSubmitForm($form);

                    reindexTodos(container);
                });

                function autoSubmitForm($form) {
                    const formData = new FormData($form[0]);

                    $.ajax({
                        url: $form.attr('action'),
                        method: $form.attr('method'),
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function () {
                            // Optional: show loading spinner or disable form
                            $form.addClass('loading');
                        },
                        success: function (response) {
                            // Optional: show success message or update DOM
                            console.log('Form saved successfully', response);
                            if(response.success)
                                // showToast(response.message, 'success');
                                if(response.error)
                                    showToast(response.message, 'error');
                        },
                        error: function (xhr) {
                            console.error('Error saving form:', xhr.responseText);
                        },
                        complete: function () {
                            $form.removeClass('loading');
                        }
                    });
                }
            });
        });
    </script>
@endsection
