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
        <div class="card-body">
            <form method="POST" action="{{ $routeStore }}" class="needs-validation employee-form" enctype="multipart/form-data">
                @csrf
                @if( $isUpdate )
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="name" class="col-lg-3 col-form-label ps-0 name">
                                Name
                                <span class="text-danger">*</span>
                            </label>

                            <div class="col-lg-9">
                                <input type="text" name="name" id="name" value="{{ old('name',  $row->name ?? '') }}" placeholder="Leave type name" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group mb-2 mx-0 row">
                        <label for="description" class="col-lg-3 col-form-label ps-0 description">
                            Description
                            <span class="text-danger">*</span>
                        </label>

                        <div class="col-lg-9">
                            <textarea name="description" id="description"placeholder="Type description..." class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>{{ old('employment_id', $row->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="allocation" class="col-lg-3 col-form-label ps-0 allocation">
                                Allocation (Days)
                                <span class="text-danger">*</span>
                            </label>

                            <div class="col-lg-9">
                                <input type="number" name="allocation" id="allocation" value="{{old('allocation',  $row->allocation ?? '') }}" placeholder="Number of days allocated" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="renewal_period" class="col-lg-3 col-form-label ps-0 renewal_period">
                                Renewal Period
                                <span class="text-danger">*</span>
                            </label>

                            <div class="col-lg-9">
                                <select name="renewal_period" id="renewal_period" class="form-select  required-field" aria-describedby="emailHelp" autocomplete="off" required>
                                    @foreach(['daily', 'weekly', 'monthly', 'yearly', 'tenure'] as $period)
                                        <option value="" {{ $period == old('renewal_period',  $row->renewal_period ?? '') ? 'selected' : '' }}>{{ ucfirst($period) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="carryover_allowed" class="col-lg-3 col-form-label ps-0 carryover_allowed">
                                Carryover Allowed?
                            </label>

                            <div class="col-lg-9">
                                <div class="toggle-status">
                                    <input type="checkbox"
                                           name="carryover_allowed"
                                           id="carryover_allowed"
                                           data-height="35"
                                           {{ isset($row) && $row->carryover_allowed == old('carryover_allowed',  $row->carryover_allowed ?? '') ? 'checked' : '' }}
                                           data-width="50"
                                           data-toggle="toggle"
                                           data-onvalue="1"
                                           data-offvalue="0"
                                           data-onlabel="Yes"
                                           data-offlabel="No"
                                           data-onstyle="success"
                                           data-offstyle="danger"
                                           data-size="sm"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row is_carryover_allowed {{ isset($row) && $row->carryover_allowed == old('carryover_allowed',  $row->carryover_allowed ?? '') ? '' : 'd-none' }}" >
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="max_carryover" class="col-lg-3 col-form-label ps-0 max_carryover">
                                Max Carryover
                                <span class="text-danger">*</span>
                            </label>

                            <div class="col-lg-9">
                                <input type="number" name="max_carryover" id="max_carryover" value="{{old('max_carryover',  $row->max_carryover ?? '') }}" placeholder="Maximum carryover days allowed" class="form-control" aria-describedby="emailHelp" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="paid" class="col-lg-3 col-form-label ps-0 paid">
                                Is Paid?
                            </label>

                            <div class="col-lg-9">
                                <div class="toggle-status">
                                    <input type="checkbox"
                                           name="paid"
                                           id="paid"
                                           data-height="35"
                                           {{ isset($row) && $row->paid == old('paid',  $row->paid ?? '') ? 'checked' : '' }}
                                           data-width="50"
                                           data-toggle="toggle"
                                           data-onvalue="1"
                                           data-offvalue="0"
                                           data-onlabel="Yes"
                                           data-offlabel="No"
                                           data-onstyle="success"
                                           data-offstyle="danger"
                                           data-size="sm"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="encashable" class="col-lg-3 col-form-label ps-0 encashable">
                                Whether unused leaves can be encashed?
                            </label>

                            <div class="col-lg-9">
                                <div class="toggle-status">
                                    <input type="checkbox"
                                           name="encashable"
                                           id="encashable"
                                           data-height="35"
                                           {{ isset($row) && $row->encashable == old('encashable',  $row->encashable ?? '') ? 'checked' : '' }}
                                           data-width="50"
                                           data-toggle="toggle"
                                           data-onvalue="1"
                                           data-offvalue="0"
                                           data-onlabel="Yes"
                                           data-offlabel="No"
                                           data-onstyle="success"
                                           data-offstyle="danger"
                                           data-size="sm"
                                    />
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="status" class="col-lg-3 col-form-label ps-0 status">
                                Status
                            </label>

                            <div class="col-lg-9">
                                <div class="toggle-status">
                                    @if( isset( $row->status ) && $row->status )
                                        <input type="checkbox"
                                               name="status"
                                               id="status"
                                               data-height="35"
                                               {{ isset($row) && $row->status == old('status',  $row->status ?? '') ? 'checked' : '' }}
                                               data-toggle="toggle"
                                               data-onvalue="1"
                                               data-offvalue="0"
                                               data-onlabel="Active"
                                               data-offlabel="In-Active"
                                               data-onstyle="success"
                                               data-offstyle="danger"
                                               data-size="sm"
                                        />
                                    @else
                                        <input type="checkbox"
                                               name="status"
                                               id="status"
                                               data-height="35"
                                               checked
                                               data-toggle="toggle"
                                               data-onvalue="1"
                                               data-offvalue="0"
                                               data-onlabel="Active"
                                               data-offlabel="In-Active"
                                               data-onstyle="success"
                                               data-offstyle="danger"
                                               data-size="sm"
                                        />
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </form>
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
