{{-- 
  MediCare HMS - Pagination Bar UI Partial
  Static Bootstrap 5 pagination component for preview and live data
--}}
@php
    $start = $start ?? 1;
    $end = $end ?? 10;
    $total = $total ?? 25;
@endphp

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 pt-3 mt-3 border-top">
    <div class="text-muted small">
        Showing <span class="fw-semibold text-dark">{{ $start }}</span> to <span class="fw-semibold text-dark">{{ $end }}</span> of <span class="fw-semibold text-dark">{{ $total }}</span> results
    </div>
    <nav aria-label="Table pagination">
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                    <i class="bi bi-chevron-left"></i> Previous
                </a>
            </li>
            <li class="page-item active" aria-current="page">
                <span class="page-link bg-hms border-hms">1</span>
            </li>
            <li class="page-item"><a class="page-link text-hms" href="#">2</a></li>
            <li class="page-item"><a class="page-link text-hms" href="#">3</a></li>
            <li class="page-item">
                <a class="page-link text-hms" href="#">
                    Next <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
</div>
