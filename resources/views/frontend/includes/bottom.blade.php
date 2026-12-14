<section class="ilm-involve">
    <div class="container">
        <div class="ilm-involve__inner wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".2s">
            <div class="row align-items-end g-4">
                <div class="col-lg-7">
                    <h2 class="ilm-involve__title">{{ cms('home.involve.title') }}</h2>
                    <p class="ilm-involve__text">
                        {{ cms('home.involve.text') }}
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="ilm-involve__actions">
                        <a class="tp-btn ilm-btn-orange" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Donate Now</a>
                        <a class="tp-btn ilm-btn-outline" href="{{ route('getInvolved') }}" wire:navigate>Get Involved</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
