<div class="profile-image p-4">
    @if( $currentEmployee && $currentEmployee->profile_image )
        <span
            class="avatar avatar-{{ $imageSize ?? 'xl' }} avatar-rounded border border-2 border-white m-auto d-flex mb-2">
            <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($currentEmployee->profile_image)]) }}" class="img-fluid"
                 alt="{{ $currentEmployee->full_name ?? '' }}"/>
        </span>
    @else
        <span
            class="avatar avatar-{{ $imageSize ?? 'xl' }}  avatar-rounded border border-2 border-white m-auto d-flex mb-2">
            <img  src="{{ $currentEmployee && $currentEmployee->gender == 'female' ?  Vite::image('girl-avatar.png') :  Vite::image('avatar.jpg') }}"
                 alt="Profile picture">
        </span>
    @endif
    <div class="text-center px-3 pb-3 mt-3 ">
        <div class="mb-3">
            <h5 class="d-flex align-items-center justify-content-center mb-1">{{ $currentEmployee->full_name ?? '' }}
                <i class="fa fa-discount-check-filled text-success ms-1"></i></h5>
            <span class="text-muted fw-medium me-2">
                {{ $currentEmployee->position->name ?? 'N/A' }}
            </span>
        </div>
    </div>
</div>
