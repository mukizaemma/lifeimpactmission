<div class="ilm-admin-page">
<main>
    <div class="container-fluid px-4">
        <div class="ilm-admin-head">
            <div>
                <h1 class="ilm-admin-title">Image Gallery</h1>
                <p class="ilm-admin-lead">Drag photos to change the order on the website. New uploads appear first.
                    Photos added to <a href="{{ route('blog.index') }}" wire:navigate>Updates</a> show here automatically — no need to upload them again.</p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#galleryUploadModal">
                <i class="fa fa-plus"></i> Upload Images
            </button>
        </div>

        @if($duplicateGroups->isNotEmpty())
            @php $extraCopies = $duplicateGroups->sum(fn ($g) => $g->count() - 1); @endphp
            <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <strong><i class="fa fa-clone"></i> {{ $extraCopies }} duplicate {{ Str::plural('image', $extraCopies) }} found</strong>
                    in {{ $duplicateGroups->count() }} {{ Str::plural('group', $duplicateGroups->count()) }}. They are marked “Duplicate” below.
                    Removing keeps one copy of each photo (the one used by an update, if any). Update photos are only hidden from the gallery, never deleted from their update.
                </div>
                <form action="{{ route('removeGalleryDuplicates') }}" method="POST"
                      data-confirm="Remove {{ $extraCopies }} duplicate {{ Str::plural('image', $extraCopies) }}? The first copy of each photo is kept."
                      data-confirm-button="Yes, remove duplicates">
                    @csrf
                    <button type="submit" class="btn btn-warning"><i class="fa fa-broom"></i> Remove duplicates</button>
                </form>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header d-flex flex-wrap align-items-center gap-2">
                <div class="ilm-gallery-filters" role="tablist">
                    <button type="button" class="btn btn-sm btn-dark" data-gallery-filter="all">All ({{ $images->count() }})</button>
                    @php $postPhotoCount = $images->filter->isFromPost()->count(); @endphp
                    @if($postPhotoCount)
                        <button type="button" class="btn btn-sm btn-outline-dark" data-gallery-filter="posts">
                            <i class="fa fa-newspaper"></i> From updates ({{ $postPhotoCount }})
                        </button>
                    @endif
                    @foreach($programs as $program)
                        <button type="button" class="btn btn-sm btn-outline-dark" data-gallery-filter="{{ $program->id }}">
                            {{ $program->title }} ({{ $images->where('program_id', $program->id)->count() }})
                        </button>
                    @endforeach
                </div>
                <span class="ms-auto small text-muted" data-gallery-sort-hint>
                    <i class="fa fa-arrows-alt"></i> Drag &amp; drop to reorder
                </span>
            </div>

            <div class="card-body">
                @php
                    $duplicateIds = $duplicateGroups->flatMap(fn ($g) => $g->slice(1)->pluck('id'))->all();
                @endphp
                @if($images->isEmpty())
                    <div class="text-center text-muted py-5">
                        <i class="fa fa-images fa-3x mb-3"></i>
                        <p>No images yet. Click <strong>Upload Images</strong> to add some.</p>
                    </div>
                @else
                    <div class="ilm-gallery-grid" id="ilmGallerySortable" data-reorder-url="{{ route('reorderGallery') }}">
                        @foreach($images as $rs)
                            <div class="ilm-gallery-tile" data-id="{{ $rs->id }}" data-program="{{ $rs->program_id }}" data-source="{{ $rs->isFromPost() ? 'posts' : 'gallery' }}">
                                <div class="ilm-gallery-tile__media">
                                    <span class="ilm-gallery-tile__handle" title="Drag to reorder"><i class="fa fa-grip-vertical"></i></span>
                                    @if(in_array($rs->id, $duplicateIds))
                                        <span class="badge bg-warning text-dark ilm-gallery-tile__badge">Duplicate</span>
                                    @endif
                                    @if($rs->isFromPost())
                                        <span class="badge bg-dark ilm-gallery-tile__source" title="From the update: {{ $rs->post->title ?? '' }}"><i class="fa fa-newspaper"></i> Update</span>
                                    @endif
                                    <img src="{{ $rs->imageUrl() }}" alt="{{ $rs->caption }}" loading="lazy">
                                </div>
                                <div class="ilm-gallery-tile__body">
                                    <div class="small fw-bold text-truncate">{{ $rs->program->title ?? ($rs->isFromPost() ? 'From an update' : 'No program') }}</div>
                                    <div class="small text-muted text-truncate">{{ $rs->caption ?: '—' }}</div>
                                </div>
                                <div class="ilm-gallery-tile__actions">
                                    <a href="{{ route('editGallery', $rs->id) }}" class="btn btn-sm btn-outline-primary" wire:navigate><i class="fa fa-pen"></i> Edit</a>
                                    @if($rs->isFromPost())
                                        <a href="{{ route('destroyGallery', $rs->id) }}" class="btn btn-sm btn-outline-secondary" title="Hide from gallery"
                                           data-confirm="Hide this photo from the gallery? It stays on its update." data-confirm-button="Yes, hide it">
                                            <i class="fa fa-eye-slash"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('destroyGallery', $rs->id) }}" class="btn btn-sm btn-outline-danger" title="Delete"
                                           data-confirm="Delete this image from the gallery?" data-confirm-button="Yes, delete it">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="modal fade" id="galleryUploadModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Upload Images</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('saveGallery') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="galleryImages" class="form-label">Images <small class="text-muted">(you can select several at once)</small></label>
                                <input type="file" id="galleryImages" name="images[]" class="form-control" accept="image/*" multiple required data-ilm-preview="#galleryUploadPreview">
                                <small class="text-muted">Photos already in the gallery (including photos from updates) are skipped automatically.</small>
                                <div id="galleryUploadPreview" class="ilm-upload-preview" aria-live="polite"></div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label for="program_id" class="form-label">Program</label>
                                    <select name="program_id" id="program_id" class="form-select">
                                        <option value="">— None —</option>
                                        @foreach ($programs as $program)
                                            <option value="{{ $program->id }}">{{ $program->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-7">
                                    <label for="caption" class="form-label">Caption <small class="text-muted">(optional, applies to all)</small></label>
                                    <input type="text" id="caption" name="caption" class="form-control" maxlength="255">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" data-ilm-preview-submit><i class="fa fa-upload"></i> Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
(function () {
    var grid = document.getElementById('ilmGallerySortable');
    if (!grid) return;

    var hint = document.querySelector('[data-gallery-sort-hint]');
    var sortable = null;

    function save() {
        var ids = Array.prototype.map.call(grid.querySelectorAll('.ilm-gallery-tile'), function (el) { return el.dataset.id; });
        fetch(grid.dataset.reorderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ ids: ids })
        }).then(function (r) {
            if (!r.ok) throw new Error();
            window.ilmToast && ilmToast('success', 'Gallery order saved');
        }).catch(function () {
            window.ilmAlert && ilmAlert('error', 'Could not save the new order. Please reload and try again.');
        });
    }

    function initSortable() {
        if (!window.Sortable) return setTimeout(initSortable, 150);
        sortable = Sortable.create(grid, {
            animation: 180,
            ghostClass: 'is-ghost',
            chosenClass: 'is-chosen',
            delay: 120,
            delayOnTouchOnly: true,
            onEnd: function (e) { if (e.oldIndex !== e.newIndex) save(); }
        });
    }
    initSortable();

    document.querySelectorAll('[data-gallery-filter]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var value = btn.dataset.galleryFilter;
            document.querySelectorAll('[data-gallery-filter]').forEach(function (b) {
                b.classList.toggle('btn-dark', b === btn);
                b.classList.toggle('btn-outline-dark', b !== btn);
            });
            grid.querySelectorAll('.ilm-gallery-tile').forEach(function (tile) {
                tile.hidden = value !== 'all' && (value === 'posts' ? tile.dataset.source !== 'posts' : tile.dataset.program !== value);
            });
            // Reordering is only allowed on the full list so positions stay consistent.
            if (sortable) sortable.option('disabled', value !== 'all');
            if (hint) hint.innerHTML = value === 'all'
                ? '<i class="fa fa-arrows-alt"></i> Drag &amp; drop to reorder'
                : 'Switch to “All” to reorder';
        });
    });
})();
</script>
</div>
