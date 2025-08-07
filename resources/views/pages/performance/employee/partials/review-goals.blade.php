<div class="section card-section" style="display: none;" data-title="Goal Review">
    @if( !empty( $review->goals ))
        <h5 class="text-dark fs-16 my-2">Employee's previous goals - self assessment</h5>
        <div class="card mb-3">
            <div class="card-header ">
                <div class="row align-items-center my-2">
                    <div class="col-3">Goal</div>
                    <div class="col-2">Success Measures</div>
                    <div class="col-3">Achievement level(%)</div>
                    <div class="col-4">Comments</div>
                </div>
            </div>
            <div class="card-body pt-0">
                @foreach( $review->goals as $row => $goal)
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-3 mt-3 align-items-center" id="row-{{ $row }}">
                        <div class="col-3">{{ $goal->title }}</div>
                        <div class="col-2">{{ $goal->target_criteria }}</div>
                        <div class="col-3">
                            {{ $goal->achievement_level ?? '' }}
                        </div>
                        <div class="col-4">
                            {{ $goal->progress_notes ?? '' }}
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    @endif
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-16 text-primary my-2">Your assessment </h5>
        </div>
        <div class="card-body">
            @foreach(['Exceeded all goals', 'Met most goals', 'Met some goals', 'Needs improvement'] as $key => $value)
                <div class="form-check form-check-inline">
                    <input
                        name="manager_assessment_goals_review"
                        class="form-check-input"
                        type="radio"
                        id="manager_assessment_goals_review{{ $key }}"
                        value="{{ $value }}"
                        {{ $feedback->getMeta('manager_assessment_goals_review') === $value ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="manager_assessment_goals_review{{ $key }}">{{ $value }}</label>
                </div>
            @endforeach
        </div>
    </div>
</div>
