@php
    $heroSlides = $slides->isNotEmpty() ? $slides : collect([(object) [
        'image' => null,
        'heading' => cms('home.hero.title'),
        'subheading' => cms('home.hero.subtitle'),
        'button' => 'Donate Now',
        'link' => cms('site.donate_url'),
    ]]);
    $heroFallbackBg = !empty($about->image)
        ? ilm_image_url('images', $about->image)
        : asset('assets/img/slider/slider-3-1.jpg');
@endphp

<div class="tp-slider-3__area p-relative custom-banners ilm-hero">
    <div class="tp-slider-3__wrapper">
        <div class="swiper-container tp-slider-3__active">
            <div class="swiper-wrapper">
                @foreach ($heroSlides as $index => $slide)
                @php
                    $slideBg = !empty($slide->image)
                        ? ilm_image_url('images/slides', $slide->image) : $heroFallbackBg;
                    $subtitle = !empty($slide->subheading)
                        ? $slide->subheading
                        : cms('home.hero.subtitle');
                @endphp
                <div class="swiper-slide">
                    <div class="tp-slider-3__bg z-index fix p-relative ilm-hero-slide" data-background="{{ $slideBg }}">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-xl-10 col-lg-11">
                                    <div class="tp-slider-3__content text-center ilm-hero__content">
                                        <h1 class="tp-slider-3-title ilm-hero__title">
                                            {{ $slide->heading ?: cms('home.hero.title') }}
                                        </h1>
                                        <p class="ilm-hero__lead">{{ $subtitle }}</p>
                                        <div class="ilm-hero__actions">
                                            @if(!empty($slide->button) && !empty($slide->link))
                                                <a class="tp-btn ilm-btn-orange" href="{{ $slide->link }}" @if(str_starts_with($slide->link, 'http')) target="_blank" rel="noopener" @endif>{{ $slide->button }}</a>
                                            @else
                                                <a class="tp-btn ilm-btn-orange" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Donate Now</a>
                                            @endif
                                            <a class="tp-btn ilm-btn-outline" href="#programs">Our Programs</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@if($slides->isNotEmpty())
    @push('head')
        <link rel="preload" as="image" href="{{ ilm_image_url('images/slides', $slides->first()->image) }}">
    @endpush
@endif
