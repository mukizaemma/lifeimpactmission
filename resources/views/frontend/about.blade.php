<div class="ilm-page">
@php
        $storyMilestones = [
            [
                'icon' => 'flaticon-map',
                'title' => cms('about.story.1.title'),
                'text' => cms('about.story.1.text'),
            ],
            [
                'icon' => 'flaticon-open-book',
                'title' => cms('about.story.2.title'),
                'text' => cms('about.story.2.text'),
            ],
            [
                'icon' => 'flaticon-home',
                'title' => cms('about.story.3.title'),
                'text' => cms('about.story.3.text'),
            ],
            [
                'icon' => 'flaticon-people',
                'title' => cms('about.story.4.title'),
                'text' => cms('about.story.4.text'),
            ],
        ];

        $coreValues = [
            [
                'icon' => 'flaticon-handshake',
                'title' => cms('about.values.1.title'),
                'text' => cms('about.values.1.text'),
            ],
            [
                'icon' => 'flaticon-love',
                'title' => cms('about.values.2.title'),
                'text' => cms('about.values.2.text'),
            ],
            [
                'icon' => 'flaticon-people',
                'title' => cms('about.values.3.title'),
                'text' => cms('about.values.3.text'),
            ],
            [
                'icon' => 'flaticon-pray',
                'title' => cms('about.values.4.title'),
                'text' => cms('about.values.4.text'),
            ],
        ];
    @endphp

    @include('frontend.includes.page-hero', ['pageKey' => 'about'])

    <section class="ilm-about-story">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".15s">
                    <div class="ilm-about-home__media">
                        <div class="ilm-about-home__frame">
                            @if(!empty($about->image))
                                <img src="{{ ilm_image_url('images', $about->image) }}" alt="About Impact Life Mission" loading="lazy" decoding="async">
                            @endif
                        </div>
                        <div class="ilm-about-home__accent" aria-hidden="true"></div>
                    </div>
                </div>
                <div class="col-lg-6 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".3s">
                    <h2 class="ilm-section-title">{{ cms('about.who.title') }}</h2>
                    <p class="ilm-section-subtitle">{{ cms('about.who.subtitle') }}</p>
                    <div class="ilm-about-story__text">
                        <p>{{ $about->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ilm-vision-mission grey-bg">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('about.vm.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('about.vm.subtitle') }}</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".2s">
                    <article class="ilm-vm-card">
                        <div class="ilm-vm-card__icon" aria-hidden="true"><i class="flaticon-vision"></i></div>
                        <h3 class="ilm-vm-card__title">Our Vision</h3>
                        <p class="ilm-vm-card__text">{{ $mission->vision }}</p>
                    </article>
                </div>
                <div class="col-lg-6 wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".35s">
                    <article class="ilm-vm-card">
                        <div class="ilm-vm-card__icon" aria-hidden="true"><i class="flaticon-mission"></i></div>
                        <h3 class="ilm-vm-card__title">Our Mission</h3>
                        <p class="ilm-vm-card__text">{{ $mission->mission }}</p>
                    </article>
                </div>
            </div>

            <div class="ilm-approach mt-60">
                <div class="text-center mb-40">
                    <h2 class="ilm-section-title">{{ cms('about.how.title') }}</h2>
                    <p class="ilm-section-subtitle">{{ cms('about.how.subtitle') }}</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="ilm-approach__item">
                            <h4>{{ cms('about.how.1.title') }}</h4>
                            <p>{{ cms('about.how.1.text') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ilm-approach__item">
                            <h4>{{ cms('about.how.2.title') }}</h4>
                            <p>{{ cms('about.how.2.text') }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ilm-approach__item">
                            <h4>{{ cms('about.how.3.title') }}</h4>
                            <p>{{ cms('about.how.3.text') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ilm-about-timeline">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('about.story.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('about.story.subtitle') }}</p>
            </div>
            <div class="ilm-timeline-grid">
                @foreach ($storyMilestones as $item)
                    <article class="ilm-timeline-card wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".{{ $loop->iteration + 1 }}s">
                        <div class="ilm-timeline-card__icon" aria-hidden="true">
                            <i class="{{ $item['icon'] }}"></i>
                        </div>
                        <h3 class="ilm-timeline-card__title">{{ $item['title'] }}</h3>
                        <p class="ilm-timeline-card__text">{{ $item['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ilm-core-values grey-bg">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('about.values.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('about.values.subtitle') }}</p>
            </div>
            <div class="row g-4">
                @foreach ($coreValues as $value)
                    <div class="col-lg-3 col-md-6">
                        <article class="ilm-value-card wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".{{ $loop->iteration + 1 }}s">
                            <div class="ilm-value-card__icon" aria-hidden="true">
                                <i class="{{ $value['icon'] }}"></i>
                            </div>
                            <h3 class="ilm-value-card__title">{{ $value['title'] }}</h3>
                            <p class="ilm-value-card__text">{{ $value['text'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if(isset($impacts) && $impacts->isNotEmpty())
    <section class="ilm-about-impact">
        <div class="container">
            <div class="row align-items-end g-4">
                <div class="col-lg-5">
                    <h2 class="ilm-section-title">{{ cms('about.impact.title') }}</h2>
                    <p class="ilm-section-subtitle">{{ cms('about.impact.subtitle') }}</p>
                </div>
                <div class="col-lg-7">
                    <div class="ilm-about-impact__grid">
                        @foreach($impacts->take(4) as $impact)
                            <div class="ilm-about-impact__item wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".{{ $loop->iteration + 1 }}s">
                                <div class="ilm-about-impact__number">{{ $impact->title }}</div>
                                <div class="ilm-about-impact__label">{{ $impact->description }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <section class="ilm-team-section">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('about.team.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('about.team.subtitle') }}</p>
            </div>
            <div class="row justify-content-center">
                @foreach ($staff as $member)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                    <article class="ilm-team-card">
                        <div class="ilm-team-card__media">
                            <img src="{{ ilm_image_url('images/staff', $member->image) }}" alt="{{ $member->names }}" loading="lazy" decoding="async">
                        </div>
                        <h3 class="ilm-team-card__name">{{ $member->names }}</h3>
                        <p class="ilm-team-card__role">{{ $member->position }}</p>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    @if(isset($partners) && $partners->isNotEmpty())
    <section class="ilm-partner-strip grey-bg">
        <div class="container">
            <div class="text-center mb-40">
                <h2 class="ilm-section-title">{{ cms('about.partners.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('about.partners.subtitle') }}</p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="tp-brand-2__wrapper">
                        <div class="swiper-container tp-brand-2__active">
                            <div class="swiper-wrapper">
                                @foreach ($partners as $partner)
                                <div class="swiper-slide">
                                    <div class="tp-brand-2__item text-center">
                                        @if($partner->website)
                                            <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer">
                                                <img src="{{ ilm_image_url('images/partners', $partner->image)}}" alt="Partner logo" loading="lazy" decoding="async">
                                            </a>
                                        @else
                                            <img src="{{ ilm_image_url('images/partners', $partner->image)}}" alt="Partner logo" loading="lazy" decoding="async">
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @include('frontend.includes.home-impact')
    @include('frontend.includes.backImage')
</div>
