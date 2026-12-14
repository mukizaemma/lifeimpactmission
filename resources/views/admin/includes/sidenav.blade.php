@php
    $ilmNav = [
        'Overview' => [
            ['route' => 'redirects', 'match' => ['redirects', 'dashboard', 'webMessages', 'messageReply'], 'icon' => 'fa-envelope', 'label' => 'Messages from Visitors'],
        ],
        'Website Content' => [
            ['route' => 'siteContent', 'match' => ['siteContent'], 'icon' => 'fa-pen-nib', 'label' => 'Texts & Images'],
            ['route' => 'slides', 'match' => ['slides', 'editSlide'], 'icon' => 'fa-images', 'label' => 'Home Slides'],
            ['route' => 'pageHeaders', 'match' => ['pageHeaders'], 'icon' => 'fa-panorama', 'label' => 'Page Headers'],
            ['route' => 'background', 'match' => ['background'], 'icon' => 'fa-info-circle', 'label' => 'About Us'],
            ['route' => 'about', 'match' => ['about'], 'icon' => 'fa-bullseye', 'label' => 'Mission & Vision'],
        ],
        'Programs & People' => [
            ['route' => 'getProjects', 'match' => ['getProjects', 'editProject'], 'icon' => 'fa-hands-helping', 'label' => 'Programs'],
            ['route' => 'mothersAdmin', 'match' => ['mothersAdmin', 'editMother'], 'icon' => 'fa-female', 'label' => 'Mothers'],
            ['route' => 'staff', 'match' => ['staff', 'editStaff'], 'icon' => 'fa-users', 'label' => 'Team'],
            ['route' => 'partner', 'match' => ['partner', 'editPartner'], 'icon' => 'fa-handshake', 'label' => 'Partners'],
        ],
        'News & Media' => [
            ['route' => 'blog.index', 'match' => ['blog.index', 'editBlog'], 'icon' => 'fa-newspaper', 'label' => 'Updates'],
            ['route' => 'images', 'match' => ['images', 'editGallery'], 'icon' => 'fa-image', 'label' => 'Image Gallery'],
            ['route' => 'videosAdmin', 'match' => ['videosAdmin', 'editVideo'], 'icon' => 'fa-video', 'label' => 'Video Gallery'],
        ],
        'Settings' => [
            ['route' => 'settings', 'match' => ['settings'], 'icon' => 'fa-cogs', 'label' => 'Contacts & Social Links'],
        ],
    ];
@endphp
<nav class="sb-sidenav accordion sb-sidenav-dark ilm-sidenav" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            @foreach($ilmNav as $heading => $links)
                <div class="sb-sidenav-menu-heading">{{ $heading }}</div>
                @foreach($links as $link)
                    @continue(! Route::has($link['route']))
                    <a class="nav-link {{ request()->routeIs(...$link['match']) ? 'active' : '' }}" href="{{ route($link['route']) }}" wire:navigate>
                        <div class="sb-nav-link-icon"><i class="fa {{ $link['icon'] }} fa-fw"></i></div>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
    <div class="sb-sidenav-footer">
        @auth
            <div class="small">Logged in as</div>
            <div class="text-white text-truncate" title="{{ auth()->user()->email }}">
                {{ auth()->user()->name ?? auth()->user()->email }}
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2" data-loading="Logging out…">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="fas fa-sign-out-alt"></i> Log out
                </button>
            </form>
        @else
            <div class="small">Not logged in</div>
            <a class="btn btn-sm btn-outline-light w-100 mt-2" href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>
