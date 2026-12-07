@props(['bag' => null])

@php($errorBag = $bag ? $errors->getBag($bag) : $errors)

@if($errorBag->any())
    <div {{ $attributes->merge(['class' => 'alert alert-danger d-flex gap-2']) }} role="alert">
        <i class="fas fa-circle-exclamation mt-1"></i>
        <div>
            @if($errorBag->count() === 1)
                {{ $errorBag->first() }}
            @else
                <strong>Periksa kembali isian berikut:</strong>
                <ul class="mb-0 ps-3">
                    @foreach($errorBag->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endif
