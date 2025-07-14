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
        <div class="nav nav-tabs mb-3 dataTableTabs" id="nav-tab" role="tablist">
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
            @can( 'leave-type-list' )
                @php
                    $tab = 'leave';
                    $tabTitle = 'Leave Categories';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'expense-category-list' )
                @php
                    $tab = 'expense-category';
                    $tabTitle = 'Expense Categories';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
            @can( 'bank-list' )
                @php
                    $tab = 'banks';
                    $tabTitle = 'Bank/other institutions';
                @endphp
                <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
            @endcan
                @can( 'termination-type-list' )
                    @php
                        $tab = 'termination-type';
                        $tabTitle = 'Termination Categories';
                    @endphp
                    <button class="nav-link" id="nav-{{ $tab }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $tab }}" type="button" role="tab" aria-controls="nav-{{ $tab }}" aria-selected="true">{{ $tabTitle }}</button>
                @endcan
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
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
        @can( 'leave-type-list' )
            @php
                $tab = 'leave';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.settings.payroll.{$tab}")
            </div>
        @endcan
        @can( 'expense-category-list' )
            @php
                $tab = 'expense-category';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.settings.payroll.{$tab}")
            </div>
        @endcan
        @can( 'bank-list' )
            @php
                $tab = 'banks';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.settings.payroll.{$tab}")
            </div>
        @endcan
        @can( 'termination-type-list' )
            @php
                $tab = 'termination-type';
            @endphp
            <div class="tab-pane fade" id="{{ $tab }}" role="tabpanel" aria-labelledby="nav-{{ $tab }}-tab">
                @include("pages.settings.payroll.{$tab}")
            </div>
        @endcan
    </div>

@endsection

