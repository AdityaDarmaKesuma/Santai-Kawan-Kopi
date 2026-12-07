@props(['stok', 'minimal', 'satuan' => null, 'showQty' => true])

@php($status = \App\Models\Product::statusFor((int) $stok, (int) $minimal))
@php($icon = ['habis' => 'fa-circle-xmark', 'menipis' => 'fa-triangle-exclamation', 'aman' => 'fa-circle-check'][$status['key']])

<span {{ $attributes->merge(['class' => 'badge text-bg-'.$status['color']]) }} title="Status: {{ $status['label'] }}">
    <i class="fas {{ $icon }} me-1"></i>@if($showQty){{ $stok }} {{ $satuan }}@else{{ $status['label'] }}@endif
</span>
