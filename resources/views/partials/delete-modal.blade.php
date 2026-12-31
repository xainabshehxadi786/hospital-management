{{-- 
  MediCare HMS - Reusable Delete / Action Confirmation Modal Partial
--}}
@php
    $modalId = $modalId ?? 'deleteConfirmModal';
    $title = $title ?? 'Confirm Action';
    $message = $message ?? 'Are you sure you want to proceed with this deletion? This action cannot be undone.';
    $formAction = $formAction ?? '#';
    $submitText = $submitText ?? 'Yes, Delete';
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fs-6 fw-bold" id="{{ $modalId }}Label">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $title }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ $formAction }}" id="{{ $modalId }}Form">
                @csrf
                @method('DELETE')
                <div class="modal-body py-4 text-center">
                    <div class="text-danger mb-3">
                        <i class="bi bi-trash3 fs-1"></i>
                    </div>
                    <p class="mb-0 text-secondary" id="{{ $modalId }}Message">{{ $message }}</p>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" id="{{ $modalId }}SubmitBtn">{{ $submitText }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
