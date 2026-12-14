<div class="ilm-admin-page">
<main>
                <div class="container-fluid px-4">
                    {{-- <h1 class="mt-4">Dashboard</h1> --}}
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Recent News</li>
                    </ol>
                    <div class="row">
                        @if (session()->has('success'))
                            <div class="arlert alert-success">
                                <button class="close" type="button" data-dismiss="alert">X</button>
                                {{ session()->get('success') }}
                            </div>
                        @endif
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <button class="btn btn-primary float-right" data-bs-toggle="modal" data-bs-target="#myModal"><i
                                    class="fa fa-plus"></i> Add New Post</button>

                        </div>
                        <div class="card-body">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Blog Title</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Home page</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($blogs as $rs)
                                        <tr>
                                            <td>{{ $rs->created_at }}</td>
                                            <td>{{ $rs->title }}</td>
                                            <td>{{ $rs->excerpt(140) }}</td>
                                            <td>
                                                <img src="{{ ilm_image_url('images/news', $rs->image) }}" alt="" width="150px">
                                            </td>
                                            <td>
                                                @if($rs->is_featured)
                                                    <span class="badge bg-warning text-dark">★ Featured</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('editBlog', $rs->id) }}" class="btn btn-primary text-black" wire:navigate>Edit</a>
                                                    <a href="{{ route('deleteBlog', $rs->id) }}"
                                                    class="btn btn-danger text-black"
                                                    onclick="return confirm('Are you sure to delete this item?')">Delete</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center mt-3">
                                {{ $blogs->links() }}
                            </div>
                        </div>

                    </div>
                    <!-- The Modal for adding new Event -->
                    <div class="modal fade" id="myModal">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <!-- Modal Header -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Adding News</h4>
                                    <button type="button" class="btn-close text-black" data-bs-dismiss="modal">X</button>
                                </div>

                                <!-- Modal body -->
                                <div class="modal-body">
                                    <form class="form" action="{{ url('saveBlog') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="modal-body">

                                            <div class="row mb-3">
                                                <div class="col-lg-8 col-sm-12">
                                                    <label for="title" class="form-label">Title</label>
                                                    <input type="text" name="title" class="form-control"
                                                        id="title" placeholder="Title">
                                                </div>
                                                <div class="col-lg-4 col-sm-12">
                                                    <label for="author" class="form-label">Author</label>
                                                    <input type="text" name="author" class="form-control"
                                                        id="author" placeholder="Credits goes to who?">
                                                </div>
                                            </div>


                                            <div class="row mb-3 g-3 align-items-end ilm-admin-featured">
                                                <div class="col-lg-4 col-sm-12">
                                                    <label for="event_date" class="form-label">Event date <small class="text-muted">(optional)</small></label>
                                                    <input type="date" name="event_date" id="event_date" class="form-control" value="{{ old('event_date') }}">
                                                </div>
                                                <div class="col-lg-4 col-sm-12">
                                                    <label for="featured_label" class="form-label">Highlight label <small class="text-muted">(optional)</small></label>
                                                    <input type="text" name="featured_label" id="featured_label" class="form-control" maxlength="60" placeholder="e.g. Recent Achievement, Trending" value="{{ old('featured_label') }}">
                                                </div>
                                                <div class="col-lg-4 col-sm-12">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="is_featured" @checked(old('is_featured'))>
                                                        <label class="form-check-label" for="is_featured"><strong>Feature on home page</strong><br><small class="text-muted">Only one post is featured at a time.</small></label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mb-3">
                                                    <label for="summernote" class="form-label">Body</label>
                                                    {{-- <textarea class="form-control" id="blogBody" rows="5" name="body"></textarea> --}}
                                                    <textarea id="blogBody" rows="5" class="form-control" name="body"></textarea>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-6 col-sm-12">
                                                    <label for="image" class="form-label">Blog Cover Image</label>
                                                    <div class="input-group">

                                                        <input type="file" name="image" class="form-control"
                                                            id="image">

                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-sm-12">
                                                    <label for="gallery" class="form-label">Gallery images (select several)</label>
                                                    <div class="input-group">

                                                        <input type="file"class="form-control" id="gallery"
                                                            name="gallery[]" multiple>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <button type="submit" class="btn btn-primary text-black">
                                                <i class="fa fa-save"></i> Publish Now
                                            </button>

                                        </div>
                                    </form>
                                </div>

                                <!-- Modal footer -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger text-black"
                                        data-bs-dismiss="modal">Close</button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </main>
</div>
