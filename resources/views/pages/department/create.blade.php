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
                       href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i
                            class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" action="{{ $routeStore }}" class="needs-validation employee-form" enctype="multipart/form-data">
        <div class="card-body">
            @csrf
            @if( $isUpdate )
                @method('PUT')
            @endif
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" name="name" id="name" placeholder="Name" value="{{ $row->name ?? old('name') }}" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <label class="mb-3" for="parent_id">Parent Department:</label>
                        <div class="selectBoxDropdown" data-bs-ajax-url="<?php echo e($routeGetSelect2Route ?? ""); ?>" data-bs-ajax-method="GET">
                            <?php echo $__env->make('pages.department.partials.department_select', ['groupedDepartments' => $groupedDepartments, 'select_name' => 'parent_id'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-outline-success mt-2 mb-3"><i class="fa-solid fa-floppy-disk"></i> <?php echo e($isUpdate ? "Update" : "Submit"); ?></button>
        </div>
    </form>
</div>
@endsection
