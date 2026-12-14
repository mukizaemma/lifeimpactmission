        <div class="tp-cta-2__area pb-15">
            <div class="tp-cta-2__bg p-relative fix" data-background="{{ cms_image('home.cta.image', !empty($about->image1) ? ilm_image_url('images', $about->image1) : asset('assets/img/cta/cta-bg.jpg')) }}">
                <div class="tp-cta-2__shape-3 d-none d-lg-block">
                    <img src="{{ asset('assets/img/cta/cta-shape-3.png') }}" alt="">
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="tp-cta-2__content text-center">
                                <span class="tp-cta-2__subtitle wow tpfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".3s">{{ cms('home.cta.eyebrow') }}</span>
                                <h4 class="tp-cta-2__title wow tpfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".5s">{{ cms('home.cta.title') }}</h4>
                                <a href="{{ route('getInvolved') }}" class="tp-btn theme-1-bg wow tpfadeUp" data-wow-duration=".9s"
                                data-wow-delay=".7s" wire:navigate>Get Involved</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>