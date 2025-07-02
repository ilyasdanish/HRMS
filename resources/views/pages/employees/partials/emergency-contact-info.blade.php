<div class="border-bottom mb-3 ">
    <div class="row">
        <h5 class="mb-3 fs-16 text-primary">Emergency Contact Details</h5>
        <div class="col-md-4">
            <div class="mb-3">
                <label for="field_emergency_contact_person" class="form-label"><span class="text-primary">Primary</span> Full Name <span class="text-danger"> *</span></label>
                <input type="text" name="emergency_contact_person" id="field_emergency_contact_person" value="{{ old('emergency_contact_person', $row->emergency_contact_person ??  '') }}" placeholder="Person name" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label for="field_emergency_contact_relationship" class="form-label">Relationship </label>
                <input type="text" name="emergency_contact_relationship" id="field_emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $row->emergency_contact_relationship ??  '') }}" placeholder="Relationship " class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label for="field_emergency_contact" class="form-label">Phone No 1 <span class="text-danger"> *</span></label>
                <input type="tel" name="emergency_contact" id="field_emergency_contact" value="{{ old('emergency_contact', $row->emergency_contact ??  '') }}" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
{{--        <div class="col-md-6">--}}
{{--            <div class="mb-3">--}}
{{--                <label for="emergency_home_phone" class="form-label">Phone No 2 </label>--}}
{{--                <input type="tel" name="emergency_home_phone" id="field_emergency_home_phone"  value="{{ old('emergency_home_phone', $row->emergency_home_phone ??  '') }}" class="form-control  " aria-describedby="emailHelp" autocomplete="off">--}}
{{--            </div>--}}
{{--        </div>--}}
    </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="field_emergency_contact2_person" class="form-label"><span class="text-primary">Secondary</span> Full Name <span class="text-danger"> *</span></label>
            <input type="text" name="emergency_contact2_person" id="field_emergency_contact2_person" value="{{ old('emergency_contact2_person', $row->emergency_contact2_person ??  '') }}" placeholder="Person name" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="field_emergency_contact2_relationship" class="form-label">Relationship </label>
            <input type="text" name="emergency_contact2_relationship" id="field_emergency_contact2_relationship" value="{{ old('emergency_contact2_relationship', $row->emergency_contact2_relationship ??  '') }}" placeholder="Relationship " class="form-control  " aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="field_emergency_contact2" class="form-label">Phone No 1 <span class="text-danger"> *</span></label>
            <input type="tel" name="emergency_contact2" id="field_emergency_contact2" value="{{ old('emergency_contact2', $row->emergency_contact2 ??  '') }}" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
{{--    <div class="col-md-6">--}}
{{--        <div class="mb-3">--}}
{{--            <label for="field_emergency_contact2_home_phone" class="form-label">Phone No 2 </label>--}}
{{--            <input type="tel" name="emergency_contact2_home_phone" id="field_emergency_contact2_home_phone"  value="{{ old('emergency_contact2_home_phone', $row->emergency_contact2_home_phone ??  '') }}" class="form-control  " aria-describedby="emailHelp" autocomplete="off">--}}
{{--        </div>--}}
{{--    </div>--}}
</div>

