<div class="ilm-admin-page">
<div class="card-header">
                <a href="{{ route('blog.index') }}" class="btn btn-primary" wire:navigate>Back</a>
                @if (session()->has('success'))
                    <div class="arlert alert-success">
                        <button class="close" type="button" data-dismiss="alert">X</button>
                        {{ session()->get('success') }}
                    </div>
                @endif
            </div>
            <main>
                <div class="container-fluid px-4">
                    <div class="row">

                    </div>

                    <div class="card mb-4">

                        <div class="card-body">
                            <form class="form" action="{{ url('updateBlog',$blog->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">

                                    <div class="row">
                                        <div class="col-lg-8 col-sm-12">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" class="form-control"  name="title" value="{{$blog->title}}">
                                        </div>
                                        <div class="col-lg-4 col-sm-12">
                                            <label for="author" class="form-label">Author</label>
                                            <input type="text" name="author" class="form-control" value="{{$blog->author}}">
                                        </div>
                                    </div>


                                            <div class="row mt-3 g-3 align-items-end ilm-admin-featured">
                                                <div class="col-lg-4 col-sm-12">
                                                    <label for="event_date" class="form-label">Event date <small class="text-muted">(optional)</small></label>
                                                    <input type="date" name="event_date" id="event_date" class="form-control" value="{{ old('event_date', optional($blog->event_date)->format('Y-m-d')) }}">
                                                </div>
                                                <div class="col-lg-4 col-sm-12">
                                                    <label for="featured_label" class="form-label">Highlight label <small class="text-muted">(optional)</small></label>
                                                    <input type="text" name="featured_label" id="featured_label" class="form-control" maxlength="60" placeholder="e.g. Recent Achievement, Trending" value="{{ old('featured_label', $blog->featured_label) }}">
                                                </div>
                                                <div class="col-lg-4 col-sm-12">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $blog->is_featured))>
                                                        <label class="form-check-label" for="is_featured"><strong>Feature on home page</strong><br><small class="text-muted">Only one post is featured at a time.</small></label>
                                                    </div>
                                                </div>
                                            </div>
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <label for="summernote" class="form-label">Body</label>
                                            <textarea class="form-control" id="blogBody" rows="5" name="body">{!!$blog->body!!}</textarea>
                                        </div>
                                    </div>

                                    <div  class="row mt-3">
                                        <div class="col-lg-4 col-sm-12">
                                            <label for="image" class="form-label">Blog Cover Image</label>
                                            <img src="{{ ilm_image_url('images/news', $blog->image)}}" alt="" width="120px">
                                        </div>
                                        <div class="col-lg-4 col-sm-12">
                                            <label for="image" class="form-label">Blog Cover Image</label>
                                            <div class="input-group">

                                                <input type="file" name="image" class="form-control" id="image">

                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-12">
                                            <label for="image" class="form-label">Replace Gallery Images <small class="text-muted">({{ $blog->Blogimages()->count() }} now)</small></label>
                                            <div class="input-group">

                                                <input type="file" class="form-control" name="gallery[]" multiple>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary text-black">
                                        <i class="fa fa-save"></i> Save Changes
                                    </button>

                                </div>
                            </form>
                        </div>
                    </div>


                </div>
            </main>
</div>
