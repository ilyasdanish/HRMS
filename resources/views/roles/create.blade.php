@extends('layouts.app')
@section('main-content')
<div class="card mb-4">
    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fs-17 fw-semi-bold mb-0">{{ isset($role) && $role->id ? "Edit Role" : "Add Role" }}</h6>
            </div>
            <div class="text-end">
                <div class="actions">
                    <a class="btn btn-primary-soft btn-sm mb-2" href="{{ e(route('settings.users.roles')) }}"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ e(isset($role) && $role->id ? route('roles.update', $role->id) : route('roles.store')) }}">
            @csrf
            @if( isset($role) && $role->id )
               {{ method_field('PUT') }}
            @endif

            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12">
                    <div class="row mb-3">
                        <div class="form-group mb-3 col-9" >
                            <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Start typing..." id="name" name="name" value="{{ e($role->name ?? "") }}" required="" {{ isset($role) && $role->id == 1 ? 'readonly' : '' }} autocomplete="off">
                            <span class="help-block invalid-feedback">Please enter role name</span>
                        </div>

                        <div class="form-group mb-3 col-3" >
                            <label for="color" class=" form-label">Color Scheme <span class="text-danger">*</span></label>
                            <select name="color" id="color" class="form-control">
                                @foreach(['default' => 'Default (Logo Blue)', 'admin' => 'Indigo (Purple)'] as $key => $color)
                                    <option value="{{ $key }}" {{ isset($role) && $role->color ==  $key ? 'selected' : '' }}>{{ $color }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
                <hr>
                <h2 class="text-start text-uppercase ">Permissions <input class="form-check-input mt-0" type="checkbox" id="checkAllGlobal" autocomplete="off">
                </h2>
                <div class="col-12" style="max-height: 300px; overflow: auto;">
                    <div class="form-group">

                        <!-- Nested Unordered List -->
                        <ul class="list-unstyled permission-list">
                            @php
                                $groupedPermissions = $permission->groupBy('group_name')->sortKeys();
                            @endphp
                            @foreach( $groupedPermissions  as $groupName => $permissions )
                                <li class="mb-4">
                                    <!-- Group "Check All" -->
                                    <div class="form-check">
                                        <input class="form-check-input group-check-all" type="checkbox" id="checkAll-{{ Str::slug($groupName) }}">
                                        <label class="form-check-label fw-bold" for="checkAll-{{ Str::slug($groupName) }}">
                                           {{ ucfirst($groupName) }}
                                        </label>
                                    </div>

                                    <ul class="">
                                        @foreach($permissions as $permission)
                                            <li>
                                                <div class="form-check">
                                                    <input class="form-check-input group-checkbox-{{ Str::slug($groupName) }}"
                                                           type="checkbox"
                                                           name="permission[{{ $permission->id }}]"
                                                           value="{{ $permission->id }}"
                                                           id="permission-{{ $permission->id }}"
                                                           {{ isset($rolePermissions) && in_array($permission->id, $rolePermissions) ? 'checked' : '' }}

                                                    >
                                                    <label class="form-check-label" for="permission-{{ $permission->id }}">
                                                        {{ ucfirst($permission->title) }}
                                                    </label>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <hr>
                <div class="col-xs-12 col-sm-12 col-md-12 text-end">
                    <button type="submit" class="btn btn-primary  mb-3">{{ isset($role) && $role->id ? "Update" : "Submit" }}</button>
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
            // Global "Check All"
            $('#checkAllGlobal').on('change', function () {
                const isChecked = $(this).is(':checked');
                $('.form-check-input').not(this).prop('checked', isChecked);
            });

            // Group "Check All"
            $('.group-check-all').on('change', function () {
                const groupName = $(this).attr('id').replace('checkAll-', '');
                const isChecked = $(this).is(':checked');
                $(`.group-checkbox-${groupName}`).prop('checked', isChecked);
            });

            // Update Group "Check All" state based on individual checkboxes
            $('.list-unstyled').on('change', '.form-check-input:not(.group-check-all)', function () {
                const groupName = $(this).attr('class').split(' ').find(cls => cls.startsWith('group-checkbox-')).replace('group-checkbox-', '');
                const allChecked = $(`.group-checkbox-${groupName}`).length === $(`.group-checkbox-${groupName}:checked`).length;
                $(`#checkAll-${groupName}`).prop('checked', allChecked);
            });
        });
    });
</script>
@endsection
