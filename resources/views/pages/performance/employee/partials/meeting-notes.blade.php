<div class="section card-section" style="display: none;" data-title="Meeting Notes">
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-14 text-primary my-2">Meeting Notes</h5>
        </div>
        <div class="card-body">
            <div class="quill-editor" data-name="meeting_notes">{{  old('meeting_notes', $feedback->getMeta('meeting_notes') ?? '') }}</div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-14 text-primary my-2">Key Discussion Points</h5>
        </div>
        <div class="card-body sortable-wrapper" >
            <div class="sortable-todos" data-group="key_discussion_points">
                @php
                    $points = $feedback->getMeta('key_discussion_points') ? json_decode($feedback->getMeta('key_discussion_points')) : ['', '', ''];
                @endphp
                @foreach( $points as $point )
                    <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                        <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                        <input type="text" name="key_discussion_points[]" value="{{ $point }}" class="form-control-plaintext me-2 required-field" placeholder="Edit bullet point..." required>
                        <button type="button" class="btn p-0 remove-checklist">
                            <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                        </button>

                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary text-dark addPoint mt-2"><i class="fa fa-plus"></i> Add bullet point</button>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-14 text-primary my-2">Agreements & Action Items</h5>
        </div>
        <div class="card-body sortable-wrapper" >
            <div class="sortable-todos" data-group="agreements_action_items">
                @php
                    $points = $feedback->getMeta('agreements_action_items') ? json_decode($feedback->getMeta('agreements_action_items')) : ['', '', ''];
                @endphp
                @foreach( $points as $point )
                    <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                        <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                        <input type="text" name="agreements_action_items[]" value="{{ $point }}" class="form-control-plaintext me-2 required-field" placeholder="Edit bullet point..." required>
                        <button type="button" class="btn p-0 remove-checklist">
                            <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                        </button>

                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary text-dark addPoint mt-2"><i class="fa fa-plus"></i> Add bullet point</button>
        </div>
    </div>
</div>
<style>
    .step:last-child .title{    transform: translateX(0%);}
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {

        });
    });
</script>
