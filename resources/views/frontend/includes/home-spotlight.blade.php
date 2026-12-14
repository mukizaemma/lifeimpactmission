{{-- Recent achievement: the single featured post from Updates (falls back to the latest post). --}}
@if(!empty($spotlight))
@php
    $spotUrl = route('postSingle', $spotlight->slug);
    $spotDate = $spotlight->displayDate();
    $spotImages = collect();
    if (!empty($spotlight->image)) {
        $spotImages->push($spotlight->imageUrl());
    }
    foreach ($spotlight->Blogimages()->oldest()->take(3)->get() as $img) {
        $spotImages->push($img->imageUrl());
    }
    $spotImages = $spotImages->unique()->take(3)->values();
@endphp
<section class="ilm-spotlight" id="recent-achievement" aria-labelledby="ilm-spotlight-title">
    <div class="container">
        <article class="ilm-spotlight__card wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".1s">
            <a href="{{ $spotUrl }}" class="ilm-spotlight__media ilm-spotlight__media--{{ max($spotImages->count(), 1) }}" wire:navigate aria-hidden="true" tabindex="-1">
                @forelse($spotImages as $src)
                    <span class="ilm-spotlight__img">
                        <img src="{{ $src }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                    </span>
                @empty
                    <span class="ilm-spotlight__placeholder">
                        <svg viewBox="0 0 64 64" width="72" height="72" fill="none" aria-hidden="true">
                            <path d="M32 12 4 26l28 14 22-11v15h4V26L32 12Z" fill="currentColor"/>
                            <path d="M16 34v10c0 4 7.2 8 16 8s16-4 16-8V34l-16 8-16-8Z" fill="currentColor" opacity=".7"/>
                        </svg>
                        <span class="ilm-spotlight__placeholder-date">Photos coming soon</span>
                    </span>
                @endforelse
                @if($spotDate)
                    <span class="ilm-spotlight__date">
                        <strong>{{ $spotDate->format('d') }}</strong>
                        <span>{{ $spotDate->format('M Y') }}</span>
                    </span>
                @endif
            </a>

            <div class="ilm-spotlight__body">
                <span class="ilm-spotlight__label">
                    <span class="ilm-spotlight__pulse" aria-hidden="true"></span>
                    {{ $spotlight->label() }}
                </span>
                <h2 class="ilm-spotlight__title" id="ilm-spotlight-title">
                    <a href="{{ $spotUrl }}" wire:navigate>{{ $spotlight->title }}</a>
                </h2>
                <p class="ilm-spotlight__text">{{ $spotlight->excerpt(260) }}</p>
                <div class="ilm-spotlight__actions">
                    <a class="tp-btn ilm-btn-orange" href="{{ $spotUrl }}" wire:navigate>Read the full story</a>
                    <a class="ilm-spotlight__link" href="{{ route('getInvolved') }}" wire:navigate>
                        Partner with us <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </article>
    </div>
</section>
@endif
