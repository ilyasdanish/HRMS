<div class=" mb-3 ">
    <h5 class="my-3">Educational Detail's</h5>
    <div class="multi_row_container">
        @php
            $educationsArr = isset($row->educations) ? json_decode($row->educations , true) : [];
        @endphp
        @if( !empty( $educationsArr ) )
            @foreach( $educationsArr as $key => $edu)
                <div class="row mb-2 border-bottom range" id="row_id_{{ $key }}">
                    <div class="col-md-3 mb-3">
                        <label for="edu_institute_name{{ $key }}" class="col-form-label">
                            Institution Name
                        </label>
                        <input type="text" name="educations[{{ $key }}][institute]" id="edu_institute_name{{ $key }}"
                               value="{{ $edu['institute']  ?? '' }}"
                               placeholder="" class="form-control markRequired " aria-describedby="edu_institute_name{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="edu_degree_type{{ $key }}" class="col-form-label">
                            Degree Type
                        </label>
                        <input type="text" name="educations[{{ $key }}][type]" id="edu_degree_type{{ $key }}"
                               value="{{ $edu['type']  ?? '' }}"
                               placeholder="" class="form-control markRequired " aria-describedby="edu_degree_type{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="edu_year{{ $key }}" class="col-form-label">
                            Completion Year
                        </label>
                        <input type="date" name="educations[{{ $key }}][year]" id="edu_year{{ $key }}"
                               value="{{ $edu['year']  ??  '' }}"
                               placeholder="YYYY" class="form-control  markRequired" aria-describedby="edu_year{{ $key }}Help"
                               autocomplete="off">
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="file-upload">
                            <div class="col-form-label">
                                Upload Copy
                            </div>
                            <div class="file-uploader d-flex align-items-center">
                                <label for="edu_copy{{ $key }}" class="drag-upload-btn btn btn-sm btn-success-soft me-2">
                                    Upload
                                    <input type="file" name="educations[{{ $key }}][copy]" id="edu_copy{{ $key }}" class="form-control image-sign sr-only markRequired" accept="image/*,application/pdf">
                                </label>
                                @if( $edu && !empty($edu['copy']))
                                    <a href="{{ Storage::url($edu['copy']) }}" target="_blank"
                                       class="btn btn-primary-soft btn-sm me-1"
                                       data-bs-toggle="tooltip"
                                       data-bs-placement="top"
                                       title="View Copy">
                                        <i class="fa fa-eye"></i>

                                    </a>
                                    <input type="hidden" class="old_copy_input" name="educations[{{ $key }}][old_copy]" value="{{  $edu['copy'] }}">
                                @endif
                                <button type="button" class="btn btn-danger btn-sm me-2 delete_row_button" data-id="{{ $key }}"
                                        @if(count($educationsArr) <= 1) style="display: none;" @endif>
                                    <i class="fa fa-trash"></i>
                                </button>

                                <button type="button" class="btn btn-primary-soft btn-sm me-2 add_row_button"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Add more"
                                        @if(!$loop->last) style="display: none;" @endif>
                                    <i class="fa fa-plus"></i>
                                </button>
                                <span class="status"></span>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="row mb-2 border-bottom range" id="edu_row_0">
                <div class="col-md-3 mb-3">
                    <label for="edu_institute_name0" class="col-form-label">
                        Institution Name
                    </label>
                    <input type="text" name="educations[0][institute]" id="edu_institute_name0"
                           value=""
                           placeholder="" class="form-control  markRequired" aria-describedby="edu_institute_name0Help"
                           autocomplete="off">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="edu_degree_type0" class="col-form-label">
                        Degree Type
                    </label>
                    <input type="text" name="educations[0][type]" id="edu_degree_type0"
                           value=""
                           placeholder="Master's" class="form-control  markRequired" aria-describedby="edu_degree_type0Help"
                           autocomplete="off">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="edu_year0" class="col-form-label">
                        Completion Year
                    </label>
                    <input type="date" name="educations[0][year]" id="edu_year0" maxlength="4"
                           value=""
                           placeholder="YYYY" class="form-control  markRequired" aria-describedby="edu_year0Help"
                           autocomplete="off">
                </div>
                <div class="col-md-3 mb-3">
                    <div class="file-upload">
                        <div class="col-form-label">
                            Upload Copy
                        </div>
                        <div class="file-uploader d-flex align-items-center flex-wrap">
                            <label for="edu_copy0" class="drag-upload-btn btn btn-sm btn-success-soft me-2">
                                Upload
                                <input type="file" name="educations[0][copy]" id="edu_copy0" data-max-size="1" class="form-control image-sign sr-only markRequired" accept="image/*,application/pdf">
                            </label>
                            <button type="button" class="btn btn-danger btn-sm me-2 delete_row_button" data-id="0" style="display: none;"><i class="fa fa-trash"></i></button>
                            <button type="button" class="btn btn-primary-soft btn-sm me-2 add_row_button"  data-bs-toggle="tooltip" data-bs-placement="top" title="Add more"><i class="fa fa-plus"></i></button>
                            <span class="status"></span>
                        </div>

                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

