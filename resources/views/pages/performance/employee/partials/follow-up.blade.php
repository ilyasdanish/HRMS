<div class="section card-section" style="display: none;" data-title="Action Plan & Follow-up">
    <h5 class="text-dark fs-16 my-2">8.1 Immediate Action Items</h5>

    <div class="card mb-3">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-3">Action Item</div>
                <div class="col-3">Owner</div>
                <div class="col-2">Due Date</div>
                <div class="col-3">Status</div>
                <div class="col-1">Actions</div>
            </div>
        </div>
        <div class="card-body pt-0">
            @if( $review->performanceActions->isNotEmpty())
                @foreach( $review->performanceActions as $row => $item)
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <div class="col-3">
                            <input name="actions_items[{{ $item->uuid }}][title]" tabindex="1" placeholder="Click to edit" value="{{ $item->title ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <select name="actions_items[{{ $row }}][owner_id]" class="form-control-plaintext select2 basic-select2 goal-input" placeholder="start typing..." id="actions_items_owner_id_{{ $row }}">
                                <option value="">All</option>
                                @foreach( $allEmployees as $employee )
                                    <option value="{{ $employee->id }}" {{ old('employee_id', $item->owner_id ?? '') ==  $employee->id ? 'selected' : ''}}>
                                        {{ $employee->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-2">
                            <input type="date" name="actions_items[{{ $item->uuid }}][due_date]" tabindex="1" placeholder="mm/dd/yyyy" value="{{ $item->due_date ?? '' }}" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="actions_items[{{ $item->uuid }}][status]" list="datalistStatuses" tabindex="1" placeholder="Type ongoing, completed, delayed, etc." value="{{ $item->status ?? '' }}" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                            <datalist id="datalistStatuses">
                                <option value="ongoing">
                                <option value="completed">
                                <option value="delayed">
                            </datalist>
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endforeach
            @else
                @for( $row=0; $row < 5; $row++)
                    <div class="row {{ $row > 0 ? 'border-top' : '' }} pt-2 mt-2 align-items-center" id="row-{{ $row }}">
                        <div class="col-3">
                            <input name="actions_items[{{ $row }}][title]" tabindex="1" placeholder="Click to edit" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <select name="actions_items[{{ $row }}][owner_id]" class="form-control-plaintext select2 basic-select2 goal-input" placeholder="start typing..." id="actions_items_owner_id_{{ $row }}">
                                <option value="">All</option>
                                @foreach( $allEmployees as $employee )
                                    <option value="{{ $employee->id }}" {{ old('employee_id', '') ==  $employee->id ? 'selected' : ''}}>
                                       {{ $employee->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-2">
                            <input type="date" name="actions_items[{{ $row }}][due_date]" tabindex="1" placeholder="mm/dd/yyyy" value="" class="form-control-plaintext text-muted me-2 px-2 goal-input" >
                        </div>
                        <div class="col-3">
                            <input name="actions_items[{{ $row }}][status]" tabindex="1" list="datalistStatuses" placeholder="Type ongoing, completed, delayed, etc." value="" class="form-control-plaintext text-muted me-2 px-2  goal-input" >
                            <datalist id="datalistStatuses">
                                <option value="ongoing">
                                <option value="completed">
                                <option value="delayed">
                            </datalist>
                        </div>
                        <div class="col-1">
                            <button type="button" class="btn btn-primary-soft btn-sm editGoalBtn"><i class="fa fa-pencil"></i></button>
                        </div>

                    </div>
                @endfor
            @endif
        </div>
    </div>

    <h5 class="text-dark fs-16 my-2">8.2 Review Schedule</h5>
    <div class="card h-100" style="max-width: 300px;">
        <div class="card-body ps-4">
            <p class="mb-2">Next Check-in Date</p>
            @php
                $date = $review->nextReviewDate();
            @endphp
            <div><span class="text-primary fs-30">{{ $date->toFormattedDateString() }}</span> </div>
        </div>
    </div>
</div>
<style>
    .step .title{font-size: 12px;}
    .steps-container{max-width: 80% !important;}
    .step:last-child .title {
        margin-right: -30% !important;
    }
    .select2-container--default .select2-selection, .select2-container--default .select2-selection--multiple{
        outline: none !important;
        box-shadow: 0 0 0 0 !important;
        border-color: transparent !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{ display: none!important;}
</style>
