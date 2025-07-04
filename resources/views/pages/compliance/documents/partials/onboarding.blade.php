
@can( 'document-onboarding-create' )
    <a class="btn btn-primary text-white btn-sm create-ob-document"
       data-bs-toggle="modal"
       data-bs-target="#addEditFormModal"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region=""
       data-bs-type="onboarding-document"
       data-bs-attachments=""
       href="{{ route('document.create', ['onboarding-document']) }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Upload document
    </a>
@endcan
@if( $groupedRegions )
    <div class="ob-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="3">
            <option value="" selected>Region</option>
            @foreach( $groupedRegions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif

<button id="archiveObButton" class="btn btn-secondary btn-sm ms-3" style="display: none;"><i class="fa fa-archive"></i> Archives</button>

<table id="obDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Name</th>
        <th>Last update</th>
        <th>Updated By</th>
        <th>Region</th>
        <th>Attachments?</th>
        <th>Status</th>
        <th width="170px" class="text-center">Action</th>
    </tr>
    </thead>
</table>



