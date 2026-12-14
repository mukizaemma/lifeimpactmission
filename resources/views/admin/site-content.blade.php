<div class="ilm-admin-page">
<main>
    <div class="container-fluid px-4">
        <div class="ilm-admin-head">
            <div>
                <h1 class="ilm-admin-title">Texts &amp; Images</h1>
                <p class="ilm-admin-lead">
                    Edit the headings, paragraphs and photos shown on each page. Leave a box empty to use the original text.
                    Photos of programs, mothers, updates, slides, team and partners are edited in their own sections.
                </p>
            </div>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="fa fa-external-link-alt"></i> View website</a>
        </div>

        <ul class="nav nav-pills ilm-content-tabs mb-3" role="tablist">
            @foreach($groups as $groupKey => $group)
                <li class="nav-item" role="presentation">
                    {{-- Plain link: works without JavaScript too (full page load); the script below switches instantly. --}}
                    <a class="nav-link {{ $tab === $groupKey ? 'active' : '' }}" href="{{ route('siteContent', ['tab' => $groupKey]) }}"
                       role="tab" data-content-tab="{{ $groupKey }}" aria-controls="content-pane-{{ $groupKey }}"
                       aria-selected="{{ $tab === $groupKey ? 'true' : 'false' }}">
                        {{ $group['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        @foreach($groups as $groupKey => $group)
        <div class="card mb-4 ilm-content-pane" id="content-pane-{{ $groupKey }}" role="tabpanel" data-content-pane="{{ $groupKey }}" @if($tab !== $groupKey) hidden @endif>
            <div class="card-body">
                <form action="{{ route('updateSiteContent', $groupKey) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @foreach($group['fields'] as $key => $field)
                        @php
                            $name = str_replace('.', '__', $key);
                            $type = $field['type'] ?? 'text';
                            $saved = $values[$key] ?? null;
                            $current = old($name, $saved ?? ($field['default'] ?? ''));
                            $isCustom = $saved !== null && $saved !== '';
                        @endphp
                        <div class="ilm-content-field">
                            <label class="form-label d-flex align-items-center gap-2" for="{{ $name }}">
                                {{ $field['label'] }}
                                @if($isCustom)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="background:#e8f5e9">Edited</span>
                                @endif
                            </label>

                            @if($type === 'image')
                                <div class="ilm-content-image">
                                    @if($isCustom)
                                        <img src="{{ ilm_image_url('images/content', $saved) }}" alt="">
                                    @else
                                        <img src="{{ asset('assets/img/cta/cta-bg.jpg') }}" alt="" style="opacity:.5" title="Using the default photo">
                                    @endif
                                    <div class="flex-grow-1">
                                        <input type="file" class="form-control" id="{{ $name }}" name="{{ $name }}" accept="image/*">
                                        @if($isCustom)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" value="1" id="{{ $name }}_remove" name="{{ $name }}_remove">
                                                <label class="form-check-label small" for="{{ $name }}_remove">Remove and use the default photo</label>
                                            </div>
                                        @else
                                            <small class="text-muted">Currently using the default photo.</small>
                                        @endif
                                    </div>
                                </div>
                            @elseif($type === 'textarea')
                                <textarea class="form-control" id="{{ $name }}" name="{{ $name }}" rows="3" placeholder="{{ $field['default'] ?? '' }}">{{ $current }}</textarea>
                            @else
                                <input type="{{ $type === 'url' ? 'url' : 'text' }}" class="form-control" id="{{ $name }}" name="{{ $name }}"
                                       value="{{ $current }}" placeholder="{{ $field['default'] ?? '' }}">
                            @endif
                        </div>
                    @endforeach

                    <div class="ilm-content-save d-flex gap-2 align-items-center">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save {{ $group['label'] }}</button>
                        <span class="small text-muted">{{ count($group['fields']) }} fields</span>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</main>

<script>
    (function () {
        // Switch tabs without reloading; keep ?tab= in the address so saving returns to the same tab.
        if (window.__ilmContentTabs) return;
        window.__ilmContentTabs = true;
        document.addEventListener('click', function (e) {
            var link = e.target.closest && e.target.closest('[data-content-tab]');
            if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
            var key = link.getAttribute('data-content-tab');
            var pane = document.querySelector('[data-content-pane="' + key + '"]');
            if (!pane) return;
            e.preventDefault();
            document.querySelectorAll('[data-content-tab]').forEach(function (a) {
                var on = a === link;
                a.classList.toggle('active', on);
                a.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            document.querySelectorAll('[data-content-pane]').forEach(function (p) { p.hidden = p !== pane; });
            var url = new URL(window.location.href);
            url.searchParams.set('tab', key);
            history.replaceState(history.state, '', url.toString());
        });
    })();
</script>
</div>
