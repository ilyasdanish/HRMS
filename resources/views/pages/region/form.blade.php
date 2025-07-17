<div class="mb-2">
    <label for="name" class="col-form-label">Region/Office:</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ $row->name ?? '' }}" required>
</div>
<div class="mb-2">
    <label for="short_name" class="col-form-label">Short Name:</label>
    <input type="text" class="form-control" id="short_name" name="short_name" value="{{ $row->short_name ?? '' }}" required>
</div>
<div class="mb-2">
    <label for="phone" class="col-form-label">Phone:</label>
    <input type="text" class="form-control" id="phone" name="phone" value="{{ $row->phone ?? '' }}">
</div>
<div class="mb-2">
    <label for="email" class="col-form-label">Email:</label>
    <input type="email" class="form-control" id="email" name="email" value="{{ $row->email ?? '' }}">
</div>
<div class="mb-2">
    <label for="address" class="col-form-label">Address:</label>
    <input type="text" class="form-control" id="address" name="address" value="{{ $row->address ?? '' }}">
</div>
<div class="mb-3">
    <label for="name" class="col-form-label">Timezone:</label>
    <select name="timezone" id="timezone"  class="form-select select2 basic-select2" required>
        <option value="">Select Timezone</option>
        @foreach ( $timezones as $tz => $label )
            <option value="{{ $tz }}" {{ old('timezone', $row->timezone ?? '') == $tz ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>
