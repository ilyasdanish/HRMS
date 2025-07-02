@if( $errors->any() )
<div aria-live="polite" aria-atomic="true" class="position-relative">
    <div class="toast-container position-absolute top-0 end-0 p-3">
        @foreach($errors->all() as $error)
            <div class="toast align-items-center text-white bg-danger border-0 nonAjaxToast" role="alert" aria-live="polite" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ $error }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@if( Session::get('success') )
<div class="toast-container position-fixed top-0 end-0 ">
    <div class="p-2" style="z-index: 11">
        <div class="toast align-items-center text-white bg-success border-0 nonAjaxToast" role="alert" aria-live="polite" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session::get('success') }}
                </div>
                <button type="button" class="btn-close me-2 btn-close-white m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>
@endif
@if( Session::get('error') )
<div class="toast-container position-fixed top-0 end-0 ">
    <div class="p-2" style="z-index: 11">
        <div class="toast align-items-center text-white bg-danger border-0 nonAjaxToast" role="alert" aria-live="polite" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session::get('error') }}
                </div>
                <button type="button" class="btn-close me-2 btn-close-white m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>
@endif


<div class="toast-container position-fixed top-0 end-0 ">
    <div class="p-2" style="z-index: 11">
        <div class="toast align-items-center text-white border-0 ajaxToast hide" role="alert" aria-live="polite" aria-atomic="true" >
            <div class="d-flex">
                <div class="toast-body"></div>
                <button type="button" class="btn-close me-2 btn-close-white m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>
