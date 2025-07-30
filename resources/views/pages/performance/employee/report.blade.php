@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3 d-print-none">
        <div class="text-start">
            <div class="actions">
                <a class="btn btn-primary-soft btn-sm mb-2" href="{{ !empty($redirectToPage) ? $redirectToPage :  'javascript:history.go(-1);'}}"><i class="fa fa-arrow-left"></i> Back</a>
            </div>
        </div>
        <div class="text-end">
            <div class="actions">
                <a class="btn btn-primary btn-sm ms-2" href="javascript:window.print();" >
                    <i class="fa-sharp fa-solid fa-download"></i> Print
                </a>
            </div>
        </div>
    </div>
    @can('performance-activity-rating')
        <div class="row mb-3 d-print-none" >
            <div class="col-12">
                <div class="card mx-auto " style="max-width: 900px;">
                    <div class="card-body">
                        <form method="post" class="rate-report" action="{{ route('performance.activity.rate.report', [$assignment->uuid]) }}" enctype="multipart/form-data"  class="needs-validation">
                            @csrf
                            <input type="hidden" name="assignment_id" value="{{ $assignment->uuid }}">
                            @if(!empty($redirectToPage))
                                <input type="hidden" name="redirectToPage" value="{{ $redirectToPage }}">
                            @endif
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rate the employee overall performance (1.0-10) <span class="text-danger required-star"> *</span></label>
                                <input type="number"
                                       name="rating"
                                       id="rating"
                                       min="1"
                                       max="10"
                                       step="0.1"
                                       value="{{ old('rating', $assignment->rating?->rating ?? '') }}"
                                       placeholder="8.5"
                                       class="form-control required-field"
                                       required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="comments" class="form-label">Comments <span class="text-danger required-star"> *</span></label>
                                <textarea id="comments" name="comments" rows="3" class="form-control  required-field" placeholder="write a few words...">{{  old('comments', $assignment->rating?->comments ?? '') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary float-end">Submit Rating</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
    @cannot('performance-activity-rating')
        <div class="row  mb-3 d-print-none" >
            <div class="col-12">
                <div class="card mx-auto" style="max-width: 900px;">
                    <div class="card-body">
                            <div class="mb-3">
                                <label for="rating" class="form-label">Manager's Rating <span class="text-danger required-star"> *</span></label>
                                <input type="text" name="rating" id="rating"
                                       value="{{  $assignment->ratings?->first()->rating ?? 'N/A' }}" readonly disabled
                                       class="form-control  required-field">
                            </div>
                            <div class="mb-3">
                                <label for="comments" class="form-label">Comments <span class="text-danger required-star"> *</span></label>
                                <textarea id="comments" name="comments" rows="3" class="form-control  required-field" readonly disabled>{{ $assignment->comments?->first()->comments ?? 'N/A' }}</textarea>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    @endcannot

    <div class="card mb-4 mx-auto border-print-none" style="max-width: 900px;">
        <div class="card-body">
            <div id="viewData">
                <div class="p-5">
                    <table width="99%">
                        <tbody>
                        <tr>
                            <td class="text-left border-bottom pb-3" colspan="2">
                                <img style="max-width: 200px;" src="{{ Vite::image('logo.png') }}">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="pt-3"><h5 class="fs-16">Weekly Report</h5></td>
                        </tr>
                        <tr>
                            <td width="50%" class="py-1 pe-2"><b>Name:</b> {{ $assignment->user?->employee?->full_name }}</td>
                            <td width="50%" class="py-1 pe-2"><b>Date Submitted:</b> {{ date('d F Y', strtotime($assignment->submitted_at)) }}</td>
                        </tr>
                        <tr>
                            <td width="50%" class="py-1 pe-2"><b>Department:</b> {{ $assignment->user?->employee?->department?->name }}</td>
                            <td width="50%" class="py-1 pe-2"><b>Date Range:</b> {{ $assignment->activity->title }}</td>
                        </tr>
                        </tbody>
                    </table>
                    <br>
                    <h5 class="fs-14">Task Details</h5>
                    <table width="99%" class="activityDatatableReport table table-bordered">
                        <tbody>
                            @if( $assignment->sections->count() )
                                @foreach( $assignment->sections as $key => $section )
                                    <tr class="text-start">
                                        <th width="150px" class="table-light align-middle">{{ $section->title }}</th>
                                        <td>
                                            @if( $section->tasks ->count())
                                                <ul>
                                                    @foreach( $section->tasks as $index => $task )
                                                        <li>{{ $task->title }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
