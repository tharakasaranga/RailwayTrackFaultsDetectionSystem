<aside
    class="app-sidebar offcanvas-lg offcanvas-start d-flex flex-column"
    id="app-sidebar"
    tabindex="-1"
    aria-labelledby="sidebar-brand-title"
>
    <div class="d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard') }}" class="sidebar-brand" id="sidebar-brand-title">
            <span class="brand-mark" aria-hidden="true">
                <i class="fa-solid fa-train-subway" aria-hidden="true"></i>
            </span>
            <span>
                <span class="brand-name">Railway Insight</span>
                <span class="brand-caption">Track inspection platform</span>
            </span>
        </a>

        <button
            type="button"
            class="sidebar-close d-lg-none"
            data-bs-toggle="offcanvas"
            data-bs-target="#app-sidebar"
            aria-label="Close navigation menu"
        >
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <div class="sidebar-section-label">Workspace</div>

    <nav class="nav nav-pills flex-column sidebar-nav" aria-label="Main navigation">
        <a
            href="{{ route('dashboard') }}"
            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            @if (request()->routeIs('dashboard')) aria-current="page" @endif
        >
            <i class="sidebar-nav-icon fa-solid fa-gauge-high" aria-hidden="true"></i>
            Dashboard
        </a>

        <a
            href="{{ route('videos.upload') }}"
            class="nav-link {{ request()->routeIs('videos.upload') ? 'active' : '' }}"
            @if (request()->routeIs('videos.upload')) aria-current="page" @endif
        >
            <i class="sidebar-nav-icon fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
            Analyze video
        </a>

        <a
            href="{{ route('videos.index') }}"
            class="nav-link {{ request()->routeIs('videos.index', 'videos.show') ? 'active' : '' }}"
            @if (request()->routeIs('videos.index', 'videos.show')) aria-current="page" @endif
        >
            <i class="sidebar-nav-icon fa-solid fa-film" aria-hidden="true"></i>
            Analysis results
        </a>

        <a
            href="{{ route('models.index') }}"
            class="nav-link {{ request()->routeIs('models.*') ? 'active' : '' }}"
            @if (request()->routeIs('models.*')) aria-current="page" @endif
        >
            <i class="sidebar-nav-icon fa-solid fa-microchip" aria-hidden="true"></i>
            Model registry
        </a>

        <a
            href="{{ route('research.analytics') }}"
            class="nav-link {{ request()->routeIs('research.*') ? 'active' : '' }}"
            @if (request()->routeIs('research.*')) aria-current="page" @endif
        >
            <i class="sidebar-nav-icon fa-solid fa-chart-line" aria-hidden="true"></i>
            Research analytics
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-status"><span class="sidebar-status-dot"></span> Inspection workspace</div>
        <div>YOLO-based fault localization</div>
    </div>
</aside>
