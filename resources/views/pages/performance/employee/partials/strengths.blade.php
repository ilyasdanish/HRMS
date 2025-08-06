<div class="section card-section" style="display: none;" data-title="Strengths">
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="text-primary fs-16 my-2">Key Strengths & Development Areas</h5>
        </div>
        <div class="card-body pt-0">
            <p class="py-3">{{ $questionOneTitle ?? '' }}</p>
            <div class="sortable-todos">
                @foreach( $questionOneStrengths as $strength )
                    <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                        <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                        <input type="text" name="question1[]" value="{{ $strength }}" class="form-control-plaintext me-2 required-field" placeholder="Edit bullet point..." required>
                        <button type="button" class="btn p-0 remove-checklist">
                            <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                        </button>

                    </div>

                @endforeach
            </div>

            <p class="py-3">{{ $questionTwoTitle ?? '' }}</p>
            <div class="sortable-todos">
                @foreach( $questionTwoStrengths as $strength )
                    <div class="section-item d-flex mb-2 align-items-center rounded border p-2">
                        <div class="drag-handle me-2 d-flex" style="cursor: move;"><span class="fa fa-ellipsis-vertical me-1"></span><span class="fa fa-ellipsis-vertical "></span> </div>
                        <input type="text" name="question2[]" value="{{ $strength }}" class="form-control-plaintext me-2 required-field" placeholder="Edit bullet point..." required>
                        <button type="button" class="btn p-0 remove-checklist">
                            <i class="fa fa-trash text-danger"></i> {{-- Bootstrap icon or use a span with "×" --}}
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        jQuery(document).ready(function ($) {
            $(document).on('click', '.remove-checklist', function () {
                const $item = $(this).closest('.section-item');
                $item.remove();
            });

            // Initialize all sortable-todos
            $('.sortable-todos').each(function () {
                const container = $(this);
                new Sortable(this, {
                    animation: 150,
                    handle: '.drag-handle',
                    ghostClass: 'sortable-ghost',
                });
            });
        });
    });
</script>
