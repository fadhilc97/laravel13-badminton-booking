@php
    $statePath = $field->getStatePath();
    $wireModelAttribute = $field->applyStateBindingModifiers('wire:model');
    $fieldId = str($field->getId())->replace('.', '-')->toString();
    $labelId = "{$field->getId()}-label";
    $accessibilityAttributes = $field->getAccessibilityAttributes();
    $extraInputAttributes = $field->getExtraInputAttributeBag();
    $options = $field->getOptions();
    $isDisabled = $field->isDisabled();
    $livewireKey = $field->getLivewireKey();
@endphp

@include('filament.resources.bookings.components.court-picker-styles')

<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
    label-tag="div"
>
    <div
        role="group"
        {{ $field->getExtraAlpineAttributeBag()
            ->merge($accessibilityAttributes, escape: false)
            ->merge([
                'aria-labelledby' => filled($field->getLabel()) ? $labelId : null,
            ], escape: false)
            ->class(['court-picker']) }}
    >
        @if (count($options))
            <div class="court-picker__options">
                @foreach ($options as $value => $label)
                    @php
                        $optionId = "{$fieldId}-option-{$value}";
                        $isUnavailable = $field->isOptionDisabled($value, $label);
                        $isOptionDisabled = $isDisabled || $isUnavailable;
                        $description = $field->getDescription($value);
                    @endphp

                    <div
                        wire:key="{{ $livewireKey }}.options.{{ $value }}"
                        class="court-picker__option"
                    >
                        <input
                            type="checkbox"
                            id="{{ $optionId }}"
                            value="{{ $value }}"
                            {{ $wireModelAttribute }}="{{ $statePath }}"
                            @disabled($isOptionDisabled)
                            {{ $extraInputAttributes->class(['court-picker__input']) }}
                        />

                        <label for="{{ $optionId }}" class="court-picker__card">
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
                                <span class="court-picker__name">{{ $label }}</span>

                                @if (filled($description))
                                    <span class="court-picker__description">{{ $description }}</span>
                                @endif
                            </span>

                            <span @class([
                                'court-picker__status',
                                'is-available' => ! $isUnavailable,
                                'is-unavailable' => $isUnavailable,
                            ])>
                                {{ $isUnavailable ? 'Terisi' : 'Tersedia' }}
                            </span>
                        </label>
                    </div>
                @endforeach
            </div>
        @else
            <p class="court-picker__empty">Belum ada lapangan aktif.</p>
        @endif
    </div>
</x-dynamic-component>
