@if( $checklist?->sections?->count())
    @foreach( $checklist->sections as $key => $section )
        <form action="{{ route('employee.checklist.save.ajax.data') }}" method="post" class="card auto-submit-form">
            @csrf
            <input type="hidden" name="checklist_id" value="{{ $checklist->id }}">
            <input type="hidden" name="section_id" value="{{ $section->id }}">
            <div class="card-body">
                <div class="todo-wrapper" >
                    <h5 class="card-title d-flex justify-content-between align-items-center">
                        <input type="text" name="name" value="{{ $section->name ?? '' }}" data-id="{{ $section->uuid }}" class="form-control-plaintext fs-16 me-2" placeholder="To-do list">
                        <button type="button" class="btn rounded-circle p-0 add-todos"><span class="fa fa-plus-circle text-primary fs-20"></span> </button>
                    </h5>
                    <div class="sortable-todos">
                        @if( $section->todos->count())
                        @foreach( $section->todos as $index => $todo )
                        <div class="checklist-item d-flex mb-2 align-items-center rounded border p-2">
                            <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                            <input name="todos[{{ $index }}][checked]" class="form-check-input mt-0 me-1" value="1" type="checkbox" {{ $todo->checked ? 'checked' : '' }} >
                            <input type="text" name="todos[{{ $index }}][question]" value="{{ $todo->question }}" class="form-control-plaintext me-2" placeholder="To-do list" required>
                            <input type="hidden" name="todos[{{ $index }}][menu_order]" value="{{ $todo->menu_order }}">
                            <button type="button" class="btn p-0 remove-checklist">
                                <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                            </button>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </form>
    @endforeach
@endif
