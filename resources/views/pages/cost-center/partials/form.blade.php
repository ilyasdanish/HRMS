<div class="row">
    <div class="col-md-12">
        <div class="mb-3">
            <label for="name" class="form-label">Name </label>
            <div class="input-icon-end position-relative">
                <input name="name" id="name" type="text" class="form-control" value="{{ $row->name ?? '' }}" placeholder="Product Design & Development" required>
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
</div>
