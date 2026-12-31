{{-- 
  MediCare HMS - Status Badge Partial
  Standardizes status colors across tables and detail views:
  - Pending: warning (yellow)
  - Approved / Confirmed / Active: success (green)
  - Rejected / Cancelled / Inactive: danger (red)
  - Completed: primary / blue-teal
--}}
@php
    $normalizedStatus = strtolower(trim($status ?? 'pending'));
@endphp

@if (in_array($normalizedStatus, ['pending', 'awaiting', 'on-hold']))
    <span class="badge-status badge-pending">
        <i class="bi bi-clock-history"></i> {{ ucfirst($status ?? 'Pending') }}
    </span>
@elseif (in_array($normalizedStatus, ['approved', 'confirmed', 'active', 'accepted']))
    <span class="badge-status badge-approved">
        <i class="bi bi-check2-circle"></i> {{ ucfirst($status ?? 'Approved') }}
    </span>
@elseif (in_array($normalizedStatus, ['rejected', 'cancelled', 'canceled', 'declined', 'inactive']))
    <span class="badge-status badge-rejected">
        <i class="bi bi-x-circle"></i> {{ ucfirst($status ?? 'Rejected') }}
    </span>
@elseif (in_array($normalizedStatus, ['completed', 'finished', 'resolved']))
    <span class="badge-status badge-completed">
        <i class="bi bi-shield-check"></i> {{ ucfirst($status ?? 'Completed') }}
    </span>
@else
    <span class="badge-status bg-secondary text-white">
        <i class="bi bi-info-circle"></i> {{ ucfirst($status ?? 'Unknown') }}
    </span>
@endif
