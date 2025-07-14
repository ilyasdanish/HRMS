<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <label for="name" class="form-label">Name </label>
            <div class="input-icon-end position-relative">
                <input name="name" id="name" type="text" class="form-control" value="{{ $row->name ?? '' }}" placeholder="Part time" required>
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

</div>
