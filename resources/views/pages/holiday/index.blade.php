@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">
            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <a  href="{{ route('leaves') }}" class="nav-link " id="nav-leaves-tab"  type="button" role="tab" aria-controls="nav-leaves" aria-selected="true">Overview</a>
            <a  href="{{ route('leaves') }}?calendar" class="nav-link " id="nav-calendar-tab"  type="button" role="tab" aria-controls="nav-calendar" aria-selected="true">Leave Calendar</a>
            <button class="nav-link active" id="nav-holidays-tab" data-bs-toggle="tab" data-bs-target="#holidays"  type="button" role="tab" aria-controls="nav-holidays" aria-selected="true">Holidays</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="holidays" role="tabpanel" aria-labelledby="nav-holidays-tab">
            @include('pages.settings.general.holiday')
        </div>
    </div>
@endsection
