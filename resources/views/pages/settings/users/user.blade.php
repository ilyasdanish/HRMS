
@can( 'user-create' )
    <a class="btn btn-primary text-white create-user-document"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region=""
       data-bs-type="onboarding-document"
       data-bs-attachments=""
       href="{{ route('users.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-user"></i> Add User
    </a>
@endcan
@if( $regions )
    <div class="user-filters d-flex align-items-center" style="display: none;">
        <label for="filter_by_region" class="form-label mb-0 pb-0 me-2">Filter by </label>
        <select id="filter_by_region" class="form-select select2 basic-select2" placeholder="Region" style="max-width: 150px;" data-column="2">
            <option value="" selected>Region</option>
            @foreach( $regions as $key => $region )
                <option value="{{ $region['name'] }}"> {{ $region['name'] }} </option>
            @endforeach
        </select>
    </div>
@endif
<table id="userDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Office</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    </thead>
</table>

