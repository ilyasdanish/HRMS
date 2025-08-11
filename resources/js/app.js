import 'jquery';  // Make sure jQuery is loaded before DataTables

// Import jQuery
import $ from 'jquery';
window.$ = $;
window.jQuery = $;


import './bootstrap';
import * as bootstrap from 'bootstrap';
import '~resources/scss/app.scss';

// Import the intl-tel-input CSS
import 'intl-tel-input/build/css/intlTelInput.css';


import 'daterangepicker/daterangepicker.css';

// Import the intl-tel-input library
import intlTelInput from 'intl-tel-input';

import 'metismenu/dist/metisMenu.min.css'; // Optional: MetisMenu styles
import MetisMenu from 'metismenu';

import 'jszip';
import 'pdfmake'
import 'pdfmake/build/vfs_fonts.js';
import 'datatables.net-bs5';
import 'datatables.net-buttons-bs5';
import 'datatables.net-buttons';
import 'datatables.net-responsive-bs5';
import 'datatables.net-select-bs5';
import 'datatables.net-keytable-bs5';
import 'datatables.net-autofill-bs5';
import 'datatables.net-colreorder-bs5';
import 'datatables.net-searchbuilder-bs5';
import 'datatables.net-datetime';
import 'datatables.net-buttons/js/buttons.colVis.mjs';
import 'datatables.net-buttons/js/buttons.html5.mjs';
import 'datatables.net-buttons/js/buttons.print.mjs';
import 'datatables.net-colreorder-bs5';
import 'datatables.net-rowreorder-bs5';
import 'datatables.net-staterestore-bs5';


import swal from 'sweetalert2';
window.Swal = swal;

// Bridge Bootstrap 5 tooltips to jQuery
import { Tooltip } from 'bootstrap';


// Import Select2 CSS and JS

// Import Select2 JS
import select2 from 'select2';
select2($);


import 'bootstrap5-toggle/css/bootstrap5-toggle.min.css'; // Importing the toggle's CSS
import 'bootstrap5-toggle'; // Importing the toggle's JavaScript

import moment from 'moment';
import 'daterangepicker';

window.moment = moment; // Ensure Moment.js is globally available

import 'quill/dist/quill.snow.css';
import 'quill/dist/quill.js';

// Import specific custom files or dynamically load them
const customFiles = import.meta.glob('./custom/*.js');
for (const path in customFiles) {
    customFiles[path]();
}

import Paginator from './custom/paginator.js';
import Quill from "quill";

// Automatically include images, fonts, etc.
import.meta.glob([
    '../img/**',
    '../images/**',
    '../fonts/**',
]);

import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction'; // Optional

document.addEventListener('DOMContentLoaded', () => {
    new MetisMenu('#menu-id'); // Initialize MetisMenu for your menu element
});


$(document).ready(function () {
    console.log('Document Ready loaded');
    setTimeout(function () {
        $('html').removeClass('loader');
    }, 500);
    setTimeout(function () {
        // Initialize tooltips
        toolTipReInitialize();
        var toastElList = [].slice.call(document.querySelectorAll('.nonAjaxToast'))
        var toastOptions = {"closeButton":false,"debug":false,"newestOnTop":false,"progressBar":false,"positionClass":"toast-top-right","preventDuplicates":false,"onclick":null,"showDuration":"300","hideDuration":"1000","timeOut":"5000","extendedTimeOut":"1000","showEasing":"swing","hideEasing":"linear","showMethod":"fadeIn","hideMethod":"fadeOut"};

        if(toastElList) {
            toastElList.forEach(function (toastEl) {
                var toast = new bootstrap.Toast(toastEl)
                toast.show()
            });

        }

        // Initialize select2
        select2Initialize();

        // Initialize intlTelInput
        initializePhoneInput();

        // Initialize daterangepicker
        initializeDateRangePicker();

        // Initialize editor
        initializeQuillEditor();

        // Initializ Calendar
        calendarInitialize();


    }, 500)

    if ($(".needs-validation").length > 0) {
        formValidation();
    }

    // Handle the history back/forward case
    $(window).on('pageshow', function(event) {
        if (event.originalEvent.persisted) {
            $('html').removeClass('loader');
        }
    });


    if (typeof $.fn.tooltip !== 'function') {
        $.fn.tooltip = function (config) {
            return this.each(function () {
                new Tooltip(this, config);
            });
        };
    }

    $(document).on('mouseleave', '.note-btn', function () {
        // Remove if already opened tooltip
        $('.tooltip.show').remove();
    });


});

