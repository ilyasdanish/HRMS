
@can( 'survey-create' )
    <a class="btn btn-primary text-white btn-sm create-company-survey"
       data-bs-toggle="modal"
       data-bs-target="#addEditFormModalSurvey"
       data-bs-row-id=""
       data-bs-title=""
       data-bs-template-id=""
       data-bs-form-data=""
       data-bs-start=""
       data-bs-end=""
       data-bs-repeat_period="tenure"
       data-bs-visibility_days="13"
       href="{{ route('survey.create') }}"
       style="display: none"
    >
        <i class="fa-sharp fa-solid fa-circle-plus"></i> Add New
    </a>
@endcan
<button id="archiveSurveyButton" class="btn btn-secondary btn-sm ms-3" style="display: none;"><i class="fa fa-archive"></i> Archives</button>

<table id="companySurveyDataTable" class="table table-hover align-middle dataTable no-footer">
    <thead class="table-light">
    <tr>
        <th>Survey's Name</th>
        <th>Author</th>
        <th>Repeat period</th>
        <th>Initial sent out date</th>
        <th>Visibility days</th>
        <th>No, of Responses</th>
        <th>Status</th>
        <th width="170px" class="text-center">Action</th>
    </tr>
    </thead>
</table>


<div class="modal fade" id="addEditFormModalSurvey" tabindex="-1" aria-labelledby="addEditFormModalLabelSurvey" aria-hidden="true">
    <form method="POST" action="{{ route('survey.save.data') }}" enctype="multipart/form-data"  class="needs-validation">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEditFormModalLabelSurvey">Add/Edit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pb-0">
                    @include('pages.company.survey.form', ['routeSave' => route('survey.save.data') ])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary btn-prev me-auto" style="display: none;">Previous</button>
                    <button type="button" class="btn btn-light  me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-outline-primary btn-next"  style="display: none;">Next</button>
                    <button type="submit" data-status= "2" class="btn btn-outline-primary btn-complete">Save as draft</button>
                    <button type="submit" data-status= "1" class="btn btn-primary text-white btn-complete">Publish</button>
                </div>
            </div>
        </div>
    </form>
</div>
