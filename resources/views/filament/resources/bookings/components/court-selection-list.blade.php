@php
    $options = $getState() ?? [];
@endphp

@include('filament.resources.bookings.components.court-picker-styles')

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    <div class="court-picker">
        @if (count($options))
            <div class="court-picker__options">
                @foreach ($options as $option)
                    <div class="court-picker__option">
                        <div @class([
                            'court-picker__card',
                            'is-selected' => $option['selected'],
                        ])>
                            <span class="court-picker__box" aria-hidden="true">
                                <svg
                                    class="court-picker__check"
                                    viewBox="0 0 16 16"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M3 8.5l3.2 3L13 4.5" />
                                </svg>
                            </span>

                            <span class="court-picker__info">
                                <span class="court-picker__name">{{ $option['name'] }}</span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="court-picker__empty">Belum ada lapangan dipilih.</p>
        @endif
    </div>
</x-dynamic-component>
