<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="name" class="form-label">Name </label>
            <div class="input-icon-end position-relative">
                <input name="name" id="name" type="text" class="form-control" value="{{ $row->name ?? '' }}" placeholder="Independence day" required>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="start_date" class="form-label">From (m/d/yyyy)</label>
            <div class="input-icon-end position-relative">
                <input name="start_date" id="start_date" type="date" class="form-control datetimepicker"  value="{{ $row->start_date ?? '' }}" placeholder="mm/dd/yyyy" required>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="end_date" class="form-label">To (m/d/yyyy)</label>
            <div class="input-icon-end position-relative">
                <input name="end_date" id="end_date" type="date" class="form-control datetimepicker"  value="{{ $row->end_date ?? '' }}" placeholder="mm/dd/yyyy" required>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="request_days" class="form-label">Days </label>
            <div class="input-icon-end position-relative">
                <input name="request_days" id="request_days" type="text" class="form-control"  value="{{ $row->request_days ?? '' }}" disabled="">
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="region_id" class="form-label">Region?</label>
            <div class="selectBoxDropdown">
                @include('partials.selectbox', ['values' => $regions, 'select_name' => 'region_id', 'multiple' => true, 'placeholder'=> "Select Region", 'selected_value' => isset($row) && $row->regions ? $row->regions->pluck('id')->toArray() : []])
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="1"> {{ $row->description ?? '' }}</textarea>
        </div>
    </div>

</div>