function initializeQuillEditor(){
    // Initialize Quill editors
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
        ['blockquote', 'code-block'],
        ['link', 'image', 'video', 'formula'],

        [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],
        [{ 'script': 'sub'}, { 'script': 'super' }],      // superscript/subscript
        [{ 'indent': '-1'}, { 'indent': '+1' }],          // outdent/indent
        [{ 'direction': 'rtl' }],                         // text direction

        [{ 'size': ['small', false, 'large', 'huge'] }],  // custom dropdown
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

        [{ 'color': [] }, { 'background': [] }],          // dropdown with defaults from theme
        [{ 'font': [] }],
        [{ 'align': [] }],

        ['clean']                                         // remove formatting button
    ];
    var quillNoteEl = Array.from(document.querySelectorAll('.quill-editor'));

    quillNoteEl.forEach(function (noteEl, index) {
        // Create a hidden textarea
        const textarea = document.createElement('textarea');
        textarea.style.display = 'none';
        textarea.name = noteEl.dataset.name || `quill_content_${index}`;
        noteEl.parentNode.appendChild(textarea);

        // Initialize Quill
        const quill = new Quill(noteEl, {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow',
        });

        // Sync content to hidden textarea on change
        quill.on('text-change', () => {
            textarea.value = quill.root.innerHTML;
        });
    });

}

function initializeDateRangePicker(){
    // reInitialize tooltips
    var dateRangeLists = Array.from(document.querySelectorAll('.bookingrange'));
    dateRangeLists.forEach(function (dateEl) {
        if($(dateEl).length > 0) {
            var start = moment().subtract(6, 'days');
            var end = moment();
            var preselectedRange = $(dateEl).val(); // Get current value of input
            if (preselectedRange) {
                var dates = preselectedRange.split(' - '); // Split input into start and end date
                if (dates.length === 2) {
                    start = moment(dates[0], 'MM/DD/YYYY');
                    end = moment(dates[1], 'MM/DD/YYYY');
                }
            }

            function booking_range(start, end) {
                $('span', dateEl).html(start.format('M/D/YYYY') + ' - ' + end.format('M/D/YYYY'));
            }

            $(dateEl).daterangepicker({
                startDate: start, // Default Start Date
                endDate: end, // Default End Date
                autoUpdateInput: true, // Ensure only one date is selectable
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Weekdays (Mon-Fri)': [
                        moment().startOf('week').add(1, 'days'), // Monday
                        moment().startOf('week').add(5, 'days')  // Friday
                    ],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'Last Month Last Week': [
                        moment().subtract(1, 'month').endOf('month').subtract(6, 'days'), // Last week's Monday
                        moment().subtract(1, 'month').endOf('month') // Last day of last month
                    ],
                    'This Year': [moment().startOf('year'), moment().endOf('year')],
                    'Next Year': [moment().add(1, 'year').startOf('year'), moment().add(1, 'year').endOf('year')]
                }
            }, booking_range);
            booking_range(start, end);
        }
    });

    // Date Range Picker




    if($('.daterange').length > 0) {
        $('.daterange').daterangepicker({
            autoUpdateInput: false,  // Prevents immediate update of input field
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Year': [moment().startOf('year'), moment().endOf('year')],
                'Next Year': [moment().add(1, 'year').startOf('year'), moment().add(1, 'year').endOf('year')]
            },
            locale: {
                cancelLabel: 'Clear'
            }
        });
        $('#daterange').on('input', function() {
            var textLength = $(this).val().length;
            $(this).css('width', (textLength + 10) + 'px'); // 10ch adds space for padding
        });

        // Event when the user selects a date
        $('.daterange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
        });

        // Event for clearing the selected date
        $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');  // Resets to placeholder
        });
    }


}

