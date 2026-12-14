<div class="ilm-page">
@include('frontend.includes.page-hero', ['pageKey' => 'get_involved'])

    <section class="ilm-get-involved-intro">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('involve.intro.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('involve.intro.subtitle') }}</p>
            </div>
        </div>
    </section>

    <section class="ilm-get-involved-ways">
        <div class="container">
            <div class="ilm-mothers-support__grid">
                <article class="ilm-mother-tile ilm-mother-tile--peach">
                    <div class="ilm-mother-tile__icon" aria-hidden="true"><i class="flaticon-heart"></i></div>
                    <h3 class="ilm-mother-tile__title">{{ cms('involve.ways.1.title') }}</h3>
                    <p class="ilm-mother-tile__text">{{ cms('involve.ways.1.text') }}</p>
                    <a class="tp-btn ilm-btn-sm" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Give Now</a>
                </article>
                <article class="ilm-mother-tile ilm-mother-tile--clay">
                    <div class="ilm-mother-tile__icon" aria-hidden="true"><i class="flaticon-user"></i></div>
                    <h3 class="ilm-mother-tile__title">{{ cms('involve.ways.2.title') }}</h3>
                    <p class="ilm-mother-tile__text">{{ cms('involve.ways.2.text') }}</p>
                    <a class="tp-btn ilm-btn-sm" href="#volunteer">Offer Your Time</a>
                </article>
                <article class="ilm-mother-tile ilm-mother-tile--sage">
                    <div class="ilm-mother-tile__icon" aria-hidden="true"><i class="flaticon-handshake"></i></div>
                    <h3 class="ilm-mother-tile__title">{{ cms('involve.ways.3.title') }}</h3>
                    <p class="ilm-mother-tile__text">{{ cms('involve.ways.3.text') }}</p>
                    <a class="tp-btn ilm-btn-sm" href="{{ route('contacts') }}" wire:navigate>Start a Conversation</a>
                </article>
                <article class="ilm-mother-tile ilm-mother-tile--sand">
                    <div class="ilm-mother-tile__icon" aria-hidden="true"><i class="flaticon-pray"></i></div>
                    <h3 class="ilm-mother-tile__title">{{ cms('involve.ways.4.title') }}</h3>
                    <p class="ilm-mother-tile__text">{{ cms('involve.ways.4.text') }}</p>
                    <a class="tp-btn ilm-btn-sm" href="{{ route('posts') }}" wire:navigate>See Stories</a>
                </article>
            </div>
        </div>
    </section>

    <section class="ilm-get-involved-focus">
        <div class="container">
            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('involve.focus.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('involve.focus.subtitle') }}</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="ilm-involve-focus-item">
                        <h3>{{ cms('involve.focus.1.title') }}</h3>
                        <p>{{ cms('involve.focus.1.text') }}</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ilm-involve-focus-item">
                        <h3>{{ cms('involve.focus.2.title') }}</h3>
                        <p>{{ cms('involve.focus.2.text') }}</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ilm-involve-focus-item">
                        <h3>{{ cms('involve.focus.3.title') }}</h3>
                        <p>{{ cms('involve.focus.3.text') }}</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ilm-involve-focus-item">
                        <h3>{{ cms('involve.focus.4.title') }}</h3>
                        <p>{{ cms('involve.focus.4.text') }}</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-45">
                <a class="tp-btn ilm-btn-orange" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Donate Securely</a>
            </div>
        </div>
    </section>

    <section class="ilm-get-involved-volunteer" id="volunteer">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <h2 class="ilm-section-title">{{ cms('involve.volunteer.title') }}</h2>
                    <p class="ilm-section-subtitle">{{ cms('involve.volunteer.subtitle') }}</p>
                </div>
                <div class="col-lg-7">
                    <div class="ilm-contact-form-box">
                        @if(!empty($successMessage))
                            <div class="alert alert-success">{{ $successMessage }}</div>
                        @elseif(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <form wire:submit="submitVolunteer">
                            <div class="row">
                                <div class="col-md-6 mb-30">
                                    <div class="tp-contact-form__input-box">
                                        <input type="text" wire:model="names" placeholder="Your Name" required>
                                        @error('names') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 mb-30">
                                    <div class="tp-contact-form__input-box">
                                        <input type="email" wire:model="email" placeholder="Your Email" required>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12 mb-30">
                                    <div class="tp-contact-form__input-box">
                                        <textarea wire:model="message" placeholder="How would you like to volunteer?" required></textarea>
                                        @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="tp-btn ilm-btn-orange" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="submitVolunteer">Submit Interest</span>
                                        <span wire:loading wire:target="submitVolunteer">Submitting…</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ilm-mother-cta-band">
        <div class="container text-center">
            <h2 class="ilm-section-title text-white mb-15">{{ cms('involve.cta.title') }}</h2>
            <p class="ilm-section-subtitle text-white mb-30" style="opacity:.85">{{ cms('involve.cta.subtitle') }}</p>
            <div class="ilm-mother-cta-band__actions">
                <a class="tp-btn ilm-btn-orange" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Donate Now</a>
                <a class="tp-btn ilm-btn-outline-light" href="{{ route('contacts') }}" wire:navigate>Contact Us</a>
            </div>
        </div>
    </section>
</div>
