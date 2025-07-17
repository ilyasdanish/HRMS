<div class="row">
    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">Salary Month</label>
            <input type="month" name="name" id="name" value="{{ old('name',  $row->name ?? '') }}" placeholder="Salary month" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
</div>
@if( $isAdmin )
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="region_id" class="form-label">Generate For</label>
                <select name="region_id" class="form-select select2 basic-select2" id="region_id" required>
                    <option value="">All</option>
                    @foreach( $regions as $region )
                        <option value="{{ $region->id }}" {{ old('region_id', $row->region_id ?? '') ==  $region->id ? 'selected' : ''}}>
                            {{ $region->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
@endif
