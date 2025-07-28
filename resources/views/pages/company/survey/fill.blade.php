@extends('layouts.app')
@section('main-content')
    <a class="btn btn-primary-soft btn-sm mb-2" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
            class="fa fa-arrow-left"></i> Back</a>
    <form method="POST" action="{{ route('surveys.submit', [$assignment->uuid]) }}" class="card mx-auto needs-validation" style="max-width: 1000px;" enctype="multipart/form-data"  novalidate>
        @csrf
        <div class="card-header border-0 p-4 bg-transparent d-flex justify-content-between">
            <h2 class="fs-18">{{ $survey->title }}</h2>
            <div class="rounded-pill border px-3 py-1 text-uppercase text-muted">
                <span class="fa fa-comment-dots"></span> Survey
            </div>
        </div>
        <div class="card-body px-4 pb-4">
            @foreach(json_decode($formData) as $field)
                @if($field->type == 'header')
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="">
                                <{!! $field->subtype !!}> {!! $field->label !!} </{!! $field->subtype !!}>
                            </div>
                        </div>
                    </div>
                 @endif

                @if($field->type == 'paragraph')
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="">
                                <{!! $field->subtype !!}> {!! $field->label !!} </{!! $field->subtype !!}>
                            </div>
                        </div>
                    </div>
               @endif

                @if($field->type == 'text' || $field->type == 'date' || $field->type == 'file' || $field->type == 'textarea')
                    @php
                        $answerValue = $field->value??"";
                    @endphp
                    <div class="form-group mb-2">
                        <label for="{!! $field->name !!}"
                               class="form-control-label">{!! $field->label !!} {!! $field->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                        <div class="mb-2 ">
                            @if($field->type == 'textarea')
                                <textarea id="{!! $field->name !!}" name="{!! $field->name !!}" rows="3"
                                          maxlength="{!! $field->maxlength ?? "" !!}"
                                          placeholder="{!! $field->placeholder ?? "" !!}"
                                          class="{!! $field->className ?? "" !!} form-control js-textarea" {!! $field->required ? 'required' : '' !!}>{!! $answerValue !!}</textarea>
                                @if( !empty( $field->maxlength ) )
                                    <small class="form-text text-muted char-count pull-right">0/{!! $field->maxlength !!}</small>
                                @endif

                            @elseif($field->type == 'file')
                                <input id="{!! $field->name !!}" name="{!! $field->name !!}[]" type="{!! $field->type !!}"
                                       {!! $field->multiple ? 'multiple' : '' !!}  class="{!! $field->className ?? "" !!} form-control" {!! $field->required ? 'required' : '' !!}>
                            @else
                                <input value="{!! $answerValue !!}" id="{!! $field->name !!}" name="{!! $field->name !!}"
                                       maxlength="{!! $field->maxlength ?? "" !!}" type="{!! $field->subtype !!}"
                                       placeholder="{!! $field->placeholder ?? "" !!}"
                                       class="{!! $field->className ?? "" !!} form-control" {!! $field->required ? 'required' : '' !!}>
                            @endif
                        </div>
                        @if( $field->type == 'file' && !empty($answerValue))
                            <div class="upload_gallery d-flex flex-wrap justify-content-center gap-3 mb-0">
                                @foreach(json_decode($answerValue) as $fileValue)
                                    <a href="{{ asset('images/' . $fileValue) }}" target="_blank">
                                        <img src="{{ asset('images/' . $fileValue) }}" class="upload_img m-2" alt="{{ $fileValue }}"
                                             width="80"/>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
                @if( $field->type == 'select' )
                    @php
                        $answerValue = $field->value??"";
                    @endphp
                    <div class="form-group mb-2">
                        <label for="{!! $field->name !!}"
                               class="form-control-label">{!! $field->label !!} {!! $field->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                        <div class="mb-2 ">
                            <select class="js-select2 select2 form-control {!! $field->className ?? "" !!} " id="{!! $field->name !!}"
                                    {!! $field->multiple ? 'multiple' : '' !!}  name="{!! $field->name !!}" {!! $field->required ? 'required' : '' !!}>
                                <option value="">Select</option>
                                @foreach($field->values as $option)
                                    @if(($option->selected && (empty($answerValue))) || (!empty($answerValue) && (is_array($answerValue) && in_array( $option->value, json_decode($answerValue)) || (!is_array($answerValue) && $answerValue == $option->value))))
                                        <option value="{{$option->value}}" selected>{{$option->label}}</option>
                                    @else
                                        <option value="{{$option->value}}">{{$option->label}}</option>
                                    @endif
                                @endforeach
                            </select>
                            <div class="dropDownSelect2"></div>
                            <span class="help-block invalid-feedback">Please select {!! $field->label !!}</span>
                        </div>
                    </div>
                @endif

                @if($field->type == 'checkbox-group')
                    @php
                        $answerValue = $field->value??"";
                    @endphp
                    <div class="form-group mb-2">
                        <label for="{!! $field->name !!}"
                               class="form-control-label">{!! $field->label !!} {!! $field->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                        <div class="{!! $field->required ? 'checkbox-required' : '' !!}">
                            @foreach($field->values as $option)
                                <div class="form-check  form-check-inline">
                                    @if($option->selected || (isset($answerValue) && !empty($answerValue) && in_array( $option->value, json_decode($answerValue))))
                                        <input class="form-check-input" name="{!! $field->name !!}[]"
                                               id="{!! $field->name !!}--{{$option->value}}" type="checkbox"
                                               value="{{$option->value}}" checked/>
                                        <label class="form-check-label"
                                               for="{!! $field->name !!}--{{$option->value}}">{{$option->label}} </label>
                                    @else
                                        <input class="form-check-input" name="{!! $field->name !!}[]"
                                               id="{!! $field->name !!}--{{$option->value}}" type="checkbox"
                                               value="{{$option->value}}"/>
                                        <label class="form-check-label"
                                               for="{!! $field->name !!}--{{$option->value}}">{{$option->label}} </label>
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>
                @endif

                @if($field->type == 'radio-group')
                    @php
                        $answerValue = $field->value??"";
                    @endphp
                    <div class="form-group mb-2">
                        <label for="{!! $field->name !!}"
                               class="form-control-label">{!! $field->label !!} {!! $field->required ? '<span class="required text-danger">*</span>' : '' !!}</label>
                        <div class="">
                            @foreach($field->values as $option)
                                <div class="form-check  form-check-inline">
                                    @if($option->selected || ( isset($answerValue) && $answerValue == $option->value))
                                        <input class="form-check-input" name="{!! $field->name !!}"
                                               id="{!! $field->name !!}--{{$option->value}}" type="radio" value="{{$option->value}}"
                                               checked {!! $field->required ? 'required' : '' !!}/>
                                        <label class="form-check-label"
                                               for="{!! $field->name !!}--{{$option->value}}">{{$option->label}} </label>
                                    @else
                                        <input class="form-check-input" name="{!! $field->name !!}"
                                               id="{!! $field->name !!}--{{$option->value}}" type="radio"
                                               value="{{$option->value}}" {!! $field->required ? 'required' : '' !!}/>
                                        <label class="form-check-label"
                                               for="{!! $field->name !!}--{{$option->value}}">{{$option->label}} </label>
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>
                @endif
            @endforeach
        </div>
        <div class="card-footer text-end border-0 bg-transparent">
            <a class="btn btn-light btn-sm mb-2 me-2" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}">Cancel</a>
            <button type="submit" class="btn btn-sm btn-primary mt-2 mb-3">Submit Survey</button>
        </div>
    </form>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                $('.js-textarea[maxlength]').each(function() {
                    const $textarea = $(this);
                    const maxLength = $textarea.attr('maxlength');
                    const $charCount = $textarea.next('.char-count');

                    const updateCharCount = () => {
                        const currentLength = $textarea.val().length;
                        $charCount.text(`${currentLength}/${maxLength}`);
                    };

                    $textarea.on('input', updateCharCount);

                    // Initialize the character count on page load
                    updateCharCount();
                });

                // const textareas = document.querySelectorAll('.js-textarea');
                //
                // textareas.forEach(function(textarea) {
                //     textarea.addEventListener('input', function() {
                //         // Reset height to auto to allow shrinking when content is deleted
                //         this.style.height = 'auto';
                //         // Set height based on scrollHeight (content's height)
                //         this.style.height = this.scrollHeight + 20 + 'px';
                //     });
                //
                //     // Trigger resize on page load in case there's default text
                //     window.addEventListener('load', function() {
                //         textarea.style.height = 'auto';
                //         textarea.style.height = textarea.scrollHeight + 20 + 'px';
                //     });
                // });

            });
        });
    </script>
@endsection
