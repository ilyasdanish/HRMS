@php
    function getRatingValue($ratings, $category, $subcategory, $field) {
        $key = $category . '.' . $subcategory;
        return optional($ratings->get($key)?->first())->$field ?? '';
    }
@endphp
<div class="section card-section" style="display: none;" data-title="Performance Ratings">
    @foreach( $templates->categories as $key => $category)
        @if( in_array( $category->category_name, $ratingCategories ))
            <div class="card mb-3">
                <div class="card-header"><h5 class="text-primary fs-16 my-2">{{ $category->category_name }}</h5></div>
                <div class="card-body">
                    <input type="hidden" name="rating_category[{{ $key }}][name]" value="{{ $category->category_name }}">
                    @foreach( $category->criteria as $index => $ratingCriteria)
                        @php
                            $ratingVal = getRatingValue($ratings, $category->category_name, $ratingCriteria->criteria_name, 'rating');
                            $commentVal = getRatingValue($ratings, $category->category_name, $ratingCriteria->criteria_name, 'comments');
                        @endphp
                        <input type="hidden" name="rating_category[{{ $key }}][criteria][{{ $index }}][name]" value="{{ $ratingCriteria->criteria_name }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="{{ $category->category_name }} {{ $ratingCriteria->criteria_name }}" class="form-label"> {{ $ratingCriteria->criteria_name }} <span class="text-danger"> *</span></label>
                                    @if( $ratingCriteria->criteria_name !== 'Specific Comments')
                                        <div class="rating-starts" >
                                            <div class="stars d-flex justify-content-between align-items-center gap-3 fs-22 " style="max-width: 250px;">
                                                <a class="rate text-secondary fa-regular fa-star" data-value="1" href="#" ></a>
                                                <a class="rate text-secondary fa-regular fa-star" data-value="2" href="#"></a>
                                                <a class="rate text-secondary fa-regular fa-star" data-value="3" href="#"></a>
                                                <a class="rate text-secondary fa-regular fa-star" data-value="4" href="#"></a>
                                                <a class="rate text-secondary fa-regular fa-star" data-value="5" href="#"></a>
                                            </div>
                                            <input type="number" max="5" class="sr-only required-field" name="rating_category[{{ $key }}][criteria][{{ $index }}][rating]" value="{{ $ratingVal ?? '' }}" required>
                                            <div class="invalid-feedback">
                                                Please rate first.
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <textarea id="{{ $category->category_name }} {{ $ratingCriteria->criteria_name }}" tabindex="1" name="rating_category[{{ $key }}][criteria][{{ $index }}][comments]" placeholder="Add comments..." rows="2" class="form-control">{{ $commentVal ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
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
