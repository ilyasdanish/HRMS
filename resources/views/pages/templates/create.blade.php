@extends('layouts.app')

@section('main-content')

    <form  action="{!! $routeSave !!}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="card" >
            <div class="card-header" >
                @if(isset($row->name))
                    <strong>Edit</strong> Template
                @else
                    <strong>Add New</strong> Template
                @endif

            </div>
            <div class="card-body card-block" >
                @csrf
                @if(isset($row) && $row->uuid)
                    <input type="hidden" name="row_id" value="{{$row->uuid}}">
                @endif
                <div class="form-group mb-3" >
                    <label for="template_name" class=" form-label">Template Name</label>
                    <input type="text" id="template_name" name="template_name" placeholder="Enter template name.." class="form-control" value="{!! $row->name ?? "" !!}" required>
                    <span class="help-block invalid-feedback">Please enter template name</span>
                </div>

                <div class="form-group mb-3" >
                    <label for="template_description" class=" form-label">Description</label>
                    <textarea id="template_description" name="template_description" rows="3" placeholder="Enter template description.." class="form-control">{!! $row->description ?? "" !!}</textarea>
                </div>

                <div class="form-group mb-3" >
                    <label for="type" class=" form-label">Template for</label>
                    <select name="type" class="form-control" id="type">
                        @foreach(['General', 'Survey', 'Newsletter'] as $type)
                            <option {{ !empty($row->type) &&  $type == $row->type ? 'selected' : ''}}>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="form-builder-Sections">
                    <ul class="custom-tab" id="tabs">
                            <li><a href="#form_builder">Form Builder</a></li>
                    </ul>
                    <div id="form_builder" class="fb-editor"></div>
                </div>

                <textarea class="sr-only" id="fields_data" name="fields_data"></textarea>
            </div>
            <div class="card-footer" >
                <button id="save-all" type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-dot-circle-o"></i> Save Template
                </button>
            </div>
        </div>

    </form>
@endsection

@section('custom-scripts-tail')
    <!-- formBuilder -->
    <link type="text/css" rel="stylesheet" href="https://code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css" />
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
                    {
                        type: 'radio-group',
                        label: 'Yes/No or NA',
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
                            },
                            {
                                label: 'NA',
                                value: 'NA',
                                selected: false
                            }
                        ]
                    },
                ],
                // subtypes: {
                //     text: ['dob', 'currency']
                // },
            };

            <?php if(isset($row->fields_data)):?>
                options.defaultFields = {!! $row->fields_data !!};
            // $(fbEditor).formBuilder(options);
            <?php endif?>

            var formBuilder = $(fbEditor).formBuilder(options);

            $fbSections.tabs();

            document.getElementById("save-all").addEventListener("click", function () {
                document.getElementById("fields_data").value = formBuilder.actions.getData('json', true);
            });

            // Bootstrap form validation
            const forms = document.getElementsByClassName('needs-validation');
            Array.prototype.forEach.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        });
    </script>
@endsection
