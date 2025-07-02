<div class=" mb-3 ">
    <h5 class="my-3">Work Experience Detail's</h5>
    <div class="multi_row_container">
        @php
            $workExperienceArr = isset($row->work_experience) ? json_decode($row->work_experience, true): [];
        @endphp
        @if( !empty( $workExperienceArr ) )
            @foreach( $workExperienceArr as $key => $exp)
                <div class="row mb-2 border-bottom range" id="row_id_{{ $key }}">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="exp_company_name{{ $key }}" class="col-form-label">
                            Previous Company Name
                        </label>
                        <input type="text" name="work_experience[{{ $key }}][company]" id="exp_company_name{{ $key }}"
                               value="{{ $exp['company']  ?? '' }}"
                               placeholder="Xyz LLC" class="form-control markRequired " aria-describedby="exp_company_name{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-6 col-lg-3 mb-3">
                        <label for="exp_designation{{ $key }}" class="col-form-label">
                            Designation
                        </label>
                        <input type="text" name="work_experience[{{ $key }}][designation]" id="exp_designation{{ $key }}"
                               value="{{ $exp['designation']  ?? '' }}"
                               placeholder="HR Manager" class="form-control markRequired " aria-describedby="exp_designation{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-6 col-lg-2 mb-3">
                        <label for="exp_start_date{{ $key }}" class="col-form-label">
                            Start Date
                        </label>
                        <input type="date" name="work_experience[{{ $key }}][start_date]" id="exp_start_date{{ $key }}"
                               value="{{ $exp['start_date']  ??  '' }}"
                               placeholder="YYYY" class="form-control  markRequired" aria-describedby="exp_start_date{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-6 col-lg-2 mb-3">
                        <label for="exp_end_date{{ $key }}" class="col-form-label">
                            End Date
                        </label>
                        <input type="date" name="work_experience[{{ $key }}][end_date]" id="exp_end_date{{ $key }}"
                               value="{{ $exp['end_date']  ??  '' }}"
                               placeholder="YYYY" class="form-control  markRequired" aria-describedby="exp_end_date{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-12 col-lg-2  mb-3">
                        <div class="col-form-label d-none d-lg-block">
                            Action
                        </div>
                        <div class="d-flex align-items-center">

                            <button type="button" class="btn btn-danger btn-sm me-2 delete_row_button" data-id="{{ $key }}"
                                    @if(count($workExperienceArr) <= 1) style="display: none;" @endif>
                                <i class="fa fa-trash"></i>
                            </button>

                            <button type="button" class="btn btn-primary-soft btn-sm me-2 add_row_button"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Add more"
                                    @if(!$loop->last) style="display: none;" @endif>
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            @php
                $key = 0;
            @endphp
            <div class="row mb-2 border-bottom range" id="edu_row_0">
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="exp_company_name{{ $key }}" class="col-form-label">
                        Previous Company Name
                    </label>
                    <input type="text" name="work_experience[{{ $key }}][company]" id="exp_company_name{{ $key }}"
                           value=""
                           placeholder="Xyz LLC" class="form-control markRequired " aria-describedby="exp_company_name{{ $key }}Help"
                           autocomplete="off">
                </div>
                <div class="col-md-6 col-lg-3 mb-3">
                    <label for="exp_designation{{ $key }}" class="col-form-label">
                        Designation
                    </label>
                    <input type="text" name="work_experience[{{ $key }}][designation]" id="exp_designation{{ $key }}"
                           value=""
                           placeholder="HR Manager" class="form-control markRequired " aria-describedby="exp_designation{{ $key }}Help"
                           autocomplete="off">
                </div>
                <div class="col-md-6 col-lg-2 mb-3">
                    <label for="exp_start_date{{ $key }}" class="col-form-label">
                        Start Date
                    </label>
                    <input type="date" name="work_experience[{{ $key }}][start_date]" id="exp_start_date{{ $key }}"
                           value=""
                           placeholder="YYYY" class="form-control  markRequired" aria-describedby="exp_start_date{{ $key }}Help"
                           autocomplete="off">
                </div>
                <div class="col-md-6 col-lg-2 mb-3">
                    <label for="exp_end_date{{ $key }}" class="col-form-label">
                        End Date
                    </label>
                    <input type="date" name="work_experience[{{ $key }}][end_date]" id="exp_end_date{{ $key }}"
                               value=""
                               placeholder="YYYY" class="form-control  markRequired me-2 " aria-describedby="exp_end_date{{ $key }}Help"
                               autocomplete="off">
                </div>
                <div class="col-md-12 col-lg-2  mb-3">
                    <div class="col-form-label d-none d-lg-block">
                        Action
                    </div>
                    <div class="d-flex align-items-center">

                        <button type="button" class="btn btn-danger btn-sm me-2 delete_row_button" data-id="{{ $key }}"
                                style="display: none;">
                            <i class="fa fa-trash"></i>
                        </button>

                        <button type="button" class="btn btn-primary-soft btn-sm me-2 add_row_button"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Add more"
                        >
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

