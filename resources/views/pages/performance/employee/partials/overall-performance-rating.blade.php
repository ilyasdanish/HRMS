<div class="section card-section" style="display: none;" data-title="Overall performance Rating">
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-16 text-primary my-2">Overall performance Rating</h5>
        </div>
        <div class="card-body">
            @foreach(
                ['Outstanding' => 'Outstanding (5)',
                'Exceeds Expectations' => 'Exceeds Expectations (4)',
                'Meets Expectations' => 'Meets Expectations (3)',
                'Needs Improvement' => 'Needs Improvement (2)',
                'Below Expectations' => 'Below Expectations (1)',
                ]
            as $key => $value)
                <div class="form-check form-check-inline">
                    <input
                        name="overall_performance_review"
                        class="form-check-input"
                        type="radio"
                        id="overall_performance_review{{ $key }}"
                        value="{{ $key }}"
                        {{ $feedback->getMeta('overall_performance_review') === $key ? 'checked' : '' }}
                    >
                    <label class="form-check-label" for="overall_performance_review{{ $key }}">{{ $value }}</label>
                </div>
            @endforeach
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="overall_performance_review_comments" class="form-label py-2">
                            Justification:
                        </label>
                        <textarea id="overall_performance_review_comments"
                                  name="overall_performance_review_comments"
                                  rows="2"
                                  class="form-control"
                                  placeholder="Add comments...">{{ old("overall_performance_review_comments", $feedback->getMeta('overall_performance_review_comments') ?? '') }}</textarea>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-16 text-primary my-2">360-Degree Feedback Summary</h5>
        </div>
        <div class="card-body">
            <div class="row g-4 mt-4">
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body ps-4">
                            <p class="mb-2">Self-Assessment Average</p>
                            <div><span class="text-primary fs-30">3.8/5</span> </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body ps-4">
                            <p class="mb-2">Manager Assessment Average</p>
                            <div><span class="text-primary fs-30">4.1/5</span> </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body ps-4">
                            <p class="mb-2">Peer Feedback Average</p>
                            <div><span class="text-primary fs-30">3.8/5</span> </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body ps-4">
                            <p class="mb-2">Direct Reports Average (if applicable)</p>
                            <div><span class="text-primary fs-30">451/5</span> </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="comments_for_all_feedbacks" class="form-label py-2">
                            Key Themes from All Feedback:
                        </label>
                        <textarea id="comments_for_all_feedbacks"
                                  name="comments_for_all_feedbacks"
                                  rows="2"
                                  class="form-control"
                                  placeholder="Add comments...">{{ old("comments_for_all_feedbacks", $feedback->getMeta('comments_for_all_feedbacks') ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
