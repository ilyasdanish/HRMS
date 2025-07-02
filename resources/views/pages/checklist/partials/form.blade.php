<input name="row_id" value="{{ $row->id ?? '' }}" type="hidden">
<div class="row mb-3 align-items-center">
    <label for="title" class="col-sm-2 form-label">Title</label>
    <div class="col-sm-10">
        <input type="text" name="title" id="title" value="{{ old('title',  $row->title ?? '') }}" placeholder="Pre-Start Checklist..." class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
    </div>
</div>
<div class="row  mb-3 align-items-center">
    <label for="section_name" class="col-sm-2 form-label">Section Name</label>
    <div class="col-sm-10">
        <input type="text" name="section_name" id="section_name" value="{{ old('section_name',  $row->name ?? '') }}" placeholder="To-dos lists..." class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
    </div>
</div>
<div class="row ">
    <div class="col-md-12">
        <div class="mb-3">
            <h2 class="fs-16">To-do list</h2>
            <div class="todo-wrapper" >
                <div class="sortable-todos">
                    <div class="checklist-item d-flex mb-2 align-items-center">
                        <div class="drag-handle me-2" style="cursor: move;"><span class="fa fa-ellipsis-vertical"></span> </div>
                        <input type="text" name="todos[0][question]" class="form-control me-2" placeholder="To-do list" required>
                        <input type="hidden" name="todos[0][menu_order]" value="0">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-checklist">
                            <i class="fa fa-trash"></i> {{-- Bootstrap icon or use a span with "×" --}}
                        </button>
                    </div>
                </div>
                <button type="button" class="add-checklist btn btn-outline-primary mt-2">
                    <i class="fa fa-plus"></i> Add to-do
                </button>
            </div>
        </div>
    </div>
</div>

