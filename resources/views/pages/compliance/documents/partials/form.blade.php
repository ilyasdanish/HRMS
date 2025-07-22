<input name="row_id" value="{{ $row->uuid ?? '' }}" type="hidden">
<input name="type" value="{{ $formActionType ?? $row->type ?? '' }}" type="hidden">
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name',  $row->name ?? '') }}" placeholder="name" class="form-control  required-field" aria-describedby="emailHelp" autocomplete="off" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="region_id" class="form-label">Region?</label>
            <div class="selectBoxDropdown" data-bs-ajax-url="{{ $routeGetSelect2Route ?? "" }}"
                 data-bs-ajax-method="GET">
                @include('partials.selectbox', ['values' => $groupedRegions, 'select_name' => 'region_id', 'multiple' => true, 'placeholder'=> "Select Region", 'selected_value' => isset($row) && $row->regions ? $row->regions->pluck('id')->toArray() : []])
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="background_image" class="form-label">Background Image</label>
            <input name="background_image" id="background_image" type="file" class="form-control">
            <div class="background_files">
                @if(isset($row->backgrounds))
                    @foreach( $row->backgrounds as $attachment)
                        @php
                            $filetypeParts = explode('/', $attachment->filetype);
                            $extension = strtolower(end($filetypeParts));
                            $fileData = $fileTypes[$extension] ?? $fileTypes['default'];
                        @endphp
                        <div class="file-item">
                            <div class="alert {{ $fileData['color'] }} alert-dismissible fade show mt-3" role="alert">
                                <i class="fa fa-xl {{ $fileData['icon'] }}"></i>
                                <a href="{{ URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]) }}" target="_blank">{{ $attachment->filename }}</a>
                                <a class="btn-close remove-file" data-bs-url="{{ $routeDeleteAttachment }}"  data-bs-id="{{ $attachment->id }}" aria-label="Close"></a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="mb-3">
            <label for="attachments" class="form-label">Upload Document</label>
            <input name="attachments[]" id="attachments" type="file" class="form-control" {{ isset($row) && $row->id && $row->attachments->isNotEmpty() ? '' : 'required' }}>
            <div class="files">
                @if(isset($row->attachments))
                    @foreach($row->attachments as $attachment)
                        @php
                            $filetypeParts = explode('/', $attachment->filetype);
                            $extension = strtolower(end($filetypeParts));
                            $fileData = $fileTypes[$extension] ?? $fileTypes['default'];
                        @endphp
                        <div class="file-item">
                            <div class="alert {{ $fileData['color'] }} alert-dismissible fade show mt-3" role="alert">
                                <i class="fa fa-xl {{ $fileData['icon'] }}"></i>
                                <a href="{{ URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]) }}" target="_blank">{{ $attachment->filename }}</a>
                                <a class="btn-close remove-file" data-bs-url="{{ $routeDeleteAttachment }}"  data-bs-id="{{ $attachment->id }}" aria-label="Close"></a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
