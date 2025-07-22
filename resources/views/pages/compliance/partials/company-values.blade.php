
@can( 'company-values-create' )
    <a class="btn btn-primary text-white btn-sm create-company-values"
       data-bs-toggle="modal"
       data-bs-target="#addEditFormModal"
       data-bs-row-id=""
       data-bs-name=""
       data-bs-attachments=""
       href="{{ route('company.values.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
    </a>
@endcan
<table id="companyValuesDataTable" class="table table-hover align-middle dataTable no-footer">
            <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Created By</th>
                <th>Attachments?</th>
                <th width="170px" class="text-center">Action</th>
            </tr>
            </thead>
        </table>


<div class="modal fade" id="addEditFormModal" tabindex="-1" aria-labelledby="addEditFormModalLabel" aria-hidden="true">
    <form method="POST" action="{{ route('company.values.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabel">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.company.values.form', ['routeSave' => route('company.values.save.data'), 'routeDeleteAttachment' => route('company.values.attachment.destroy', ['attachment_id']) ])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>
