<div class="border-bottom mb-3 ">
    <div class="row">
        <h5 class="mb-3 fs-16 text-primary">Emergency Contact Details</h5>
        <div class="col-md-4 show_hide_field" data-field="emergency_contact_person"  >
            <div class="mb-3">
                <label for="field_emergency_contact_person" class="form-label"><span class="text-primary">Primary</span> Full Name <span class="text-danger required-star"> *</span></label>
                <input type="text" name="emergency_contact_person" id="field_emergency_contact_person" value="{{ old('emergency_contact_person', $row->emergency_contact_person ??  '') }}" placeholder="Person name" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
        <div class="col-md-4 show_hide_field" data-field="emergency_contact_relationship"  >
            <div class="mb-3">
                <label for="field_emergency_contact_relationship" class="form-label">Relationship <span class="text-danger required-star"> *</span></label>
                <input type="text" name="emergency_contact_relationship" id="field_emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $row->emergency_contact_relationship ??  '') }}" placeholder="Relationship " class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
        <div class="col-md-4 show_hide_field" id="field_emergency_contact" data-field="emergency_contact"   >
            <div class="mb-3">
                <label for="field_emergency_contact" class="form-label">Phone<span class="text-danger required-star"> *</span></label>
                <input type="tel" name="emergency_contact" value="{{ old('emergency_contact', $row->emergency_contact ??  '') }}" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-4 show_hide_field" data-field="emergency_contact2_person" >
        <div class="mb-3">
            <label for="field_emergency_contact2_person" class="form-label"><span class="text-primary">Secondary</span> Full Name <span class="text-danger required-star"> *</span></label>
            <input type="text" name="emergency_contact2_person"  id="field_emergency_contact2_person" value="{{ old('emergency_contact2_person', $row->emergency_contact2_person ??  '') }}" placeholder="Person name" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
    <div class="col-md-4 show_hide_field" data-field="emergency_contact2_relationship">
        <div class="mb-3">
            <label for="field_emergency_contact2_relationship" class="form-label">Relationship <span class="text-danger required-star"> *</span></label>
            <input type="text" name="emergency_contact2_relationship"   id="field_emergency_contact2_relationship" value="{{ old('emergency_contact2_relationship', $row->emergency_contact2_relationship ??  '') }}" placeholder="Relationship " class="form-control  " aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
    <div class="col-md-4 show_hide_field" data-field="emergency_contact2" >
        <div class="mb-3">
            <label for="field_emergency_contact2" class="form-label">Phone<span class="text-danger required-star"> *</span></label>
            <input type="tel" name="emergency_contact2"  id="field_emergency_contact2" value="{{ old('emergency_contact2', $row->emergency_contact2 ??  '') }}" class="form-control  " aria-describedby="emailHelp" autocomplete="off">
        </div>
    </div>
</div>


