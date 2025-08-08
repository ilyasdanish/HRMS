<div class="section card-section" style="display: none;" data-title="Goals for Next Period">
    <h5 class="text-dark fs-16 my-2">6.1 Performance Goals</h5>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="fs-14 mb-0 fw-normal"
                data-bs-toggle="collapse" data-bs-target="#newPerformanceGoalsInfo"
                aria-expanded="true" aria-controls="newPerformanceGoalsInfo">
                New performance goals must be
            </h6>
            <a href="#"
               class="d-flex align-items-center collapse-arrow text-dark"
               data-bs-toggle="collapse" data-bs-target="#newPerformanceGoalsInfo"
               aria-expanded="true" aria-controls="newPerformanceGoalsInfo">
                <i class="ti ti-chevron-down fs-18"></i>
            </a>

        </div>
        <div class="card-body collapse show" id="newPerformanceGoalsInfo">
            <ul>
                <li>Specific: Clearly defined with concrete outcomes</li>
                <li>Measurable: Include quantifiable success indicators</li>
                <li>Achievable: Realistic given resources and timeframe</li>
                <li>Relevant: Aligned with role requirements and business objectives</li>
                <li>Time-bound: Include specific target dates and milestones</li>
            </ul>
        </div>

    </div>
    <div class="card mb-3">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-3">Goal</div>
                <div class="col-2">Success Measures</div>
                <div class="col-3">Target Date</div>
                <div class="col-3">Supported Needed</div>
                <div class="col-1">Actions</div>
            </div>
        </div>
        <div class="card-body pt-0">
            @if( $review->nextGoals->isNotEmpty())
                @foreach( $review->nextGoals as $row => $goal)
                    @if( $goal->goal_type !== 'performance') @continue @endif
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <input type="hidden" name="next_goals[{{ $goal->uuid }}][goal_type]"   value="{{ $goal->type ?? '' }}">
                        <div class="col-3">
                            <input name="next_goals[{{ $goal->uuid }}][title]" tabindex="1" placeholder="Click to edit" value="{{ $goal->title ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-2">
                            <input name="next_goals[{{ $goal->uuid }}][target_criteria]" tabindex="1" placeholder="Click to edit" value="{{ $goal->target_criteria ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input type="date" name="next_goals[{{ $goal->uuid }}][target_date]" tabindex="1" placeholder="Click to edit" value="{{ $goal->target_date ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="next_goals[{{ $goal->uuid }}][support_needed]" tabindex="1" placeholder="Click to edit" value="{{ $goal->support_needed ?? '' }}" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endforeach
            @else
                @for( $row=0; $row < 5; $row++)
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <input type="hidden" name="next_goals[{{ $row }}][goal_type]" value="performance">
                        <div class="col-3">
                            <input name="next_goals[{{ $row }}][title]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-2">
                            <input name="next_goals[{{ $row }}][target_criteria]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input type="date" name="next_goals[{{ $row }}][target_date]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="next_goals[{{ $row }}][support_needed]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endfor
            @endif
        </div>
    </div>

    <h5 class="text-dark fs-16 mt-3 mb-2">6.2 Development Goals</h5>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="fs-14 mb-0 fw-normal"
                data-bs-toggle="collapse" data-bs-target="#newDevelopmentGoalsInfo"
                aria-expanded="true" aria-controls="newDevelopmentGoalsInfo">
                Development plans must address
            </h6>
            <a href="#"
               class="d-flex align-items-center collapse-arrow text-dark"
               data-bs-toggle="collapse" data-bs-target="#newDevelopmentGoalsInfo"
               aria-expanded="true" aria-controls="newDevelopmentGoalsInfo">
                <i class="ti ti-chevron-down fs-18"></i>
            </a>

        </div>
        <div class="card-body collapse show" id="newDevelopmentGoalsInfo">
            <ul>
                <li>Priority development areas: Based on feedback analysis</li>
                <li>Learning activities: Training courses, mentoring, job rotation, projects</li>
                <li>Timeline: Specific start and completion dates</li>
                <li>Resources required: Budget, time allocation, support needed</li>
                <li>Success measures: How progress will be evaluated</li>
            </ul>
        </div>

    </div>
    <div class="card mb-3">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-3">Development Goal</div>
                <div class="col-2">Action Steps</div>
                <div class="col-3">Target Date</div>
                <div class="col-3">Resources Required</div>
                <div class="col-1">Actions</div>
            </div>
        </div>
        <div class="card-body pt-0">
            @if( $review->nextGoals->isNotEmpty())
                @foreach( $review->nextGoals as $row => $goal)
                    @if( $goal->goal_type !== 'development') @continue @endif
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <input type="hidden" name="next_goals[{{ $goal->uuid }}][goal_type]" value="{{ $goal->type ?? '' }}">
                        <div class="col-3">
                            <input name="next_goals[{{ $goal->uuid }}][title]" tabindex="1" placeholder="Click to edit" value="{{ $goal->title ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-2">
                            <input name="next_goals[{{ $goal->uuid }}][action_steps]" tabindex="1" placeholder="Click to edit" value="{{ $goal->action_steps ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input type="date" name="next_goals[{{ $goal->uuid }}][target_date]" tabindex="1" placeholder="Click to edit" value="{{ $goal->target_date ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="next_goals[{{ $goal->uuid }}][support_needed]" tabindex="1" placeholder="Click to edit" value="{{ $goal->support_needed ?? '' }}" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endforeach
            @else
                @for( $row=5; $row < 10; $row++)
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <input type="hidden" name="next_goals[{{ $row }}][goal_type]" value="development">
                        <div class="col-3">
                            <input name="next_goals[{{ $row }}][title]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-2">
                            <input name="next_goals[{{ $row }}][action_steps]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input type="date" name="next_goals[{{ $row }}][target_date]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="next_goals[{{ $row }}][support_needed]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endfor
            @endif
        </div>
    </div>
</div>
