@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">
                <a class="btn btn-primary-soft btn-md mb-2"
                   href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
                        class="fa fa-arrow-left"></i> Cancel</a>
            </div>
        </div>
    </div>
    <form method="POST" action="{{ $routeStore }}" class="needs-validation employee-form" enctype="multipart/form-data">
            <div class="card-body">
                @csrf
                @if( $isUpdate )
                    @method('PUT')
                @endif
                <div class="card">
                    <div class="card-body">
                        <div class="employee-form-steps d-none d-sm-block justify-content-evenly text-center" data-steps="4">
                            <div class="employee-form-progress">
                                <div class="employee-form-progress-line" data-now-value="25" data-number-of-steps="4"
                                     style="width: 25%;"></div>
                            </div>
                            <div class="employee-form-step active">
                                <div class="employee-form-step-icon"><i class="fa fa-user"></i></div>
                                <p>Basic/Personal Info</p>
                            </div>
                            <div class="employee-form-step">
                                <div class="employee-form-step-icon"><i class="fa fa-info-circle"></i></div>
                                <p>Employment Details</p>
                            </div>
                            <div class="employee-form-step">
                                <div class="employee-form-step-icon"><i class="fa fa-key"></i></div>
                                <p>Pay & Compensation Details</p>
                            </div>
                            <div class="employee-form-step">
                                <div class="employee-form-step-icon"><i class="fa fa-file-archive"></i></div>
                                <p>Official Documents</p>
                            </div>
                            {{--                    <div class="employee-form-step">--}}
                            {{--                        <div class="employee-form-step-icon"><i class="fa fa-contact-book"></i></div>--}}
                            {{--                        <p>Emergency Contact</p>--}}
                            {{--                    </div>--}}
                            {{--                    <div class="employee-form-step">--}}
                            {{--                        <div class="employee-form-step-icon"><i class="fa fa-info"></i></div>--}}
                            {{--                        <p>Supervisor</p>--}}
                            {{--                    </div>--}}
                        </div>
                    </div>
                </div>

                @include('pages.employees.partials.basic-info')
                @include('pages.employees.partials.company-info')
                @include('pages.employees.partials.salary-bank-info')
                @include('pages.employees.partials.official-documents')

