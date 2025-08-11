@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">

            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs dataTableTabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="nav-documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab" aria-controls="nav-documents" aria-selected="true">Overview</button>
            <a  href="{{ route('employee.directory') }}" class="nav-link " id="nav-directory-tab"  type="button" role="tab" aria-controls="nav-directory" aria-selected="true">Employee Directory & Org Chart</a>
        </div>
    </nav>
    <div class="tab-content dataTableTabs" id="nav-tabContent">
        <div class="tab-pane fade show active" id="documents" role="tabpanel" aria-labelledby="nav-documents-tab">
            <h4 class="fs-16 mb-3 mt-4">Company Documents</h4>
            <div class="row row-cols-1 row-cols-sm-3 row-cols-md-2 row-cols-lg-3 g-4 g-lg-4">
                @if( $documents)
                    @foreach( $documents as $document)
                        <div class="col ">
                            <div class="position-relative rounded">
                                <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($document->backgrounds->first()->path)]) }}" alt="How to Navigate" class="img-fluid rounded border">
                                <div class="position-absolute w-100" style="bottom: 10px; z-index: 2;">
                                    <div class="d-flex justify-content-between px-4">
                                        <div class="ms-2 ">
                                            <p class="mb-0 text-white">{{ $document->name }}</p>
                                            <span class="fs-12 text-white-50">Last updated on {{ date('M d, Y', strtotime($document->updated_at ?? now()))  }}</span>
                                        </div>
                                        <div class="flex-grow-1 text-end"><a href="{{ URL::signedRoute('secure.download' , ['uuid' => $document->attachments?->first()->uuid]) }}" target="_blank" class="btn btn-primary btn-sm">View</a></div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection
