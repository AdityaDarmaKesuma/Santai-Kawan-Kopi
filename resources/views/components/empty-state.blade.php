@props(['icon' => 'fa-inbox', 'message'])

<div class="empty-state">
    <div class="empty-icon"><i class="fas {{ $icon }}"></i></div>
    <p class="mb-2">{{ $message }}</p>
    {{ $slot }}
</div>
