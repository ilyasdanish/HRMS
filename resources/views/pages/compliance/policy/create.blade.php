@extends('layouts.app')
@section('main-content')
    <div class="card mb-4">
        <div class="card-header py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fs-17 fw-semi-bold mb-0">{{ $pageTitle }}</h6>
                </div>
                <div class="text-end">
                    <div class="actions">
                        <a class="btn btn-outline-secondary btn-sm mb-2" href="{{ $routeBackToList ?? 'javascript:history.go(-1);' }}"><i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('policy.save.data') }}" class="needs-validation" enctype="multipart/form-data">
            @if( $isUpdate )
                <input name="row_id" value="{{ $row->id }}" type="hidden">
            @endif
            <div class="card-body">
                @csrf
                @include('pages.compliance.policy.partials.form', ['routeSave' => route('policy.save.data'), 'routeDeleteAttachment' => route('attachment.destroy', ['attachment_id']) ])

            </div>
            <div class="modal-footer mb-4">
                <button type="submit" data-status= "0" name="status" value="0" class="btn btn-outline-primary btn-complete me-2">Save as draft</button>
                <button type="submit" data-status= "1" name="status" value="1" class="btn btn-primary text-white btn-complete me-2">Publish</button>
            </div>
        </form>
    </div>
@endsection
@section('custom-scripts-tail')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {

                // Event delegation for removing files
                $(document).on("click", '.remove-file', function (event) {
                    if (event.target.classList.contains("remove-file")) {
                        const fileItem = event.target.closest(".file-item");
                        const fileId = event.target.getAttribute("data-bs-id");

                        // Remove the file from the UI
                        fileItem.remove();
                        const url = '{{ $routeDeleteAttachment }}'.replace('attachment_id', fileId);
                        var method = 'DELETE';
                        var formData = [];
                        ajaxCall(formData, method, url)
                            .done((response) => {
                                if (response.success) {
                                    showToast(response.message, 'success');
                                } else {
                                    showToast(response.message, 'error');
                                }
                            })
                            .fail((xhr, status, error) => {
                                if (xhr.status === 422) {
                                    // Validation error
                                    var errors = xhr.responseJSON.errors;
                                    for (var field in errors) {
                                        console.error('Error: ', errors[field].join(", "));
                                        showToast('Error: ' + errors[field].join(", "), 'error');
                                    }
                                } else {
                                    console.error('Error: ', error);
                                    showToast('Something went wrong!', 'error');
                                }
                            });
                    }
                });
            });
        });
    </script>
@endsection
