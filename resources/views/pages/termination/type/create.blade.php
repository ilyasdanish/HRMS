@extends('layouts.app')
@section('main-content')
<div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fs-17 fw-semi-bold mb-0"><?php echo e($pageTitle); ?></h6>
            </div>
            <div class="text-end">
                <div class="actions">
                    <a class="btn btn-outline-secondary btn-sm mb-2" href="<?php echo e($routeBackToList ?? 'javascript:history.go(-1);'); ?>"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
    <form method="POST" action="<?php echo e($routeStore); ?>" class="needs-validation">
        <div class="card-body">
            <?php echo csrf_field(); ?>
            <?php if( $isUpdate ): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" name="name" id="name" placeholder="Name" value="<?php echo e($row->name ?? ""); ?>" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <label for="details">Details:</label>
                        <input type="text" name="details" id="details" placeholder="Details" value="<?php echo e($row->name ?? ""); ?>" class="form-control" multiple  required>
                    </div>
                </div>
            </div>

            <div class="row my-2">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="form-group">
                        <label class="mb-2" for="status">Status:</label>
                        <div class="toggle-box">
                            <input type="checkbox"
                                   name="status"
                                   <?php echo e(isset($row->status) && $row->status ? "checked" : ""); ?>

                                   data-toggle="toggle"
                                   data-onvalue="1"
                                   data-offvalue="0"
                                   data-onlabel="Enable"
                                   data-offlabel="Disable"
                                   data-onstyle="success"
                                   data-offstyle="danger">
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
