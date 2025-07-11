@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @can('settings-payroll')
            <a href="{{ route('settings.payroll') }}" class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <span class="fa fa-money-bill  mt-3 p-3 border border-primary bg-primary fs-20 text-primary" style="--bs-bg-opacity: .1; --bs-border-opacity: .3;"></span>
                        <h5 class="card-title mt-3">Payroll</h5>
                        <p class="card-text text-muted">Add classifications specific to office locations as per country legislation.</p>
                    </div>
                </div>
            </a>
        @endcan
        @can('settings-recruitment')
            <a href="#" class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <span class="fa fa-search  mt-3 p-3 border border-primary bg-primary fs-20 text-primary" style="--bs-bg-opacity: .1; --bs-border-opacity: .3;"></span>
                        <h5 class="card-title mt-3">Recruitment</h5>
                        <p class="card-text text-muted">Add classifications specific to office locations as per country legislation.</p>
                    </div>
                </div>
            </a>
        @endcan
        @can('settings-general')
           <a href="{{ route('settings.general') }}" class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <span class="fa fa-gear  mt-3 p-3 border border-primary bg-primary fs-20 text-primary" style="--bs-bg-opacity: .1; --bs-border-opacity: .3;"></span>
                        <h5 class="card-title mt-3">General</h5>
                        <p class="card-text text-muted">Add classifications specific to office locations as per country legislation.</p>
                    </div>
                </div>
            </a>
        @endcan
        @can('settings-templates')
            <a href="{{ route('template.list') }}" class="col">
                <div class="card shadow">
                    <div class="card-body">
                    <span class="fa fa-folder-plus  mt-3 p-3 border border-primary bg-primary fs-20 text-primary" style="--bs-bg-opacity: .1; --bs-border-opacity: .3;"></span>
                        <h5 class="card-title mt-3">Templates</h5>
                        <p class="card-text text-muted">Add classifications specific to office locations as per country legislation.</p>
                    </div>
                </div>
            </a>
        @endcan
        @can('settings-notifications')
            <a href="#" class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <span class="fa fa-bell  mt-3 p-3 border border-primary bg-primary fs-20 text-primary" style="--bs-bg-opacity: .1; --bs-border-opacity: .3;"></span>
                        <h5 class="card-title mt-3">Notifications</h5>
                        <p class="card-text text-muted">Add classifications specific to office locations as per country legislation.</p>
                    </div>
                </div>
            </a>
        @endcan
        @can('settings-users-roles')
            <a href="{{ route('settings.users.roles') }}" class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <span class="fa fa-users-gear  mt-3 p-3 border border-primary bg-primary fs-20 text-primary" style="--bs-bg-opacity: .1; --bs-border-opacity: .3;"></span>
                        <h5 class="card-title mt-3">Users & Roles</h5>
                        <p class="card-text text-muted">Add classifications specific to office locations as per country legislation.</p>
                    </div>
                </div>
            </a>
        @endcan

    </div>
@endsection
