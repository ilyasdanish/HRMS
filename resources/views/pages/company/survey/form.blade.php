<div class="card">
    <div class="card-body">
        <h3 class="title fs-16">Keep your employees engaged by creating a custom survey.</h3>
        <p class="fs-13">Let's start by creating a few questions to ask your employees. We recommend a short survey of 4-8 questions to obtain the most responses.</p>
    </div>
</div>
<div id="steps-container" class="steps-container"></div>
<input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
<input id="survey_status" name="status" value="0" type="hidden">
<div class="section card-section" style="display: none;">
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="title" class="form-label">Survey Title</label>
                <input type="text" name="title" id="title" value="{{ old('title',  $row->title ?? '') }}" placeholder="Title of the survey" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label for="template_id" class="form-label">Existing Survey</label>
                <select name="template_id" class="form-control" id="template_id">
                    <option value="">None</option>
                    @foreach( $existingTemplates as $template )
                        <option value="{{ $template->id }}" {{ !empty($row->template_id) &&  $template->id == $row->template_id ? 'selected' : ''}}>{{ $template->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <h2 class="text-center fs-16">--OR--</h2>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div id="form-builder-Sections"  class="mb-3">
                <ul class="custom-tab" id="tabs">
                    <li><a href="#form_builder">Questions</a></li>
                </ul>
                <div id="form_builder" class="fb-editor"></div>
            </div>

            <textarea class="sr-only" id="form_data" name="form_data"></textarea>
        </div>
    </div>
</div>
<div class="section card-section" style="display: none">
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="start" class="form-label">Schedule start</label>
                <input type="date" name="start" id="start" value="{{ old('start',  $row->start ?? '') }}" placeholder="start" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" >
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="end" class="form-label">Schedule end</label>
                <input type="date" name="end" id="end" value="{{ old('end',  $row->end ?? '') }}" placeholder="end" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off">
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-12">
            <div class="form-check form-switch d-flex justify-content-between ps-0">
                <label class="form-check-label" for="sent_to_employee">Do you want to send this survey out to your employees?</label>
                <input class="form-check-input fs-18" name="sent_to_employee" id="sent_to_employee" type="checkbox" value="1" role="switch" {{ isset($row) && old('sent_to_employee',  $row->sent_to_employee ?? '') ? 'checked' : '' }}>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-8">
            <div class="mb-3 ">
                <label for="repeat_period" class="form-label">
                    How often do you want this survey to be sent out to your employees?
                    <p class="text-muted">This survey will automatically repeat based on the selection</p>
                </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3 ">
                <select name="repeat_period" id="repeat_period" class="form-select" aria-describedby="emailHelp" autocomplete="off">
                    @foreach(['daily', 'weekly', 'monthly', 'fortnightly', 'yearly', 'tenure'] as $period)
                        <option value="{{ $period }}" {{ $period == old('repeat_period',  $row->repeat_period ?? '') ? 'selected' : '' }}>{{ ucfirst($period) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-8">
            <div class="mb-3 ">
                <label for="initial_sent_out_date" class="form-label">
                    When do you want to send out the initial survey to your employees?
                    <p class="text-muted">The first survey will be sent out on the chosen date</p>
                </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3 ">
                <input type="date" class="form-control" id="initial_sent_out_date" name="initial_sent_out_date" value="{{ old('initial_sent_out_date',  $row->initial_sent_out_date ?? '') }}">
            </div>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-8">
            <div class="mb-3 ">
                <label for="visibility_days" class="form-label">
                    How long do you want this survey to be visible for?
                    <p class="text-muted">Maximum allowed: 13 Days</p>
                </label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3 input-group">
                <input type="number" class="form-control" id="visibility_days" name="visibility_days" value="{{ old('visibility_days',  $row->visibility_days ?? '') }}" aria-describedby="visibility_days-addon2">
                <span class="input-group-text" id="visibility_days-addon2">Days</span>
            </div>
        </div>
    </div>
</div>
