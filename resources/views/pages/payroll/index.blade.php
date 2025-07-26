@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
            @can( 'payroll-generate-salary-list' )
                @php
                    $tab = 'salaries';
                    $tabTitle = 'Payroll History';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'payroll-items-list' )
                @php
                    $tab = 'items';
                    $tabTitle = 'Payroll Items';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'expenses-list' )
                @php
                    $tab = 'expenses';
                    $tabTitle = 'Expenses';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'payroll-salary-advance-list' )
                @php
                    $tab = 'advance';
                    $tabTitle = 'Advance Salaries';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'gratuity-list' )
                @php
                    $tab = 'gratuity';
                    $tabTitle = 'Gratuity Funds';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        @can( 'payroll-generate-salary-list' )
            @php
                $tab = 'salaries';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.payroll.{$tab}.index")
            </div>
        @endcan
        @can( 'payroll-items-list' )
            @php
                $tab = 'items';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.payroll.{$tab}.list")
            </div>
        @endcan
        @can( 'expenses-list' )
            @php
                $tab = 'expenses';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.payroll.{$tab}.list")
            </div>
        @endcan
        @can( 'payroll-salary-advance-list' )
            @php
                $tab = 'advance';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.payroll.{$tab}.list")
            </div>
        @endcan
        @can( 'gratuity-list' )
            @php
                $tab = 'gratuity';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.payroll.{$tab}.list")
            </div>
        @endcan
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
        });
    });
</script>
@endsection
