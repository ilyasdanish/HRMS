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
    <div class="row">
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
</div>
