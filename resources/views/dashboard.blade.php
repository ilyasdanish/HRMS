@extends('layouts.app')
@section('main-content')
    <div id="statisticsDiv" class="statistics">
        @include("pages.dashboards.{$type}")
    </div>
@endsection
@section('custom-scripts-tail')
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
                            .attr('name', `${group}[${index}][checked]`);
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
                                showToast(response.message, 'success');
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

                // Upcoming holidays
                let holidayDataTable = $('#holidayDataTable').DataTable({
                    processing: true,
                    serverSide: true,
                    paging: false,
                    info: false,
                    ordering: false,
                    searching: false,
                    ajax: {
                        url: '{{ route('holiday.latest') }}',
                        data: function (d) {
                            d.region_id = $('#holiday_region_filter').val(); // assume you have a select dropdown
                        }
                    },
                    columns: [
                        { data: 'name', name: 'name', className: "fs-13" },
                        { data: 'date_range', name: 'date_range', className: "fs-10 text-end text-right" },
                        // add more columns as needed
                    ],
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

                // reload DataTable when region filter changes
                $('#holiday_region_filter').on('change', function () {
                    holidayDataTable.ajax.reload();
                });

                // Upcoming birthdays
                $('#birthdayDataTable').DataTable({
                    processing: true,
                    serverSide: true,
                    paging: false,
                    info: false,
                    ordering: false,
                    searching: false,
                    ajax: {
                        url: '{{ route("dashboard.birthdays") }}',
                    },
                    columns: [
                        { data: 'employee', name: 'employee' },
                    ],
                    language: {
                        emptyTable: "No birthdays found"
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
                // Team Members
                {{--$('#teamMembersDataTable').DataTable({--}}
                {{--    processing: true,--}}
                {{--    serverSide: true,--}}
                {{--    paging: false,--}}
                {{--    info: false,--}}
                {{--    ordering: false,--}}
                {{--    searching: false,--}}
                {{--    ajax: {--}}
                {{--        url: '{{ route("dashboard.teams") }}',--}}
                {{--    },--}}
                {{--    columns: [--}}
                {{--        { data: 'employee', name: 'employee' },--}}
                {{--    ],--}}
                {{--    language: {--}}
                {{--        emptyTable: "No member found"--}}
                {{--    }--}}
                {{--});--}}



            });
        });
    </script>
@endsection
