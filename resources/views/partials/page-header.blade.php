{{-- 
  MediCare HMS - Page Header Partial
  Standardized title, breadcrumbs, and quick action button area
--}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="h4 fw-bold text-dark mb-1">{{ $title ?? 'Page Title' }}</h2>
        @if (!empty($subtitle))
            <p class="text-muted small mb-0">{{ $subtitle }}</p>
        @endif
        @if (!empty($breadcrumbs) && is_array($breadcrumbs))
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    @foreach ($breadcrumbs as $label => $link)
                        @if ($loop->last)
                            <li class="breadcrumb-item active text-hms fw-medium" aria-current="page">{{ $label }}</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ $link }}" class="text-decoration-none text-muted">{{ $label }}</a></li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
    </div>
    @if (!empty($actionText) && !empty($actionUrl))
        <div>
            <a href="{{ $actionUrl }}" class="btn btn-hms d-inline-flex align-items-center gap-2 shadow-sm">
                @if (!empty($actionIcon))
                    <i class="{{ $actionIcon }}"></i>
                @endif
                <span>{{ $actionText }}</span>
            </a>
        </div>
    @endif
</div>