{{--                <div class="row my-2">--}}
{{--                    <div class="col-xs-12 col-sm-12 col-md-12">--}}
{{--                        <div class="form-group">--}}
{{--                            <label class="mb-2" for="status">Status:</label>--}}
{{--                            <div class="toggle-box">--}}
{{--                                <input type="checkbox"--}}
{{--                                       name="status"--}}
{{--                                       {{ isset($row->status) && $row->status ? "checked" : "" }}--}}
{{--                                       data-toggle="toggle"--}}
{{--                                       data-onvalue="1"--}}
{{--                                       data-offvalue="0"--}}
{{--                                       data-onlabel="Enable"--}}
{{--                                       data-offlabel="Disable"--}}
{{--                                       data-onstyle="success"--}}
{{--                                       data-offstyle="danger">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
            </div>
            @if( $isUpdate )
                <input type="hidden" name="active_section" value="{{ old('active_section', 0)}}">
                <input type="hidden" name="redirect_to_current" value="0">
            @endif

        </form>

@endsection

@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {


            function scroll_to_class(element_class, removed_height) {
                var scroll_to = $(element_class).offset().top - removed_height;
                if ($(window).scrollTop() !== scroll_to) {
                    $("html, body").stop().animate({ scrollTop: scroll_to }, 0);
                }
            }

            function bar_progress(progress_line_object, direction) {
                var number_of_steps = progress_line_object.data("number-of-steps");
                var now_value = progress_line_object.data("now-value");
                var new_value = 0;
                if (direction === "right") {
                    new_value = now_value + 100 / number_of_steps;
                } else if (direction === "left") {
                    new_value = now_value - 100 / number_of_steps;
                }
                progress_line_object
                    .attr("style", "width: " + new_value + "%;")
                    .data("now-value", new_value);
            }

            const fieldSettings = @json($fieldsJson); // loaded from controller
            const banksJson = @json( $groupedBanks ); // loaded from controller

            console.log(banksJson);

            function applyRegionSettings(regionId) {
                regionId = regionId.toString(); // <-- ensure string key
                const settings = fieldSettings[regionId] || {};

                $('.show_hide_field').each(function () {
                    const $wrapper = $(this);
                    const fieldName = $wrapper.data('field');

                    const config = settings[fieldName] || {visibility: 0, required: 0};

                    const input = $wrapper.find('input, select, textarea');
                    const requiredStar = $wrapper.find('.required-star');

                    // Show/hide whole wrapper
                    if (config.visibility == 1) {
                        $wrapper.show();
                    } else {
                        $wrapper.hide();
                    }

                    // Toggle required class and star
                    if (config.required == 1) {
                        input.addClass('required-field');
                        //input.prop('required', true);
                        requiredStar.show();
                    } else {
                        input.removeClass('required-field');
                        //input.prop('required', false);
                        requiredStar.hide();
                    }

                    if(input.hasClass('iti__search-input')){
                        input.removeClass('required-field');
                    }
                });

                loadBanksForRegion(regionId)
                toolTipReInitialize();
                select2Initialize();
            }

            const currentBankId = @json(old('bank_id', $row->bank_id ?? ''));
            function loadBanksForRegion(regionId) {
                const $bankSelect = $('#bank_id');
                const $bankSelectContainer = $bankSelect.parents('.selectBoxDropdown');
                const $customBankInput = $('#custom_bank_name');

                $bankSelect.empty().append('<option value="">Select a Bank</option>');

                const matchingBanks = banksJson.filter(bank => {
                    const regionIds = bank.regions.map(r => r.id);
                    return regionIds.includes(regionId);
                });

                if (matchingBanks.length > 0) {
                    matchingBanks.forEach(bank => {
                        const selected = bank.id === currentBankId ? 'selected' : '';
                        $bankSelect.append(`<option value="${bank.id}" ${selected}>${bank.name}</option>`);
                    });

                    $bankSelectContainer.show();
                    $bankSelect.show().select2();
                    $customBankInput.hide().val('');
                } else {
                    $bankSelectContainer.hide();
                    $bankSelect.hide().val('').trigger('change');
                    $customBankInput.show();
                }
            }



            jQuery(document).ready(function () {

                const regionModal = document.getElementById('regionModal'); // relatedTarget
                if(regionModal) {
                    hideBootstrapModel(regionModal, 'show');
                }

                applyRegionSettings($('#region_id').val() || '{{ isset($row) && $row->region_id ? $row->region_id : $currentRegion }}');

                // calculate basic + transport_allowance = gross
                $(".calculate-salary").on("keyup change", function () {
                    var gross = parseFloat($("#field_gross_salary").val()) || 0;

                    // Calculate based on percentages and round to the nearest whole number
                    var basic_salary = Math.round(gross * 0.6);
                    var housing_allowance = Math.round(gross * 0.3);
                    var other_allowance = Math.round(gross * 0.1);

                    // Update fields
                    $("#field_basic_salary").val(basic_salary);
                    $("#field_housing_allowance").val(housing_allowance);
                    $("#field_other_allowance").val(other_allowance);
                });

                document.querySelectorAll('.employee-form-steps').forEach(el => {
                    const steps = el.dataset.steps;
                    el.style.setProperty('--steps-count', steps);
                });


                // Form

                $(".employee-form fieldset:first").fadeIn("slow");

                $(document).on("focus", ".input-error", function () {
                    $(this).removeClass("input-error");
                });

                $('.employee-form .required-field').on('select2:select', function (e) {
                    $(this).removeClass("input-error");
                });




                $(".employee-form-step").on("click", function () {
                    var $this = $(this);

                    // Get the step index that was clicked
                    var clicked_step_index = $this.index() - 1;
                    // Get the current active step index
                    var current_active_step = $(".employee-form-step.active");
                    var current_active_step_index = current_active_step.index() - 1;


                    // Get the corresponding fieldset based on the clicked step index
                    var fieldset = $(".employee-form fieldset").eq(clicked_step_index);


                    // Fade out the current active fieldset and show the clicked step's fieldset
                    $(".employee-form fieldset:visible").fadeOut(400, function () {
                        fieldset.fadeIn(400);  // Show the clicked step's fieldset

                        // Change the step's icons
                        $(".employee-form-step").removeClass("active");
                        $this.addClass("active");

                        // Determine the direction for progress bar movement
                        var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");
                        var number_of_steps = progress_line.data("number-of-steps");

                        var new_value = 0;
                        var now_value = 100 / number_of_steps;
                        var jumpStep = 0;

                        // If clicked step index is greater than the current active step, move the progress bar left
                        // If clicked step index is less, move the progress bar right
                        if (clicked_step_index > current_active_step_index) {
                            jumpStep = clicked_step_index - 1;
                            new_value = (now_value * jumpStep) + 100 / number_of_steps;
                            progress_line.data("now-value", new_value);
                            bar_progress(progress_line, "right");
                        } else if (clicked_step_index < current_active_step_index) {
                            jumpStep = clicked_step_index + 1;
                            new_value = (now_value * jumpStep) + 100 / number_of_steps;
                            progress_line.data("now-value", new_value);
                            bar_progress(progress_line, "left");
                        }

                        // Scroll to the form's start
                        scroll_to_class($("body"), 0);
                    });
                });


                // next step
                $(".employee-form .btn-next").on("click", function () {
                    var parent_fieldset = $(this).parents("fieldset");
                    var next_step = true;
                    // navigation steps / progress steps
                    var current_active_step = $(this)
                        .parents(".employee-form")
                        .find(".employee-form-step.active");
                    var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");
                    if (parent_fieldset.find("input[name=basic_salary]").length) {
                        let basic_salary = $("input[name=basic_salary]").val();
                        if (
                            basic_salary == "" ||
                            basic_salary == 0 ||
                            basic_salary == 0.0
                        ) {
                            $(this).addClass("input-error");
                            next_step = false;
                        }
                    }
                    // basic salary validation

                    // fields validation
                    parent_fieldset.find(".required-field").each(function () {
                        const $input = $(this);
                        const value = ($input.val() || "").toString().trim();
                        if (value === "") {
                            $(this).addClass("input-error");
                            console.log(this);
                            next_step = false;
                        } else {
                            $(this).removeClass("input-error");
                        }
                    });
                    // fields validation

                    if (next_step) {
                        parent_fieldset.fadeOut(400, function () {
                            // change icons
                            current_active_step
                                .removeClass("active")
                                .addClass("activated")
                                .next()
                                .addClass("active");
                            // progress bar
                            bar_progress(progress_line, "right");
                            // show next step
                            $(this).next().fadeIn();
                            // scroll window to beginning of the form
                            scroll_to_class($("body"), 0);
                        });
                    }
                });

                // previous step
                $(".employee-form .btn-previous").on("click", function () {
                    // navigation steps / progress steps
                    var current_active_step = $(this)
                        .parents(".employee-form")
                        .find(".employee-form-step.active");
                    var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");

                    $(this)
                        .parents("fieldset")
                        .fadeOut(400, function () {
                            // change icons
                            current_active_step
                                .removeClass("active")
                                .prev()
                                .removeClass("activated")
                                .addClass("active");
                            // progress bar
                            bar_progress(progress_line, "left");
                            // show previous step
                            $(this).prev().fadeIn();
                            // scroll window to beginning of the form
                            scroll_to_class($("body"), 0);
                        });
                });

                // next step
                $(".employee-form .btn-update-next").on("click", function () {
                    var parent_fieldset = $(this).parents("fieldset");
                    var next_step = true;
                    // navigation steps / progress steps
                    var current_active_step = $(this)
                        .parents(".employee-form")
                        .find(".employee-form-step.active");
                    var progress_line = $(this).parents(".employee-form").find(".employee-form-progress-line");
                    if (parent_fieldset.find("input[name=basic_salary]").length) {
                        let basic_salary = $("input[name=basic_salary]").val();
                        if (
                            basic_salary == "" ||
                            basic_salary == 0 ||
                            basic_salary == 0.0
                        ) {
                            $(this).addClass("input-error");
                            next_step = false;
                        }
                    }
                    // basic salary validation

                    // fields validation
                    parent_fieldset.find(".required-field").each(function () {
                        if ($(this).val() === "") {
                            $(this).addClass("input-error");
                            console.log(this);
                            next_step = false;
                        } else {
                            $(this).removeClass("input-error");
                        }
                    });
                    // fields validation
                    if (next_step) {
                        var current_active_step_index = current_active_step.index();
                        let activeSection = document.querySelector('input[name="active_section"]');
                        let redirectToNext = document.querySelector('input[name="redirect_to_current"]');
                        if(activeSection)
                            activeSection.value = current_active_step_index ?? 0;
                        if(redirectToNext)
                            redirectToNext.value = 1;

                        $(".employee-form").addClass('no-need-required-fields-check');
                    }
                });

                $('button[type="submit"], input[type="submit"]').on("click", function () {
                    if(!$(this).hasClass('btn-update-next')) {
                        let activeSection = document.querySelector('input[name="active_section"]');
                        let redirectToNext = document.querySelector('input[name="redirect_to_current"]');

                        if (activeSection) {
                            activeSection.value = 0;
                        }

                        if (redirectToNext) {
                            redirectToNext.value = 0;
                        }
                    }
                });

                // submit
                $(".employee-form").on("submit", function (e) {
                    const $form = $(this);
                    let valid = false;
                    const submitButton = this.querySelector('button[type="submit"], input[type="submit"]');

                    if (submitButton) {
                        submitButton.disabled = true;
                    }

                    if (!$form.hasClass('no-need-required-fields-check')) {
                        $form.find(".required-field").each(function () {
                            const $input = $(this);

                            const value = ($input.val() || "").toString().trim();
                            if (value === "") {
                                e.preventDefault();
                                valid = true;

                                console.log($input);

                                // Find the closest section (fieldset) and its title
                                const $fieldset = $input.closest("fieldset");
                                const sectionTitle = $fieldset.find("h5").first().text().trim();

                                // Try to get the label text
                                let labelText = "";
                                const id = $input.attr("id");
                                if (id) {
                                    labelText = $(`label[for="${id}"]`).text().trim();
                                }

                                // Fallback if no label found — use name or placeholder
                                if (!labelText) {
                                    const rawName = $input.attr("name") || $input.attr("placeholder") || "This field";
                                    labelText = rawName
                                        .replace(/[_\-]+/g, " ") // Replace underscores/hyphens with space
                                        .replace(/\b\w/g, c => c.toUpperCase()); // Capitalize each word
                                }

                                // Remove * and extra space
                                labelText = labelText.replace(/\*/g, "").trim();

                                // Mark as error
                                $input.addClass("input-error");
                                $form.removeClass('was-validated');

                                // Show toast message
                                showToast(`Section "${sectionTitle}": "${labelText}" is required.`, 'error');

                                // Stop loop after first error
                                return false;
                            } else {
                                $input.removeClass("input-error");
                            }
                        });
                    }

                    if (valid) {
                        e.preventDefault();
                        if (submitButton) {
                            submitButton.disabled = false;
                        }
                    }

                });


                //show and hide disability input
                $(".disabilities_desc").parent().closest(".cust_border").hide();
                if ($("input[type=radio][name=is_disable]").val() == 1) {
                    $(".disabilities_desc").parent().closest(".cust_border").show();
                } else {
                    $(".disabilities_desc").parent().closest(".cust_border").hide();
                }
                $("input[type=radio][name=is_disable]").change(function () {
                    if (this.value == 1) {
                        $(".disabilities_desc").parent().closest(".cust_border").show();
                    } else if (this.value == 0) {
                        $(".disabilities_desc").parent().closest(".cust_border").hide();
                    }
                });

                //js for salary calculation on employee create
                $("#gross, .deductions, #tax").keyup(function (event) {
                    let gross_amount = $("#gross").val() ? $("#gross").val() : 0;
                    let basic_percent = $("#basic").data("amount");
                    if (basic_percent) {
                        let basic_amount = ((gross_amount * basic_percent) / 100).toFixed(
                            2
                        );
                        $("#basic").val(basic_amount);
                    }

                    $(".allowances").each(function () {
                        let percent = $(this).data("amount");
                        if (percent > 0) {
                            let amount = ((gross_amount * percent) / 100).toFixed(2);
                            $(this).val(amount);
                        }
                    });

                    var deduction_amount = 0;
                    $(".deductions").each(function () {
                        let percent = $(this).data("amount");
                        if (percent > 0) {
                            let amount = ((gross_amount * percent) / 100).toFixed(2);
                            $(this).val(amount);
                        }
                        deduction_amount =
                            parseInt(deduction_amount) + parseInt($(this).val());
                    });

                    let tax = $("#tax").data("amount");
                    if (tax) {
                        let tax_amount = ((gross_amount * tax) / 100).toFixed(2);
                        $("#tax").val(tax_amount);
                    }

                    var net_amount = (
                        parseInt(gross_amount) -
                        (deduction_amount + parseInt($("#tax").val()))
                    ).toFixed(2);
                    $("#net_salary").val(net_amount);
                });

                var duty_type = $("#duty_type").find(":selected").val();
                if (duty_type == 3) {
                    $(".show-hide-contractual").show();
                } else {
                    $(".show-hide-contractual").hide();
                }
                $("#duty_type").on("change", function () {
                    if (this.value == 3) {
                        $(".show-hide-contractual").show();
                    } else {
                        $("input.contractual").val("");
                        $(".show-hide-contractual").hide();
                    }
                });

                // Event listener for changes in the voltage
                $(document).on('change', 'select[name="region_id"]', function () {
                    if ($(this).val() === '') return;
                    let $thisForm = $(this).parents('form');
                    $thisForm = $($thisForm);
                    var url = "{!! $routeGetShiftsRoute !!}";
                    var data = {
                        'region_id': $(this).val()
                    };

                    const selectedRegion = $(this).val();
                    applyRegionSettings(selectedRegion);


                    if(regionModal) {
                        hideBootstrapModel(regionModal, 'hide');
                        $thisForm.find('select[name="region_id"]').val($(this).val())
                    }

                    var regionInput = $('[id="region_value"]', $thisForm);

                    if(regionInput){
                        const selectedText = $(this).find(':selected').text();
                        regionInput.val(selectedText.trim());
                    }

                    // Get the select element
                    var shiftSelect = $('select[name="shift_id"]', $thisForm);

                    // Disable the select box and show a loading option
                    shiftSelect.prop('disabled', true);
                    shiftSelect.html('<option>Loading...</option>');

                    var method = 'POST';

                    // Call the ajaxCall function with the data object
                    ajaxCall(data, method, url)
                        .done(function (response) {
                            if (response.success && response.data) {
                                // Clear any previous options except the "Choose variant" option
                                shiftSelect.html('<option value=""> Choose shift </option>');

                                // Loop through the response values and append them as options
                                $.each(response.data, function (key, value) {
                                    if (value) {
                                        console.log(value);
                                        shiftSelect.append($('<option>', {
                                            value: value.id, // You can set this as key or value as needed
                                            text: value.name
                                        }));
                                    }
                                });

                                // Enable the dropdown
                                shiftSelect.prop('disabled', false);
                            } else {
                                console.log('No values found');
                                shiftSelect.html('<option value=""> No shifts available </option>'); // Show no voltage message
                            }
                        }).fail(function (xhr, status, error) {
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
                });

                $(document).on('change', 'input[type="file"]', function () {
                    const $el = $(this);
                    const $maxFileSize = $el.data('max-size') ?? 1;
                    const $statusEl = $el.parents('.file-uploader').find('.status');
                    let file = this.files[0];

                    if (file) {
                        // Validate file type
                        let allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
                        if (!allowedTypes.includes(file.type)) {
                            showToast('Invalid file type. Please upload an image (JPG, PNG, GIF, WebP) or a PDF.', 'error');
                            $el.val(''); // Clear file input
                            $statusEl.text($statusEl.data('default-text'));
                            return;
                        }

                        // Validate file size (max 1MB)
                        if (file.size > $maxFileSize * 1024 * 1024) {
                            showToast('File is too large. Please upload a file below '+$maxFileSize+'MB.', 'error');
                            $statusEl.text($statusEl.data('default-text'));
                            return;
                        }

                        let reader = new FileReader();
                        reader.onload = function () {
                            // Display the file name instead of using an invalid property
                            $statusEl.removeClass('w-100 text-danger').addClass('w-100 text-success').text(file.name);
                        };

                        reader.readAsDataURL(file);
                    }
                });

                $('#profile_image').on('change', function () {
                    let file = this.files[0];
                    // let formData = new FormData();
                    // formData.append('profile_image', file);

                    if (file) {
                        // Validate file type
                        let allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                        if (!allowedTypes.includes(file.type)) {
                            $('.profile-upload .image-status').removeClass('text-success').addClass('text-danger').text('Invalid file type. Please upload an image (JPG, PNG, GIF, WebP).');
                            $('#profile_image').val('');
                            return;
                        }

                        // Validate file size (max 1MB)
                        if (file.size > 1 * 1024 * 1024) {
                            $('.profile-upload .image-status').removeClass('text-success').addClass('text-danger').text('File is too large. Please upload a file below 1MB.');
                            return;
                        }

                        let reader = new FileReader();
                        reader.onload = function (e) {
                            $('.avatar img').attr('src', e.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                });

                $(document).on('click', '.add_row_button', function(e) {
                    e.preventDefault();

                    const $currentCard = $(this).closest('.multi_row_container');

                    // Find the closest row
                    const $row = $(this).closest('.range.row');

                    // Clone the row
                    const $clonedRow = $row.clone();

                    // Clear the inputs in the cloned row
                    $clonedRow.find('input, select, textarea').val('');
                    $clonedRow.find('.status').text('');
                    $clonedRow.find('.old_copy_input').remove();
                    $clonedRow.find('.markRequired').addClass('required-field');
                    $row.find('.markRequired').addClass('required-field');

                    // Swap the button classes for cloned row
                    $row.find('.add_row_button').hide(); // Hide add button
                    $row.find('.delete_row_button').show(); // Show remove button
                    $clonedRow.find('.delete_row_button').show(); // Show remove button

                    // Append the cloned row after the current row
                    $row.after($clonedRow);
                    updateIndexes($currentCard);

                    toolTipReInitialize();
                });



                $(document).on('click', '.delete_row_button', function() {
                    // Remove the current row
                    const $currentCard = $(this).closest('.multi_row_container');
                    $(this).closest('.range.row').remove();

                    // Check if there's only one row left in the current card
                    const $rows = $currentCard.find('.range.row');

                    // If there's only one row left, hide the remove button
                    if ($rows.length === 1) {
                        $rows.find('.delete_row_button').hide();
                        $rows.find('.markRequired').removeClass('required-field input-error');
                    }

                    // Always show the add button in the last row of the current card
                    $rows.last().find('.add_row_button').show();
                    updateIndexes($currentCard);
                });

                // Initially hide the delete_row_button buttons in all cards
                @if(!isset($row))
                $('.delete_row_button').hide();
                @endif

                $(document).on('click', '.delete_copy', function() {
                    $(this).closest('.copyRow').remove();
                });

                function updateIndexes(currentCard) {
                    let docIndex = 0;
                    currentCard.find('.range.row').each(function() {
                        $(this).attr('id', `row_id_${docIndex}`);
                        $(this).find('input, label').each(function() {
                            let oldId = $(this).attr('id');
                            if (oldId) {
                                let newId = oldId.replace(/\d+$/, docIndex);
                                $(this).attr('id', newId);
                            }

                            let oldFor = $(this).attr('for');
                            if (oldFor) {
                                let newFor = oldFor.replace(/\d+$/, docIndex);
                                $(this).attr('for', newFor);
                            }

                            let oldName = $(this).attr('name');
                            if (oldName) {
                                let newName = oldName.replace(/\[\d+\]/, `[${docIndex}]`);
                                $(this).attr('name', newName);
                            }
                        });

                        docIndex++;
                    });
                }

                let activeSection = document.querySelector('input[name="active_section"]');
                if(activeSection) {
                    console.log(activeSection.value);
                    $(".employee-form-step").eq(activeSection.value).trigger('click')
                }
            }); // Ready

        }); // DOMContentLoaded
    </script>
@endsection
