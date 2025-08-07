<div class="section card-section" style="display: none;" data-title="Learning & Development Needs">
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="fs-14 text-primary my-2">Learning & Development Needs</h5>
        </div>
        <div class="card-body sortable-wrapper" >
            <div class="sortable-todos" data-group="learning_development_needs">
                @php
                    $points = $feedback->getMeta('learning_development_needs') ? json_decode($feedback->getMeta('learning_development_needs')) : ['', '', ''];
                @endphp
                @foreach( $points as $point )
                    <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                        <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                        <input type="text" name="learning_development_needs[]" value="{{ $point }}" class="form-control-plaintext me-2 required-field" placeholder="Edit bullet point..." required>
                        <button type="button" class="btn p-0 remove-checklist">
                            <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                        </button>

                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary text-dark addPoint mt-2"><i class="fa fa-plus"></i> Add bullet point</button>
        </div>
    </div>
    @php
        // Decode saved meta data
        $suggestedDevelopmentActivities = json_decode($review->getMeta('suggested_development_activities', '[]'), true);
        $activitiesByName = collect($suggestedDevelopmentActivities)->keyBy('name');
    @endphp

    @foreach(['suggested_development_activities' => 'Suggested Development Activities'] as $key => $category)
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="text-primary fs-16 my-2">{{ $category }}</h5>
            </div>
            <div class="card-body">
                @foreach([
                    'Technical training',
                    'Leadership development',
                    'Mentoring/coaching',
                    'Cross-functional projects',
                    'External courses/certifications',
                    'Job rotation/stretch assignments'
                ] as $index => $criteria)
                    @php
                        $isChecked = $activitiesByName->has($criteria);
                        $savedComment = $activitiesByName[$criteria]['comments'] ?? '';
                    @endphp

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <input
                                    name="{{ $key }}[{{ $index }}][name]"
                                    type="hidden"
                                    value="{{ $criteria }}"
                                >
                                <div class="form-check form-check-inline">
                                    <input
                                        name="{{ $key }}[{{ $index }}][checked]"
                                        class="form-check-input"
                                        type="checkbox"
                                        id="{{ $key }}{{ $criteria }}"
                                        value="1"
                                        {{ $isChecked ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="{{ $key }}{{ $criteria }}">{{ $criteria }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                            <textarea
                                tabindex="1"
                                name="{{ $key }}[{{ $index }}][comments]"
                                placeholder="Add comments..."
                                rows="2"
                                class="form-control"
                            >{{ $savedComment }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach


    @php
        // Decode saved meta data
        $careerAspirations = json_decode($review->getMeta('career_aspirations', '[]'), true);
        $careerAspirationByName = collect($careerAspirations)->keyBy('name');
    @endphp

    @foreach(['career_aspirations' => 'Career Aspirations'] as $key => $category)
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="text-primary fs-16 my-2">{{ $category }}</h5>
            </div>
            <div class="card-body">
                @foreach([
                    "Employee's Career Goals",
                    "Manager's Support Plan",
                ] as $index => $criteria)
                    @php
                        $savedComment = $careerAspirationByName[$criteria]['comments'] ?? '';
                    @endphp

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <input
                                    name="{{ $key }}[{{ $index }}][name]"
                                    type="hidden"
                                    value="{{ $criteria }}"
                                >
                                <div class="form-check form-check-inline">
                                    <label class="form-check-label" for="{{ $key }}{{ $criteria }}">{{ $criteria }}</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                            <textarea
                                tabindex="1"
                                name="{{ $key }}[{{ $index }}][comments]"
                                placeholder="Add comments..."
                                rows="2"
                                class="form-control"
                            >{{ $savedComment }}</textarea>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

</div>
<style>
    .text-secondary{
        --bs-text-opacity: .4;
    }
    .text-warning{
        --bs-warning-rgb: 251, 191, 36;
    }
</style>
