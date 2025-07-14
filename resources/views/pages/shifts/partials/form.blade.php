<div class="col-xs-12 col-sm-12 col-md-12 mb-3">
    <div class="form-group row">
        <label for="name" class="col-sm-3 col-form-label">Shift: <span class="text-danger">*</span></label>
        <div class="col-sm-9">
            <input type="text" class="form-control" id="name" name="name" placeholder="Normal Shift" value="{{ $row->name ?? '' }}" required>
        </div>
    </div>
</div>
<div class="col-xs-12 col-sm-12 col-md-12 mb-3">
    <div class="form-group row">
        <label for="start_time" class="col-sm-3 col-form-label">Start time: <span class="text-danger">*</span></label>
        <div class="col-sm-9">
            <input type="time" class="form-control" id="start_time" name="start_time" value="{{ $row->start_time ?? '' }}" required>
        </div>
    </div>
</div>
<div class="col-xs-12 col-sm-12 col-md-12 mb-3">
    <div class="form-group row">
        <label for="end_time" class="col-sm-3 col-form-label">End time: <span class="text-danger">*</span></label>
        <div class="col-sm-9">
            <input type="time" class="form-control" id="end_time" name="end_time" value="{{ $row->end_time ?? '' }}" required>
        </div>
    </div>
</div>
<div class="col-8">
    <div class="mb-3">
        <label for="region_id" class="form-label">Region?</label>
        <div class="selectBoxDropdown">
            @include('partials.selectbox', ['values' => $regions, 'select_name' => 'region_id', 'multiple' => true, 'placeholder'=> "Select Region", 'selected_value' => isset($row) && $row->regions ? $row->regions->pluck('id')->toArray() : []])
        </div>
    </div>
</div>
<div class="col-4">
    <div class="mb-3">
        <label for="status" class="form-label">Active?</label>
        <div class="toggle-status">
            <input type="checkbox"
                   name="status"
                   {{ isset($row->status) && $row->status ? "checked" : "" }}
                   data-height="35"
                   data-width="50"
                   data-toggle="toggle"
                   data-onvalue="1"
                   data-offvalue="0"
                   data-onlabel="Yes"
                   data-offlabel="No"
                   data-onstyle="success"
                   data-offstyle="danger"
                   data-size="sm"
            >
        </div>
    </div>
</div>
