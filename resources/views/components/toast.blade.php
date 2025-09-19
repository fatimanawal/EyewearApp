@php
    $types = [
        'success' => 'bg-success text-white',
        'error'   => 'bg-danger text-white',
        'warning' => 'bg-warning text-dark',
        'info'    => 'bg-info text-dark',
    ];
@endphp

@foreach (['success', 'error', 'warning', 'info'] as $msg)
    @if(session($msg))
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999">
            <div class="bs-toast toast fade {{ $types[$msg] }}"
                 role="alert" aria-live="assertive" aria-atomic="true"
                 data-bs-delay="3000" data-bs-autohide="true">
                <div class="toast-header {{ $types[$msg] }}">
                    <i class="bx bx-bell me-2"></i>
                    <strong class="me-auto text-capitalize">{{ $msg }}</strong>
                    <small>Just now</small>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    {{ session($msg) }}
                </div>
            </div>
        </div>
    @endif
@endforeach