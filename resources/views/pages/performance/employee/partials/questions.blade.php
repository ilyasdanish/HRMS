<div class="section card-section" style="display: none;" data-title="Feedback Questions">
    @foreach( $templates->categories as $key => $category)
        @if( in_array( $category->category_name, $questionCategories ))
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="text-primary fs-16 my-2">{{ $category->category_name }}</h5>
                </div>
                <div class="card-body">
                    @foreach( $category->criteria as $index => $question)
                        @php
                            $questionKey = $question->criteria_description;
                            $existingQuestion = $questions[$questionKey] ?? null;
                            $existingComments = $existingQuestion ? $existingQuestion->comments : [];

                            $questionText = str_replace(
                                '{{employee_name}}',
                                '<span class="text-primary">' . e($review->employee->full_name) . '</span>',
                                $question->criteria_description
                            );
                        @endphp
                        <input type="hidden" name="questions[{{ $index }}][name]" value="{{ $question->criteria_description }}">
                        <label for="{{ $question->criteria_name }}" class="form-label py-2">
                            {!! $questionText !!} <span class="text-danger">*</span>
                        </label>
                        <textarea id="{{ $question->criteria_name }}"
                                  name="questions[{{ $index }}][comments]"
                                  rows="2"
                                  class="form-control"
                                  placeholder="Add comments...">{{ old("questions.$index.comments", is_array($existingComments) ? implode("\n", $existingComments) : $existingComments) }}</textarea>
                    @endforeach

                </div>
            </div>
        @endif
    @endforeach
</div>
