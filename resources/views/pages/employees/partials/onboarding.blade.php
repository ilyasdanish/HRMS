<div class="d-flex justify-content-between align-items-center mb-4 mt-3">
    <div>
        <h3 class="fs-24 fw-semi-bold">My Checklists</h3>
    </div>
    <div class="text-end">
        <div class="actions">
            @can( 'onboarding-process-checklist-create' )
                <a class="btn btn-primary ms-2" href="#" data-bs-toggle="modal" data-bs-target="#addEditFormModal">
                    <i class="fa-sharp fa-solid fa-plus-circle"></i> Add Checklist
                </a>
            @endcan
        </div>
    </div>
</div>
@if( !empty( $checklists ) )
    @foreach( $checklists as $checklist )
        <div class="row">
            <div class="col-sm-12">
                <form action="{{ route('employee.checklist.update.ajax.data', [$checklist->uuid]) }}" method="post" class="auto-submit-form">
                    @csrf
                    <h4 class="card-title d-flex align-items-center">
                        <input style="width: auto;" type="text" name="title" value="{{ $checklist->title ?? '' }}" data-id="{{ $checklist->uuid }}" class="form-control-plaintext fs-22 text-muted me-2 px-2 mb-2" placeholder="Pre-Start Checklist">
                        <button type="button" class="btn rounded-circle p-0 edit-checklist"><span class="fa fa-edit text-muted fs-20"></span> </button>
                    </h4>
                </form>
            </div>
        </div>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            @if( $checklist->sections->count())
                @foreach( $checklist->sections as $key => $section )
                    <div class="col" data-section="{{ $section->uuid }}">
                        <form action="{{ route('employee.checklist.save.ajax.data') }}" method="post" class="card auto-submit-form">
                            @csrf
                            <input type="hidden" name="checklist_id" value="{{ $checklist->id }}">
                            <input type="hidden" name="section_id" value="{{ $section->id }}">
                            <div class="card-body">
                                <div class="todo-wrapper" >
                                    <h5 class="card-title d-flex justify-content-between align-items-center">
                                        <input type="text" name="name" value="{{ $section->name ?? '' }}" data-id="{{ $section->uuid }}" class="form-control-plaintext fs-16 me-2" placeholder="To-do list">
                                        <button type="button" class="btn rounded-circle p-0 add-todos"><span class="fa fa-plus-circle text-primary fs-20"></span> </button>
                                    </h5>
                                    <div class="sortable-todos">
                                        @if( $section->todos->count())
                                            @foreach( $section->todos as $index => $todo )
                                                <div class="checklist-item d-flex mb-2 align-items-center rounded border p-2">
                                                    <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                                                    <input name="todos[{{ $index }}][checked]" class="form-check-input mt-0 me-1" value="1" type="checkbox" {{ $todo->checked ? 'checked' : '' }} >
                                                    <input type="text" name="todos[{{ $index }}][question]" value="{{ $todo->question }}" class="form-control-plaintext me-2" placeholder="To-do list" required>
                                                    <input type="hidden" name="todos[{{ $index }}][menu_order]" value="{{ $todo->menu_order }}">
                                                    <button type="button" class="btn p-0 remove-checklist">
                                                        <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                                                    </button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                @endforeach
            @endif

        </div>
    @endforeach
@endif
<div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('employee.checklist.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.checklist.partials.form')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary">Add Checklist Group</button>
                </div>
            </form>
        </div>
    </div>
</div>
@section('custom-scripts-head')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                function reindexTodos(container) {
                    container.find('.checklist-item').each(function (index) {
                        const group = container.data('group') || 'todos';

                        $(this).find('input[name$="[question]"]')
                            .attr('name', `${group}[${index}][question]`);

                        $(this).find('input[name$="[menu_order]"]')
                            .attr('name', `${group}[${index}][menu_order]`)
                            .val(index);

                        $(this).find('input[name$="[checked]"]')
                            .attr('name', `${group}[${index}][checked]`)
                            .val(index);
                    });
                }

                $('.edit-checklist').on('click', function () {
                    const $input = $(this).closest('form').find('input[name="title"]');
                    $input.addClass('bg-white').focus();

                    // Ensure focusout handler is not added multiple times
                    $input.off('focusout').on('focusout', function () {
                        $(this).removeClass('bg-white');
                    });
                });

                $('.card-title input[name="name"]').on('click', function () {
                    const $input = $(this);
                    $input.addClass('bg-light px-2').focus();

                    // Ensure focusout handler is not added multiple times
                    $input.off('focusout').on('focusout', function () {
                        $(this).removeClass('bg-light px-2');
                    });
                });


                $('.add-checklist').on('click', function () {
                    const container = $(this).closest('.todo-wrapper').find('.sortable-todos');
                    console.log(container);
                    const group = container.data('group') || 'todos';
                    const count = container.find('.checklist-item').length;

                    const newChecklist = `
                                <div class="checklist-item d-flex mb-2 align-items-center">
                                    <div class="drag-handle me-2" style="cursor: move;">
                                        <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="text" name="${group}[${count}][question]" class="form-control me-2" placeholder="To-do list" required>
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
                    const group = container.data('group') || 'todos';
                    const count = container.find('.checklist-item').length;

                    const newChecklist = `
                                <div class="checklist-item d-flex mb-2 align-items-center rounded border p-2">
                                    <div class="drag-handle me-2 d-flex" style="cursor: move;">
                                    <span class="fa fa-ellipsis-vertical me-1"></span>
                                    <span class="fa fa-ellipsis-vertical"></span>
                                    </div>
                                    <input type="checkbox" name="${group}[${count}][checked]" class="form-check-input mt-0 me-1" value="1" required>
                                    <input type="text" name="${group}[${count}][question]" class="form-control-plaintext me-2" placeholder="To-do list" required>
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
                    const $item = $(this).closest('.checklist-item');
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
                    const $item = $thisEl.closest('.checklist-item');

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