function toggleCheckboxInitialize(){
    document.querySelectorAll('input[type=checkbox][data-toggle="toggle"]').forEach(function (ele) {
        ele.bootstrapToggle();
    });
}

function toggleCheckbox(ele = null, state = 'on'){
    if(ele){
        // Trigger a change event if necessary for the toggle
        ele.bootstrapToggle(state); // Update the visual state of the toggle
    }
}

function select2Initialize(){

    // reInitialize tooltips
    var select2Lists = Array.from(document.querySelectorAll('.select2'));
    select2Lists.forEach(function (select2El) {
        var parentModel = $(select2El).parent();
        var placeholder = $(select2El).attr('placeholder');
        var allowClear = $(select2El).attr('allowClear') || true;
         $(select2El).select2({
            placeholder: placeholder ?? 'Select an option',
            allowClear: allowClear,
            dropdownParent: parentModel,
            minimumResultsForSearch: 10 // at least 10 results must be displayed
        });
    });
}

function calendarInitialize(){

    // reInitialize calendar
    const calendars = Array.from(document.querySelectorAll('.calendar'));

    console.log(calendars);
    calendars.forEach(function (calendarEl) {
        if (calendarEl) {
            const url = calendarEl.getAttribute('data-url') || 'dashboard/department-leaves';
            const calendarTitle = calendarEl.getAttribute('data-title') || 'Calendar';
            const calendar = new Calendar(calendarEl, {
                plugins: [dayGridPlugin],
                initialView: 'dayGridMonth',
                events: url,
                // header: {
                //     left: 'prev,next',
                //     center: 'title',
                //     right: 'month,agendaWeek,agendaDay,listWeek'
                // },

                headerToolbar: {
                    end: 'prev,next',  // arrows on the left or right
                    center: 'title',     // title in the center
                    start: ''              // keep empty or use extra buttons if needed
                },

                eventContent: function(arg) {
                    console.log(arg.event);
                    return {
                        html: `<div style="font-size: 0.85em; --bs-bg-opacity: 0.4;" class="bg-primary text-dark" ><span style=" background: var(--bs-primary); border-radius: 50%; width: 8px; height: 8px; display: inline-block; margin-right: 4px; margin-left: 4px;"></span>${arg.event.title}</div>`
                    };
                },
                datesSet: function(dateInfo) {
                    const monthYear = new Date(dateInfo.start).toLocaleString('default', { month: 'long', year: 'numeric' });
                    const customTitle = `<span class="text-primary">${calendarTitle}</span> Leave Calendar • ${monthYear}`;


                    const titleEl = calendarEl.closest('.fc').querySelector('.fc-toolbar-title');
                    if (titleEl) {
                        titleEl.innerHTML  = customTitle;
                    }

                    // ✅ Customize buttons here after each render
                    const prevBtn = calendarEl.querySelector('.fc-prev-button');
                    const nextBtn = calendarEl.querySelector('.fc-next-button');

                    [prevBtn, nextBtn].forEach(btn => {
                        //btn.className = ''; // remove all classes
                        btn.classList.remove('fc-button-primary'); // your custom classes
                    });

                    prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
                    nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
                },
                // ✅ Add class to weekends
                dayCellDidMount: function(info) {
                    const date = info.date;
                    const day = date.getDay(); // 0 = Sunday, 6 = Saturday

                    if (day === 0 || day === 6) {
                        info.el.classList.add('bg-light');
                        info.el.classList.add('bg-opacity-50');
                    }
                }
            });

            calendar.render();
            // const buttons = calendarEl.querySelectorAll('.fc-button');
            // buttons.forEach(function (button){
            //     button.classList.remove('fc-button-primary');
            // });
            // calendarEl.querySelector('.fc-prev-button').innerHTML = '<i class="fas fa-chevron-left"></i>';
            // calendarEl.querySelector('.fc-next-button').innerHTML = '<i class="fas fa-chevron-right"></i>';
        }
    });
}

function toolTipReInitialize(){
    // Remove if already opened tooltip
    $('.tooltip.show').remove();
    // reInitialize tooltips
    var tooltipTriggerList = Array.from(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new Tooltip(tooltipTriggerEl); // Initialize tooltip
    });
}

