{{-- 
  MediCare HMS - Empty State Block Partial
  Displays a friendly placeholder when tables or lists have no records
--}}
<div class="text-center py-5 px-3">
    <div class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded-circle mb-3" style="width: 70px; height: 70px;">
        <i class="{{ $icon ?? 'bi bi-inbox' }} fs-2 text-secondary"></i>
    </div>
    <h5 class="fw-semibold text-dark mb-1">{{ $title ?? 'No records found' }}</h5>
    <p class="text-muted small mb-3 mx-auto" style="max-width: 380px;">
        {{ $message ?? 'There are no items to display at this time.' }}
    </p>
    @if (!empty($actionText) && !empty($actionUrl))
        <a href="{{ $actionUrl }}" class="btn btn-sm btn-hms">
            {{ $actionText }}
        </a>
    @endif
</div>
