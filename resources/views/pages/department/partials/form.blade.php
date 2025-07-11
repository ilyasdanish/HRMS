<div class="col-xs-12 col-sm-12 col-md-12 mb-3">
    <div class="form-group">
        <label for="name" class="col-form-label">Department:</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ $row->name ?? '' }}" required>
    </div>
</div>
<div class="col-xs-12 col-sm-12 col-md-12 mb-3 {{ empty($groupedDepartments) ? 'd-none' : "" }}">
    <div class="form-group">
        <label class="mb-3" for="parent_id">Parent Department:</label>
        <div class="selectBoxDropdown" data-bs-ajax-url="{{ route('department.select2.data') }}" data-bs-ajax-method="GET">
            @include('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'parent_id'])
        </div>
    </div>
</div>