function initializePhoneInput(){
    // Initialize
    var phoneList = Array.from(document.querySelectorAll('input[type="tel"]'));
    // Error map for phone validation
    const phoneErrorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

    let forms = new Set(); // To avoid adding multiple event listeners to the same form

    phoneList.forEach(function (phoneEl) {
        let iti = null;
        iti = intlTelInput(phoneEl, {
            initialCountry: "auto",
            separateDialCode: true,
            strictMode: true,
            hiddenInput: function(telInputName) {
                return {
                    phone: phoneEl.getAttribute('name'),
                    country: phoneEl.getAttribute('name') + "_country_code"
                };
            },
            loadUtilsOnInit: () => import("intl-tel-input/utils"),
            geoIpLookup: function (success, failure) {
                fetch("https://ipapi.co/json")
                    .then((res) => res.json())
                    .then((data) => success(data.country_code))
                    .catch(() => failure());
            },
        });

        // Function to validate phone input
        const validatePhone = () => {
            console.log("validating phone", phoneEl);
            phoneEl.classList.remove("is-invalid", "is-valid");
            if (phoneEl.value.trim()) {
                if (!iti.isValidNumber()) {
                    phoneEl.classList.add("is-invalid");
                    const errorCode = iti.getValidationError();
                    const errorMessage = phoneErrorMap[errorCode] || "Invalid number";
                    phoneEl.setCustomValidity(errorMessage);
                } else {
                    phoneEl.classList.add("is-valid");
                    phoneEl.setCustomValidity("");
                }
            } else {
                phoneEl.setCustomValidity("");
            }

            // Update hidden inputs
            iti.hiddenInput.value = iti.getNumber();
            iti.hiddenInputCountry.value = iti.getSelectedCountryData().dialCode;
        };

        phoneEl.addEventListener("blur", validatePhone);
        phoneEl.addEventListener("input", validatePhone);
        // Ensure only one event listener is added per form
        if (phoneEl.form && !forms.has(phoneEl.form)) {
            forms.add(phoneEl.form);
            phoneEl.form.addEventListener("submit", function(event) {
                // Validate all phone inputs
                phoneList.forEach(input => {
                    input.dispatchEvent(new Event("blur"));
                });

                // Check if any input is invalid
                if (phoneList.some(input => input.classList.contains("is-invalid"))) {
                    event.preventDefault();
                }
            });
        }

    });
}


function showToast(message, type){
    var toastElList =[].slice.call(document.querySelectorAll('.ajaxToast'))
    if(toastElList) {
        toastElList.forEach(function (toastEl) {
            toastEl.querySelector('.toast-body').innerHTML = message;
            if (type == 'success' || type == 'Success') {
                //console.log('Toast: success');
                $(toastEl).removeClass('bg-danger').addClass('bg-success');
            } else {
                //console.log('Toast: error');
                $(toastEl).removeClass('bg-success').addClass('bg-danger');
            }
            var toast = new bootstrap.Toast(toastEl)
            toast.show();
        });

    }
}

function hideBootstrapModel(modelEl, state = 'show') {
    if (modelEl) {
        let modal = bootstrap.Modal.getInstance(modelEl);

        // If modal instance doesn't exist, create it
        if (!modal) {
            modal = new bootstrap.Modal(modelEl);
        }

        if (state === 'show') {
            modal.show();
        } else if (state === 'hide') {
            modal.hide();
        } else {
            modal.toggle();
        }
    }
}


// AJAX call as a Promise
function ajaxCall(data, method, url, processData = true, contentType = 'application/x-www-form-urlencoded') {
    // Ensure the data is an object
    if (typeof data !== 'object') {
        showToast('The data parameter must be an object', 'error');
        throw new TypeError('The data parameter must be an object');
    }

    // Ensure method is a valid HTTP method
    const validMethods = ['GET', 'POST', 'PUT', 'DELETE'];
    if (!validMethods.includes(method.toUpperCase())) {
        showToast('Invalid HTTP method', 'error');
        throw new TypeError('Invalid HTTP method');
    }

    // Adjust settings for FormData (file uploads)
    if (data instanceof FormData) {
        processData = false;
        contentType = false; // Let the browser set the correct content type
    }

    return $.ajax({
        url: url,
        method: method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        data: data,
        processData: processData, // Handle FormData correctly
        contentType: contentType, // Ensure correct content type for file uploads
    }).catch(function (error) {
        console.error('AJAX error:', error);
        showToast(`AJAX error: ${error}`, 'error'); // Fix string interpolation
        throw error; // Rethrow error for further handling
    });
}

