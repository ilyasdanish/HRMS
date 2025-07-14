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
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="short_name" class="col-lg-3 col-form-label ps-0 short_name">
                                Short Name (For attendance sheet)
                                <span class="text-danger">*</span>
                            </label>

                            <div class="col-lg-9">
                                <input type="text" name="short_name" id="short_name" value="{{ old('short_name',  $row->short_name ?? '') }}" placeholder="Leave type short name (abbreviation)" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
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
                                <input type="number" name="allocation" id="allocation" value="{{old('allocation',  $row->allocation ?? '') }}" placeholder="Number of days allocated" class="form-control" aria-describedby="allocationHelp" autocomplete="off">
                                <div id="allocationHelp" class="form-text">Number of days allocated per year/month/tenure, or unlimited.</div>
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
                                        <option value="{{ $period }}" {{ $period == old('renewal_period',  $row->renewal_period ?? '') ? 'selected' : '' }}>{{ ucfirst($period) }}</option>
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

                            <div class="col-lg-9 d-flex align-items-center gap-3">
                                <div class="toggle-status">
                                    <input type="checkbox"
                                           name="carryover_allowed"
                                           id="carryover_allowed"
                                           data-height="35"
                                           {{ isset($row) && old('carryover_allowed',  $row->carryover_allowed ?? '') ? 'checked' : '' }}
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
                <div class="row is_carryover_allowed {{ isset($row) && old('carryover_allowed',  $row->carryover_allowed ?? '') ? '' : 'd-none' }}" >
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="max_carryover" class="col-lg-3 col-form-label ps-0 max_carryover">
                                Max Carryover
                                <span class="text-danger">*</span>
                            </label>

                            <div class="col-lg-9">
                                <input type="number" name="max_carryover" id="max_carryover" value="{{old('max_carryover',  $row->max_carryover ?? '') }}" placeholder="Maximum carryover days allowed" class="form-control" aria-describedby="max_carryoverHelp" autocomplete="off">
                                <div id="max_carryoverHelp" class="form-text">Whether unused leave days can be carried over, and the maximum number of carryover days.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group mb-2 mx-0 row">
                            <label for="wfh" class="col-lg-3 col-form-label ps-0">
                                Is Work from Home Allowed?
                            </label>

                            <div class="col-lg-9 d-flex align-items-center gap-3">
                                <div class="toggle-status">
                                    <input type="checkbox"
                                           name="wfh"
                                           id="wfh"
                                           data-height="35"
                                           {{ isset($row) && old('wfh',  $row->wfh ?? '') ? 'checked' : '' }}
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
                                    @if( isset( $row->status ) )
                                        <input type="checkbox"
                                               name="status"
                                               id="status"
                                               data-height="35"
                                               {{ isset($row) &&  old('status',  $row->status ?? '') ? 'checked' : '' }}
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
                <hr>
                <h2>Conditions</h2>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="region_id" class="col-lg-3 col-form-label ps-0 region_id">
                                        Region(s)
                                    </label>

                                    <div class="col-lg-9">
                                        <div class="selectBoxDropdown">
                                            @include('partials.selectbox', ['values' => $regions, 'select_name' => 'region_id', 'multiple' => true, 'selected_value' => $regionIds ?? []])
                                        </div>
                                        <div id="regionIdHelp" class="form-text">Specific region's to be eligible.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="max_days_full_pay" class="col-lg-3 col-form-label ps-0 max_days_full_pay">
                                        Maximum days full pay
                                    </label>
                                    <div class="col-lg-9">
                                        <input type="number" name="max_days_full_pay" id="max_days_full_pay" value="{{ old('max_days_full_pay',  $conditions->max_days_full_pay ?? '') }}" placeholder="30" class="form-control" aria-describedby="max_days_full_payHelp" autocomplete="off">
                                        <div id="max_days_full_payHelp" class="form-text">Maximum number of days an employee is eligible for full pay leave.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="max_days_half_pay" class="col-lg-3 col-form-label ps-0 max_days_half_pay">
                                        Maximum days half pay
                                    </label>
                                    <div class="col-lg-9">
                                        <input type="number" name="max_days_half_pay" id="max_days_half_pay" value="{{old('max_days_half_pay',  $conditions->max_days_half_pay ?? '') }}" placeholder="15" class="form-control" aria-describedby="max_days_half_payHelp" autocomplete="off">
                                        <div id="max_days_half_payHelp" class="form-text">Maximum number of days an employee is eligible for half pay leave.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="max_days_no_pay" class="col-lg-3 col-form-label ps-0 max_days_no_pay">
                                        Maximum days without pay
                                    </label>
                                    <div class="col-lg-9">
                                        <input type="number" name="max_days_no_pay" id="max_days_no_pay" value="{{old('max_days_no_pay',  $conditions->max_days_no_pay ?? '') }}" placeholder="45 (due to illness)" class="form-control" aria-describedby="max_days_no_payHelp" autocomplete="off">
                                        <div id="max_days_no_payHelp" class="form-text">Maximum number of days an employee can take leave without pay.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="paid" class="col-lg-8 col-form-label ps-0 paid">
                                        Is Paid?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="paid"
                                                   id="paid"
                                                   data-height="35"
                                                   {{ isset($row) && old('paid',  $row->paid ?? '') ? 'checked' : '' }}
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
                                    <label for="encashable" class="col-lg-8 col-form-label ps-0 encashable">
                                        Whether unused leaves can be encashed?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="encashable"
                                                   id="encashable"
                                                   data-height="35"
                                                   {{ isset($row) && old('encashable',  $row->encashable ?? '') ? 'checked' : '' }}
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
                                    <label for="approval_required" class="col-lg-8 col-form-label ps-0 approval_required">
                                        Approval required?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="approval_required"
                                                   id="approval_required"
                                                   data-height="35"
                                                   {{ isset($row) && old('approval_required',  $conditions->approval_required ?? '') ? 'checked' : '' }}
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
                                    <label for="valid_during_probation" class="col-lg-8 col-form-label ps-0 valid_during_probation">
                                        Valid during probation?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="valid_during_probation"
                                                   id="valid_during_probation"
                                                   data-height="35"
                                                   {{ isset($row) && old('valid_during_probation',  $conditions->valid_during_probation ?? '') ? 'checked' : '' }}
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
                        <div class="row is_during_probation {{ empty(old('valid_during_probation',  $conditions->valid_during_probation ?? '')) ? '' : 'd-none' }}">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="min_tenure" class="col-lg-4 col-form-label ps-0 min_tenure">
                                        Minimum tenure
                                    </label>
                                    <div class="col-lg-8">
                                        <input type="number" name="min_tenure" id="min_tenure" value="{{old('min_tenure',  $conditions->min_tenure ?? '') }}" placeholder="Minimum months of service." class="form-control" aria-describedby="minTenureHelp" autocomplete="off">
                                        <div id="minTenureHelp" class="form-text">Minimum months of service required to be eligible.(e.g 6 Months)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="misconduct_disqualifies" class="col-lg-8 col-form-label ps-0 misconduct_disqualifies">
                                        Misconduct disqualifies?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="misconduct_disqualifies"
                                                   id="misconduct_disqualifies"
                                                   data-height="35"
                                                   {{ isset($row) && old('misconduct_disqualifies',  $conditions->misconduct_disqualifies ?? '') ? 'checked' : '' }}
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
                                    <label for="safety_violation_disqualifies" class="col-lg-8 col-form-label ps-0 safety_violation_disqualifies">
                                        Safety violation disqualifies?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="safety_violation_disqualifies"
                                                   id="safety_violation_disqualifies"
                                                   data-height="35"
                                                   {{ isset($row) && old('safety_violation_disqualifies',  $conditions->safety_violation_disqualifies ?? '') ? 'checked' : '' }}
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
                                    <label for="allow_multiple_instances" class="col-lg-8 col-form-label ps-0 allow_multiple_instances">
                                        Allow multiple instances?<br>
                                        <div id="allow_multiple_instancesHelp" class="form-text">Determines if leave can be taken multiple times within the validity period or is a one-time leave.</div>

                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="allow_multiple_instances"
                                                   id="allow_multiple_instances"
                                                   data-height="35"
                                                   {{ isset($row) && old('allow_multiple_instances',  $conditions->allow_multiple_instances ?? '') ? 'checked' : '' }}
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
                                    <label for="medical_certificate_required" class="col-lg-8 col-form-label ps-0 medical_certificate_required">
                                        Medical certificate required?
                                    </label>

                                    <div class="col-lg-4 text-end">
                                        <div class="toggle-status">
                                            <input type="checkbox"
                                                   name="medical_certificate_required"
                                                   id="medical_certificate_required"
                                                   data-height="35"
                                                   {{ isset($row) && old('medical_certificate_required',  $conditions->medical_certificate_required ?? '') ? 'checked' : '' }}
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
                                    <label for="report_within_days" class="col-lg-4 col-form-label ps-0 report_within_days">
                                        Report within days
                                    </label>
                                    <div class="col-lg-8">
                                        <input type="number" name="report_within_days" id="report_within_days" value="{{old('report_within_days',  $conditions->report_within_days ?? '') }}" placeholder="2 days" class="form-control" aria-describedby="report_within_daysHelp" autocomplete="off">
                                        <div id="report_within_daysHelp" class="form-text">Days within which a medical report must be submitted.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group mb-2 mx-0 row">
                                    <label for="validity_period_days" class="col-lg-4 col-form-label ps-0 validity_period_days">
                                        Validity period (days)
                                    </label>
                                    <div class="col-lg-8">
                                        <input type="number" name="validity_period_days" id="validity_period_days" value="{{old('validity_period_days',  $conditions->validity_period_days ?? '') }}" placeholder="2 days" class="form-control" aria-describedby="validity_period_daysHelp" autocomplete="off">
                                        <div id="validity_period_daysHelp" class="form-text">Defines a time frame (in days) during which the leave must be availed.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




        </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-outline-success mt-2 mb-3"><i class="fa-solid fa-floppy-disk"></i>
                    {{ $isUpdate ? "Update" : "Submit" }}</button>
            </div>
        </form>
    </div>
@endsection


@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                $('#carryover_allowed').change(function() {
                    //alert( $(this).prop('checked'));
                    $('.is_carryover_allowed').toggleClass('d-none').find('input').prop('required', $(this).prop('checked'));
                });

                $('#valid_during_probation').change(function() {
                    //alert( $(this).prop('checked'));
                    $('.is_during_probation').toggleClass('d-none').find('input').prop('required', !$(this).prop('checked')).val('');
                })

            });
        });
    </script>
@endsection
