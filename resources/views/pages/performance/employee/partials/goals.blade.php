<div class="section card-section" style="display: none;" data-title="Goal Review">
    @if( !empty( $review->goals ))
        <h5 class="text-dark fs-16 my-2">Previous Period Goals Assessment</h5>
        <div class="card mb-3">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-3">Goal</div>
                    <div class="col-2">Success Measures</div>
                    <div class="col-3">Achievement level(%)</div>
                    <div class="col-3">Comments</div>
                    <div class="col-1">Actions</div>
                </div>
            </div>
            <div class="card-body pt-0">
                @foreach( $review->goals as $row => $goal)
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <div class="col-3">{{ $goal->title }}</div>
                        <div class="col-2">{{ $goal->target_criteria }}</div>
                        <div class="col-3">
                            <input name="goals[{{ $goal->uuid }}][achievement_level]" tabindex="1" placeholder="Click to edit" value="{{ $goal->achievement_level ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="goals[{{ $goal->uuid }}][progress_notes]" tabindex="1" placeholder="Click to edit" value="{{ $goal->progress_notes ?? '' }}" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
