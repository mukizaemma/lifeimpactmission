<div class="ilm-page">
@php
    $galleryImages = $images ?? collect();
    $related = ($relatedBlogs instanceof \Illuminate\Support\Collection)
        ? $relatedBlogs
        : collect($relatedBlogs ?? []);
    $postDate = $blog->displayDate();
    $hasCover = !empty($blog->image);
    $shareUrl = urlencode(route('postSingle', $blog->slug));
    $shareText = urlencode($blog->title);
@endphp

@push('head')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $blog->title }}">
    <meta property="og:description" content="{{ $blog->excerpt(200) }}">
    <meta property="og:url" content="{{ route('postSingle', $blog->slug) }}">
    @if($hasCover)<meta property="og:image" content="{{ $blog->imageUrl() }}">@endif
    <meta name="twitter:card" content="summary_large_image">
@endpush

    <section class="ilm-post-hero {{ $hasCover ? 'ilm-post-hero--image' : '' }}"
        @if($hasCover) style="--ilm-post-cover: url('{{ $blog->imageUrl() }}')" @endif>
        <div class="container">
            <div class="ilm-post-hero__inner">
                <nav class="ilm-post-hero__crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" wire:navigate>Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('posts') }}" wire:navigate>Updates</a>
                </nav>
                @if($blog->is_featured)
                    <span class="ilm-spotlight__label ilm-spotlight__label--light">
                        <span class="ilm-spotlight__pulse" aria-hidden="true"></span>
                        {{ $blog->label() }}
                    </span>
                @endif
                <h1 class="ilm-post-hero__title">{{ $blog->title }}</h1>
                <p class="ilm-post-hero__meta">
                    @if($postDate)
                        <span><i class="fa-regular fa-calendar"></i> {{ $postDate->format('d F Y') }}</span>
                    @endif
                    @if(!empty($blog->author))
                        <span><i class="fa-regular fa-user"></i> {{ $blog->author }}</span>
                    @endif
                    @if($galleryImages->count())
                        <span><i class="fa-regular fa-images"></i> {{ $galleryImages->count() }} photos</span>
                    @endif
                </p>
            </div>
        </div>
    </section>

    <section class="ilm-update-article">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-8">
                    @if($hasCover)
                        <figure class="ilm-update-article__hero">
                            <a href="{{ $blog->imageUrl() }}" data-lightbox="post-cover" data-caption="{{ $blog->title }}" aria-label="View photo">
                                <img src="{{ $blog->imageUrl() }}" alt="{{ $blog->title }}" loading="eager" decoding="async">
                            </a>
                        </figure>
                    @endif

                    <div class="ilm-prose">
                        {!! $blog->bodyHtml() !!}
                    </div>

                    @if($galleryImages->count())
                        <div class="ilm-post-gallery">
                            <h2 class="ilm-post-gallery__title">{{ cms('media.post_gallery_title') }}</h2>
                            <div class="ilm-post-gallery__grid">
                                @foreach($galleryImages as $image)
                                    <a class="ilm-post-gallery__item" href="{{ $image->imageUrl() }}"
                                       data-lightbox="post-gallery" data-caption="{{ $image->caption }}"
                                       aria-label="View photo {{ $loop->iteration }} of {{ $loop->count }}">
                                        <img src="{{ $image->imageUrl() }}" alt="{{ $image->caption ?: $blog->title . ' — photo ' . $loop->iteration }}" loading="lazy" decoding="async">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="ilm-post-share">
                        <span>Share this story</span>
                        <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>

                    <div class="ilm-post-cta">
                        <div>
                            <h3>{{ cms('media.post_cta.title') }}</h3>
                            <p>{{ cms('media.post_cta.text') }}</p>
                        </div>
                        <div class="ilm-post-cta__actions">
                            <a class="tp-btn ilm-btn-orange" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Donate Now</a>
                            <a class="tp-btn ilm-btn-outline" href="{{ route('getInvolved') }}" wire:navigate>Partner With Us</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="ilm-update-sidebar">
                        <h2 class="ilm-update-sidebar__title">More updates</h2>
                        <div class="ilm-update-sidebar__list">
                            @forelse($related as $rs)
                                <a class="ilm-update-related" href="{{ route('postSingle', $rs->slug) }}" wire:navigate>
                                    <span class="ilm-update-related__media">
                                        <img src="{{ ilm_image_url('images/news', $rs->image) }}" alt="" loading="lazy" decoding="async">
                                    </span>
                                    <span class="ilm-update-related__body">
                                        <span class="ilm-update-related__date">{{ optional($rs->displayDate())->format('d M, Y') }}</span>
                                        <span class="ilm-update-related__title">{{ $rs->title }}</span>
                                    </span>
                                </a>
                            @empty
                                <p>More stories will appear here soon.</p>
                            @endforelse
                        </div>
                        <a class="tp-btn ilm-btn-orange ilm-btn-sm mt-20" href="{{ route('posts') }}" wire:navigate>All Updates</a>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    @include('frontend.includes.bottom')
</div>
