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
            <button class="nav-link active" id="nav-overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="nav-overview-tab">
            <div class="row mt-3">
                <div class="col-12 col-sm-4 col-lg-3"></div>
            </div>
            @include('pages.performance.employee.activities')
            @include('pages.performance.employee.my-reviews')
            @include('pages.performance.employee.review-feedbacks')
        </div>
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
