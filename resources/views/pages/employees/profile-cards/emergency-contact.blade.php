@if(!empty($currentEmployee->emergency_contact_person) && (!empty($currentEmployee->emergency_contact) || !empty($currentEmployee->emergency_home_phone)))
    <div class="p-3">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="d-inline-flex align-items-center">
                    Primary
                </span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $currentEmployee->emergency_contact_person }}
                    <span class="d-inline-flex mx-1">
                        <i class="ti ti-point-filled text-danger"></i>
                    </span>
                    {{ $currentEmployee->emergency_contact_relationship ?? 'N/A' }}
                </h6>
            </div>
            <div>
                <p class="text-dark">{{ $currentEmployee->emergency_contact ?? 'N/A'}}</p>
                @if( $currentEmployee && !empty($currentEmployee->emergency_home_phone) )
                    <p class="text-dark">{{ $currentEmployee->emergency_home_phone}}</p>
                @endif
            </div>
        </div>
    </div>
@endif
@if(!empty($currentEmployee->emergency_contact2_person) && (!empty($currentEmployee->emergency_contact2) || !empty($currentEmployee->emergency_contact2_home_phone)))
    <div class="p-3 border-top">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <span class="d-inline-flex align-items-center">
                    Secondary
                </span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $currentEmployee->emergency_contact2_person }}
                    <span class="d-inline-flex mx-1">
                        <i class="ti ti-point-filled text-danger"></i>
                    </span>
                    {{ $currentEmployee->emergency_contact2_relationship ?? 'N/A' }}
                </h6>
            </div>
            <div>
                <p class="text-dark">{{ $currentEmployee->emergency_contact2 ?? 'N/A'}}</p>
                @if( $currentEmployee && !empty($currentEmployee->emergency_home_phone2) )
                    <p class="text-dark">{{ $currentEmployee->emergency_contact2_home_phone}}</p>
                @endif
            </div>
        </div>
    </div>
@endif
