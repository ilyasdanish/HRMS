@extends('layouts.app')

@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
                <div class="text-end">
                    <div class="actions">
                        <a class="btn btn-outline-secondary btn-sm mb-2"
                           href="{{ route('settings.payroll') }}"><i
                                class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ $routeStore }}" class="needs-validation employee-form" enctype="multipart/form-data">
            <div class="card-body">
                @csrf
                <input name="row_id" type="hidden" value="{{ $row->id ?? '' }}">
                <div class="row">
                    @include('pages.termination.type.partials.form')
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-outline-success mt-2 mb-3"><i class="fa-solid fa-floppy-disk"></i> <?php echo e($isUpdate ? "Update" : "Submit"); ?></button>
            </div>
        </form>
    </div>
@endsection
