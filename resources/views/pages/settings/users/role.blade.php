
@can( 'role-create' )
    <a class="btn btn-primary text-white  create-role-document"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-region=""
       data-bs-attachments=""
       href="{{ route('roles.create') }}"
       style="display: none"
    >
        <i class="fa fa-plus-circle"></i> Add Role
    </a>
@endcan

<table id="roleDataTable"  class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Name</th>
        <th>Color Scheme</th>
        <th width="100px">Action</th>
    </tr>
    </thead>
</table>

