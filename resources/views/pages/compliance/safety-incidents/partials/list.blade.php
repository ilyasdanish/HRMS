<div class="border-0 border-start border-4 border-primary bg-primary p-4" style="--bs-bg-opacity: .1;">
    Requirements of <u>injury notification:</u>
    <ul>
        <li>Employers must keep a Register of Injuries at each workplace for employees to record any workplace injury or illness.</li>
        <li>An injured worker (or someone acting on their behalf) must notify the employer in writing of any work-related injury or illness within 30 days of becoming aware of the injury or illness.</li>
        <li>Employer must provide written confirmation to the injured worker that they received notification of the injury or illness.</li>
        <li>Employers should provide a signed and dated copy of this entry to the injured worker.</li>
    </ul>
</div>
@can( 'safety-incident-create' )
    <a class="btn btn-primary text-white btn-sm create-si-document"
       data-bs-toggle="modal"
       data-bs-target="#addEditSiFormModal"
       data-bs-row-id=""
       data-bs-employee=""
       data-bs-incident_date=""
       data-bs-incident_time=""
       data-bs-incident_to_time=""
       data-bs-location=""
       data-bs-description=""
       data-bs-injured_body=""
       data-bs-injury_description=""
       data-bs-treatment="0"
       data-bs-region=""
       data-bs-witness=""
       data-bs-type=""
       data-bs-attachments=""
       href="{{ route('safety.incident.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Report an incident
    </a>
@endcan
@if( $groupedRegions )
    <div class="si-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region2" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region2" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="2">
            <option value="" selected>Region</option>
            @foreach( $groupedRegions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif

<button id="archiveSiButton" class="btn btn-secondary btn-sm ms-3" style="display: none;"><i class="fa fa-archive"></i> Archives</button>

<table id="sIDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Date Submitted</th>
        <th>Injured worker</th>
        <th>Approved by</th>
        <th>Region</th>
        <th>Type</th>
        <th>Status</th>
        <th width="230px" class="text-center">Action</th>
    </tr>
    </thead>
</table>



