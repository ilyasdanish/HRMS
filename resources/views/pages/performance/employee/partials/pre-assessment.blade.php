<div class="section card-section" style="display: none;" data-title="Pre-Assessment Preparation">
    @php
        $counter = 0;
    @endphp
    @foreach( $feedbackSelfRatings as $category => $ratings )
        @php
            $counter++;
        @endphp
        <h5 class="text-dark fs-14 mt-3 mb-2">1.{{ $counter }} {{ $category }}</h5>
        <div class="table-responsive mb-3">
            <table class="table table-bordered mb-0">
                <thead class="table-light fs-12">
                <tr>
                    <th width="25%">Behavior Area</th>
                    <th width="25%">Self-Rating</th>
                    <th width="50%">Comments</th>
                </tr>
                </thead>
                <tbody>
                @foreach( $ratings as $rating )
                    <tr>
                        <td>{{ $rating->subcategory ?? '-' }}</td>
                        <td>{{ $rating->rating ?? '-' }}</td>
                        <td>{{ $rating->comments ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
{{--        <div class="card mb-3">--}}
{{--            <div class="card-header">--}}
{{--                <div class="row align-items-center">--}}
{{--                    <div class="col-3">Behavior Area</div>--}}
{{--                    <div class="col-2">Self-Rating</div>--}}
{{--                    <div class="col-7">Comments</div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="card-body pt-0">--}}
{{--                @foreach( $ratings as $row => $rating )--}}
{{--                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">--}}
{{--                        <div class="col-3">{{ $rating->subcategory ?? '-' }}</div>--}}
{{--                        <div class="col-2">{{ $rating->rating }}</div>--}}
{{--                        <div class="col-7">{{ $rating->comments ?? '-' }}</div>--}}
{{--                    </div>--}}
{{--                @endforeach--}}
{{--            </div>--}}
{{--        </div>--}}
    @endforeach
</div>