function handleAjaxError(xhr, status, error) {
    $('html').removeClass('loader');
    console.log('handleAjaxError function called');
    let message = 'Something went wrong!';

    try {
        // 🔐 401 Unauthorized – session expired or unauthenticated
        if (xhr.status === 401) {
            message = 'Session expired. Please log in again.';
            showToast(message, 'warning');
            setTimeout(() => {
                window.location.href = '/login'; // Update with your login route if needed
            }, 2000);
            return;
        }

        // 🔁 419 Page Expired – usually CSRF mismatch (Laravel)
        if (xhr.status === 419) {
            message = 'Page expired. Refreshing...';
            showToast(message, 'warning');
            setTimeout(() => {
                location.reload();
            }, 2000);
            return;
        }

        // ❌ 422 Validation Errors
        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            const errors = xhr.responseJSON.errors;
            for (const field in errors) {
                const fieldMessages = Array.isArray(errors[field])
                    ? errors[field].join(', ')
                    : String(errors[field]);
                showToast(`Error: ${fieldMessages}`, 'error');
            }
            return;
        }

        // 🔒 403 Forbidden
        if (xhr.status === 403) {
            message = xhr.responseJSON?.message || 'You do not have permission to perform this action.';
            showToast(message, 'warning');
            return;
        }

        // 📦 413 Payload Too Large
        if (xhr.status === 413) {
            message = 'The uploaded file is too large. Please upload a smaller file.';
            showToast(message, 'error');
            return;
        }

        // ⚠️ Other errors
        if (xhr.responseJSON?.message) {
            message = xhr.responseJSON.message;
        } else if (xhr.responseText) {
            try {
                const parsed = JSON.parse(xhr.responseText);
                message = parsed.message || JSON.stringify(parsed);
            } catch (parseErr) {
                message = xhr.responseText;
            }
        } else if (error) {
            message = error;
        }
    } catch (e) {
        console.error('Error parsing error response:', e);
    }

    console.error('AJAX Error:', message);
    showToast(message, 'error');
}

document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function () {
        const files = Array.from(this.files);
        if (!files.length) return;

        const maxMB = parseFloat(this.getAttribute('max-file-size')) || 4;
        const maxSize = maxMB * 1024 * 1024;

        let allValid = true;

        for (const file of files) {
            if (file.size > maxSize) {
                showToast(`"${file.name}" is too large. Max size: ${maxMB} MB.`, 'error');
                allValid = false;
                break;
            }
        }

        if (!allValid) {
            this.value = ''; // Reset file input
        }
    });
});





function arrayToJson(form) {
    var data = $(form).serializeArray();
    var indexed_array = {};

    $.map(data, function (n, i) {
        indexed_array[n['name']] = n['value'];
    });

    return indexed_array;
}


function refreshSelect2(){
    var select2Elements = document.querySelectorAll('.selectBoxDropdown');
    Array.prototype.forEach.call(select2Elements, function (select2El) {
        var ajaxUrl = select2El.getAttribute('data-bs-ajax-url');
        var ajaxData = select2El.getAttribute('data-bs-ajax-data') ?? {};
        var ajaxMethod = select2El.getAttribute('data-bs-ajax-method') ?? "POST";

        if(!ajaxUrl) return;

        ajaxCall(ajaxData, ajaxMethod, ajaxUrl)
            .done((response) => {
                select2El.innerHTML = response.html;
            })
            .fail((xhr, status, error) => {
                console.error('Error:', error);
                showToast('Error: ' . error, 'error');
            });
    });
}


