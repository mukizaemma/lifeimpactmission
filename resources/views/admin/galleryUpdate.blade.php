<div class="ilm-admin-page">
<main>
    <div class="container-fluid px-4">
        <div class="ilm-admin-head">
            <div>
                <h1 class="ilm-admin-title">Edit Gallery Image</h1>
                <p class="ilm-admin-lead">Change the photo, its program or its caption.</p>
            </div>
            <a href="{{ route('images') }}" class="btn btn-light" wire:navigate><i class="fa fa-arrow-left"></i> Back to gallery</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('updateGallery', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-4">
                            <img src="{{ $data->imageUrl() }}" alt="" class="img-fluid rounded shadow-sm">
                        </div>
                        <div class="col-md-8">
                            @if($data->isFromPost())
                                <div class="alert alert-info">
                                    <i class="fa fa-newspaper"></i> This photo comes from the update
                                    <strong>{{ $data->post->title ?? '' }}</strong>. To replace it, edit
                                    @if($data->post)<a href="{{ route('editBlog', $data->news_id) }}" wire:navigate>that update</a>@else that update @endif.
                                </div>
                            @else
                                <div class="mb-3">
                                    <label for="image" class="form-label">Replace photo <small class="text-muted">(optional)</small></label>
                                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                                </div>
                            @endif
                            <div class="mb-3">
                                <label for="program_id" class="form-label">Program</label>
                                <select name="program_id" id="program_id" class="form-select">
                                    <option value="">— None —</option>
                                    @foreach ($programs as $program)
                                        <option value="{{ $program->id }}" @selected($data->program_id == $program->id)>{{ $program->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="caption" class="form-label">Caption</label>
                                <input type="text" id="caption" class="form-control" name="caption" maxlength="255" value="{{ $data->caption }}">
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
</div>
