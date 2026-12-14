<div class="ilm-page">
@include('frontend.includes.page-hero', ['pageKey' => 'contact'])

    <section class="ilm-contact-info">
        <div class="container">
            @if(!empty($successMessage))
                <div class="alert alert-success text-center mb-40">{{ $successMessage }}</div>
            @elseif(session('success'))
                <div class="alert alert-success text-center mb-40">{{ session('success') }}</div>
            @endif

            <div class="text-center mb-50">
                <h2 class="ilm-section-title">{{ cms('contact.intro.title') }}</h2>
                <p class="ilm-section-subtitle">{{ cms('contact.intro.subtitle') }}</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <article class="ilm-contact-card">
                        <div class="ilm-contact-card__icon"><i class="flaticon-phone"></i></div>
                        <h3>{{ cms('contact.call') }}</h3>
                        <p>
                            <a href="tel:{{ $contact->phone ?? '' }}">{{ $contact->phone ?? '—' }}</a>
                            @if(!empty($contact->phone1))
                                <br><a href="tel:{{ $contact->phone1 }}">{{ $contact->phone1 }}</a>
                            @endif
                        </p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="ilm-contact-card">
                        <div class="ilm-contact-card__icon"><i class="flaticon-email"></i></div>
                        <h3>{{ cms('contact.email') }}</h3>
                        <p><a href="mailto:{{ $contact->email ?? '' }}">{{ $contact->email ?? '—' }}</a></p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="ilm-contact-card">
                        <div class="ilm-contact-card__icon"><i class="flaticon-location"></i></div>
                        <h3>{{ cms('contact.visit') }}</h3>
                        <p>{{ $contact->address ?? 'Rwanda' }}</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="ilm-contact-form-section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5 wow tpfadeLeft" data-wow-duration=".9s" data-wow-delay=".2s">
                    <h2 class="ilm-section-title">{{ cms('contact.form.title') }}</h2>
                    <p class="ilm-section-subtitle">{{ cms('contact.form.subtitle') }}</p>
                    <div class="ilm-contact-aside">
                        <p>{{ cms('contact.form.aside') }}</p>
                        <a class="tp-btn ilm-btn-orange ilm-btn-sm" href="{{ route('getInvolved') }}" wire:navigate>Get Involved</a>
                    </div>
                    <div class="tp-contact-form__social-box mt-30">
                        @include('frontend.includes.social-links')
                    </div>
                </div>
                <div class="col-lg-7 wow tpfadeRight" data-wow-duration=".9s" data-wow-delay=".35s">
                    <div class="ilm-contact-form-box">
                        <form class="form" wire:submit="sendMessage">
                            <div class="row">
                                <div class="col-md-6 mb-30">
                                    <div class="tp-contact-form__input-box">
                                        <input type="text" placeholder="Your Name" wire:model="names" required>
                                        @error('names') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 mb-30">
                                    <div class="tp-contact-form__input-box">
                                        <input type="email" placeholder="Your Email" wire:model="email" required>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12 mb-30">
                                    <div class="tp-contact-form__input-box">
                                        <textarea placeholder="Your Message" wire:model="message" required></textarea>
                                        @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="tp-btn ilm-btn-orange" wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="sendMessage">Send Message</span>
                                        <span wire:loading wire:target="sendMessage">Sending…</span>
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
            <h2 class="ilm-section-title text-white mb-15">{{ cms('contact.cta.title') }}</h2>
            <p class="ilm-section-subtitle text-white mb-30" style="opacity:.85">{{ cms('contact.cta.subtitle') }}</p>
            <div class="ilm-mother-cta-band__actions">
                <a class="tp-btn ilm-btn-orange" href="{{ cms('site.donate_url') }}" target="_blank" rel="noopener">Donate Now</a>
                <a class="tp-btn ilm-btn-outline-light" href="{{ route('getInvolved') }}" wire:navigate>Get Involved</a>
            </div>
        </div>
    </section>
</div>
