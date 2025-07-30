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
            @can( 'performance-activity-list' )
                @php
                    $tab = 'activity';
                    $tabTitle = 'Work Activity Report';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'performance-review-list' )
                @php
                    $tab = 'review';
                    $tabTitle = 'Performance Review';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        @can( 'performance-activity-list' )
            @php
                $tab = 'activity';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.performance.manager.{$tab}.index")
            </div>
        @endcan
{{--        @can( 'performance-review-list' )--}}
{{--            @php--}}
{{--                $tab = 'review';--}}
{{--            @endphp--}}
{{--            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">--}}
{{--                @include("pages.performance.manager.{$tab}.list")--}}
{{--            </div>--}}
{{--        @endcan--}}
    </div>

@endsection
@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
            });
        });
    </script>
@endsection