$(document).ready(function () {

    if ($('#back-to-top').length) {
        $('#back-to-top').on('click', function (e) {
            e.preventDefault();
            $('html,body').animate({
                scrollTop: 0
            }, 900);
        });
    }
});

function formValidation() {

    var forms = document.querySelectorAll('.needs-validation');


    Array.prototype.forEach.call(forms, function (form) {

        form.addEventListener('submit', function (event) {
           // $('html').addClass('loader');

            let failed = false;

            var submitButton = form.querySelector('button[type="submit"], input[type="submit"]');

            if (submitButton) {
                submitButton.disabled = true;
            }

            $(".checkbox-required").each(function(){
                let $checkboxGroup = $(this);
                if($("[type='checkbox']:checked" , $checkboxGroup).length == 0){
                    $("[type='checkbox']" , $checkboxGroup).attr('required', true);
                    failed = true;
                }else{
                    $("[type='checkbox']" ,$checkboxGroup).attr('required', false);
                }
            });

            if (form.checkValidity() === false) {
                failed = true;
            }

            if (failed == true) {
                //$('html').removeClass('loader');
                event.preventDefault();
                event.stopPropagation();

                if (submitButton) {
                    submitButton.disabled = false;
                }

                console.log('please add the required fields');
            }

            form.classList.add('was-validated');
        }, false);
    });
}

// Function to format Date to d M Y (e.g., 08 May 2025)
function formatDateToD_M_Y(date) {
    const day = String(date.getDate()).padStart(2, '0');
    const month = date.toLocaleString('default', { month: 'short' });
    const year = date.getFullYear();
    return `${day} ${month} ${year}`;
}

// Function to compare dates in d M Y format
function isWithinDateRange(rowDateStr, startDateStr, endDateStr) {
    const rowDate = parseDateFromD_M_Y(rowDateStr);
    const startDate = parseDateFromD_M_Y(startDateStr);
    const endDate = parseDateFromD_M_Y(endDateStr);

    // Return true if rowDate is within the range
    return rowDate >= startDate && rowDate <= endDate;
}

// Function to parse d M Y format to a Date object
function parseDateFromD_M_Y(dateStr) {
    const [day, month, year] = dateStr.split(' ');

    // Month names to index mapping
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const monthIndex = monthNames.indexOf(month);

    // Return a Date object in yyyy-mm-dd format for comparison
    return new Date(`${year}-${String(monthIndex + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`);
}

// Function to generate an array of dates between startDate and endDate
function generateDateArray(startDate, endDate) {
    let dateArray = [];
    let currentDate = new Date(startDate);

    // Generate an array of individual dates between startDate and endDate
    while (currentDate <= endDate) {
        dateArray.push(new Date(currentDate));  // Push a new Date to avoid mutating the same object
        currentDate.setDate(currentDate.getDate() + 1);  // Increment the date by 1
    }

    return dateArray;
}

function paginatorInitialize(containerSelector, itemsPerPage = 10, paginationWrapper, infoSelector = ''){
    // Initialize
    new Paginator({
        containerSelector: containerSelector,
        itemsPerPage: itemsPerPage,
        paginationWrapper: paginationWrapper,
        infoSelector: infoSelector
    });
}

// Attach it to the global window object
window.select2Initialize = select2Initialize;
window.toolTipReInitialize = toolTipReInitialize;
window.ajaxCall = ajaxCall;
window.handleAjaxError = handleAjaxError;
window.showToast = showToast;
window.hideBootstrapModel = hideBootstrapModel;
window.formValidation = formValidation;
window.arrayToJson = arrayToJson;
window.refreshSelect2 = refreshSelect2;
window.toggleCheckbox = toggleCheckbox;
window.toggleCheckboxInitialize = toggleCheckboxInitialize;
window.initializeDateRangePicker = initializeDateRangePicker;
window.formatDateToD_M_Y = formatDateToD_M_Y;
window.isWithinDateRange = isWithinDateRange;
window.parseDateFromD_M_Y = parseDateFromD_M_Y;
window.generateDateArray = generateDateArray;
window.paginatorInitialize = paginatorInitialize;
window.calendarInitialize = calendarInitialize;
// Then expose a global initializer if needed:
window.Paginator = Paginator;
