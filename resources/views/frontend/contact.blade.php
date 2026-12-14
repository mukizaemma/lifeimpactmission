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

    @php $waNumber = \App\Models\Setting::whatsappNumber(); @endphp
    <section class="ilm-contact-form-section" id="send-message">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-stretch">
                <div class="col-lg-5">
                    <span class="ilm-kicker">We read every message</span>
                    <h2 class="ilm-section-title">{{ cms('contact.form.title') }}</h2>
                    <p class="ilm-section-subtitle">{{ cms('contact.form.subtitle') }}</p>

                    <ul class="ilm-contact-steps">
                        <li><span><i class="fas fa-pen"></i></span> <em>Write your message here.</em></li>
                        <li><span><i class="fas fa-envelope"></i></span> <em>It goes straight to our team's inbox.</em></li>
                        @if($waNumber)
                            <li><span><i class="fab fa-whatsapp"></i></span> <em>WhatsApp opens with your message ready — tap <strong>Send</strong> to reach us instantly.</em></li>
                        @endif
                    </ul>

                    <div class="ilm-contact-aside">
                        <p>{{ cms('contact.form.aside') }}</p>
                        <a class="tp-btn ilm-btn-orange ilm-btn-sm" href="{{ route('getInvolved') }}" wire:navigate>Get Involved</a>
                    </div>
                    <div class="tp-contact-form__social-box mt-30">
                        @include('frontend.includes.social-links')
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="ilm-msg-card">
                        <div class="ilm-msg-card__head">
                            <div class="ilm-msg-card__icon"><i class="fas fa-paper-plane"></i></div>
                            <div>
                                <h3>Send us a message</h3>
                                <p>We usually reply within one or two working days.</p>
                            </div>
                        </div>

                        <form class="ilm-msg-form" wire:submit="sendMessage" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="ilm-field" for="contact-name">
                                        <span class="ilm-field__label">Your name</span>
                                        <span class="ilm-field__control @error('names') is-invalid @enderror">
                                            <i class="fas fa-user"></i>
                                            <input id="contact-name" type="text" placeholder="e.g. Aline Uwase" wire:model="names"
                                                   autocomplete="name" maxlength="255" required>
                                        </span>
                                        @error('names') <span class="ilm-field__error">{{ $message }}</span> @enderror
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="ilm-field" for="contact-email">
                                        <span class="ilm-field__label">Email address</span>
                                        <span class="ilm-field__control @error('email') is-invalid @enderror">
                                            <i class="fas fa-envelope"></i>
                                            <input id="contact-email" type="email" placeholder="you@example.com" wire:model="email"
                                                   autocomplete="email" inputmode="email" maxlength="255" required>
                                        </span>
                                        @error('email') <span class="ilm-field__error">{{ $message }}</span> @enderror
                                    </label>
                                </div>
                                <div class="col-12">
                                    <label class="ilm-field" for="contact-message">
                                        <span class="ilm-field__label">Your message</span>
                                        <span class="ilm-field__control ilm-field__control--area @error('message') is-invalid @enderror">
                                            <textarea id="contact-message" rows="6" maxlength="3000" wire:model="message" required
                                                      placeholder="How would you like to support or partner with us?"
                                                      oninput="this.closest('.ilm-field').querySelector('[data-count]').textContent = this.value.length"></textarea>
                                        </span>
                                        <span class="ilm-field__foot">
                                            @error('message') <span class="ilm-field__error">{{ $message }}</span> @else <span>At least 10 characters.</span> @enderror
                                            <span class="ilm-field__count"><span data-count>{{ strlen($this->message) }}</span>/3000</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-12 ilm-msg-form__actions">
                                    <button type="submit" class="tp-btn ilm-btn-orange" wire:loading.attr="disabled" wire:target="sendMessage">
                                        <span wire:loading.remove wire:target="sendMessage"><i class="fas fa-paper-plane me-2"></i>Send Message</span>
                                        <span wire:loading wire:target="sendMessage"><span class="spinner-border spinner-border-sm me-2"></span>Sending…</span>
                                    </button>
                                    <p class="ilm-msg-form__note">
                                        <i class="fas fa-lock"></i>
                                        We only use your details to reply to you.
                                        @if($waNumber) WhatsApp will open in a new tab after sending. @endif
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function () {
                // After a message is saved: open WhatsApp (new tab) with the message ready to send.
                if (window.__ilmContactSent) return;
                window.__ilmContactSent = true;
                window.addEventListener('ilm-contact-sent', function (e) {
                    var d = e.detail || {};
                    var hello = d.name ? 'Thank you, ' + String(d.name).replace(/[<>&"]/g, '') + '!' : 'Thank you!';
                    if (!d.whatsapp) {
                        window.ilmAlert && ilmAlert('success', 'Your message has reached our team. We will get back to you soon.', hello);
                        return;
                    }
                    var tab = window.open(d.whatsapp, '_blank');
                    if (tab) {
                        try { tab.opener = null; } catch (err) {}
                        window.ilmAlert && ilmAlert('success', 'Your message has reached our team. WhatsApp opened in a new tab — tap <b>Send</b> there so we see it right away.', hello);
                        return;
                    }
                    // The browser blocked the new tab: offer a button instead.
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'success', title: hello,
                            html: 'Your message has reached our team. Send it on WhatsApp too so we see it right away.',
                            showCancelButton: true, confirmButtonText: '<i class="fab fa-whatsapp"></i> Open WhatsApp',
                            cancelButtonText: 'Close', confirmButtonColor: '#25D366'
                        }).then(function (r) { if (r.isConfirmed) window.open(d.whatsapp, '_blank', 'noopener'); });
                    } else {
                        window.location.href = d.whatsapp;
                    }
                });
            })();
        </script>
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
