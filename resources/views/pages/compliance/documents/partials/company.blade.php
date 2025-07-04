
@can( 'document-create' )
    <a class="btn btn-primary text-white btn-sm create-cd-document"
       data-bs-toggle="modal"
       data-bs-target="#addEditFormModal"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region=""
       data-bs-type="company-document"
       data-bs-attachments=""
       href="{{ route('document.create', ['company-document']) }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Upload document
    </a>
@endcan
<div class="cd-filters d-flex align-items-center"  style="display: none;">
    <label for="filter_by_status" class="form-label mb-0 pb-0 me-2">Filter by </label>
    <select id="filter_by_status" class="form-select select2 basic-select2" placeholder="Status" style="max-width: 150px;" data-column="4">
        <option value="">Status</option>
        @foreach( $documentStatuses as $key => $status )
            @if($key== 2) @continue @endif
            <option value="{{ $status[1] }}"> {{ $status[1] }} </option>
        @endforeach
    </select>
</div>

<button id="archiveCdButton" class="btn btn-secondary btn-sm ms-3" style="display: none;"><i class="fa fa-fa-archive"></i> Archives</button>
<table id="cdDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Name</th>
        <th>Last update</th>
        <th>Updated By</th>
        <th>Attachments?</th>
        <th>Status</th>
        <th width="170px" class="text-center">Action</th>
    </tr>
    </thead>
</table>



