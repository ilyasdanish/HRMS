@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="buttons">
            <a href="{{ route('settings.home') }}" class="btn btn-primary-soft"><i class="fa fa-house-chimney"></i> </a>
            @include('pages.settings.partials.nav', ['selectedText' => 'Payroll'])
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 settings" id="nav-tab" role="tablist">
            @can( 'classification-list' )
                @php
                $tab = 'classifications';
                $tabTitle = 'Classifications';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'cost-center-list' )
                @php
                    $tab = 'cost-center';
                    $tabTitle = 'Cost centers';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
        </div>
    </nav>
    <div class="tab-content settings" id="nav-tabContent">
        @can( 'classification-list' )
            @php
                $tab = 'classifications';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.settings.payroll.{$tab}")
            </div>
        @endcan
        @can( 'cost-center-list' )
            @php
                $tab = 'cost-center';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.settings.payroll.{$tab}")
            </div>
        @endcan
    </div>

@endsection

@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                 // Remove 'active' class from all tabs and tab panes
                $('.settings .nav-link').removeClass('active');
                $('.settings .tab-pane').removeClass('show active');

                // Add 'active' class to the first tab and its corresponding tab-pane
                $('.settings .nav-link').first().addClass('active');
                $('.settings .tab-pane').first().addClass('show active');
            });

        });
    </script>
@endsection
