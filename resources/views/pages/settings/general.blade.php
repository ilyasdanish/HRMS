@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="buttons">
            <a href="{{ route('settings.home') }}" class="btn btn-primary-soft"><i class="fa fa-house-chimney"></i> </a>
            @include('pages.settings.partials.nav', ['selectedText' => 'General'])
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
            @can( 'region-list' )
                <button class="nav-link" id="nav-region-tab" data-bs-toggle="tab" data-bs-target="#region" type="button" role="tab" aria-controls="nav-region" aria-selected="true">Region/Offices</button>
            @endcan
            @can( 'department-list' )
                <button class="nav-link" id="nav-department-tab" data-bs-toggle="tab" data-bs-target="#department" type="button" role="tab" aria-controls="nav-department" aria-selected="true">Departments</button>
            @endcan
            @can( 'position-list' )
                <button class="nav-link" id="nav-position-tab" data-bs-toggle="tab" data-bs-target="#position" type="button" role="tab" aria-controls="nav-position" aria-selected="true">Positions/Designations</button>
            @endcan
            @can( 'shift-list' )
                <button class="nav-link" id="nav-shift-tab" data-bs-toggle="tab" data-bs-target="#shift" type="button" role="tab" aria-controls="nav-shift" aria-selected="true">Times & Shifts</button>
            @endcan
            @can( 'leave-holiday-list' )
                <button class="nav-link" id="nav-holiday-tab" data-bs-toggle="tab" data-bs-target="#holiday" type="button" role="tab" aria-controls="nav-holiday" aria-selected="true">Public holidays</button>
            @endcan
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        @can( 'region-list' )
            <div class="tab-pane fade" id="region" role="tabpanel" aria-labelledby="nav-region-tab">
                @include('pages.settings.general.region')
            </div>
        @endcan
        @can( 'department-list' )
            <div class="tab-pane fade" id="department" role="tabpanel" aria-labelledby="nav-department-tab">
                @include('pages.settings.general.department')
            </div>
        @endcan
        @can( 'position-list' )
            <div class="tab-pane fade" id="position" role="tabpanel" aria-labelledby="nav-position-tab">
                @include('pages.settings.general.position')
            </div>
        @endcan
        @can( 'shift-list' )
            <div class="tab-pane fade" id="shift" role="tabpanel" aria-labelledby="nav-shift-tab">
                @include('pages.settings.general.shift')
            </div>
        @endcan
        @can( 'leave-holiday-list' )
            <div class="tab-pane fade" id="holiday" role="tabpanel" aria-labelledby="nav-holiday-tab">
                @include('pages.settings.general.holiday')
            </div>
        @endcan
    </div>

@endsection
