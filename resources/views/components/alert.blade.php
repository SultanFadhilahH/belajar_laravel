{{-- resources/views/components/alert.blade.php --}}
<div class="alert alert-{{ $type ?? 'info' }} alert-dismissible fade show" role="alert">
    @if (($type ?? 'info') === 'success') ✅
    @elseif (($type ?? 'info') === 'danger') ❌
    @elseif (($type ?? 'info') === 'warning') ⚠️
    @else 💡
    @endif

    {{ $message ?? $slot }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
