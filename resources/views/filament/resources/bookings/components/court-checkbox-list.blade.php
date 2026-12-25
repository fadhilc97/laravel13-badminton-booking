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

@once
    <style>
        .court-picker {
            --cp-text: #1B2430;
            --cp-muted: #546070;
            --cp-border: #DDE2E8;
            --cp-border-hover: #8A94A3;
            --cp-card-bg: #FFFFFF;
            --cp-disabled-bg: #F1F3F5;
            --cp-box-border: #8A94A3;
            --cp-accent: #0F766E;
            --cp-accent-border: #0F766E;
            --cp-accent-bg: #E8F5F3;
            --cp-ok-bg: #DCFCE7;
            --cp-ok-text: #14532D;
            --cp-full-bg: #E5E7EB;
            --cp-full-text: #374151;
            width: 100%;
        }

        .dark .court-picker {
            --cp-text: #F3F4F6;
            --cp-muted: #9CA3AF;
            --cp-border: #374151;
            --cp-border-hover: #6B7280;
            --cp-card-bg: #111827;
            --cp-disabled-bg: #1F2937;
            --cp-box-border: #6B7280;
            --cp-accent: #0F766E;
            --cp-accent-border: #2DD4BF;
            --cp-accent-bg: rgba(20, 184, 166, 0.16);
            --cp-ok-bg: rgba(34, 197, 94, 0.18);
            --cp-ok-text: #86EFAC;
            --cp-full-bg: #374151;
            --cp-full-text: #D1D5DB;
        }

        .court-picker__options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .court-picker__option {
            position: relative;
        }

        .court-picker__input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
            opacity: 0;
        }

        .court-picker__card {
            display: flex;
            align-items: center;
            gap: 16px;
            box-sizing: border-box;
            width: 100%;
            min-height: 76px;
            padding: 12px 18px;
            margin: 0;
            border: 1.5px solid var(--cp-border);
            border-radius: 12px;
            background: var(--cp-card-bg);
            color: var(--cp-text);
            font-family: inherit;
            line-height: 1.35;
            cursor: pointer;
            user-select: none;
            transition: border-color 150ms ease, background-color 150ms ease;
        }

        .court-picker__input:not(:disabled) + .court-picker__card:hover {
            border-color: var(--cp-border-hover);
        }

        .court-picker__input:focus-visible + .court-picker__card {
            outline: 3px solid #1D4ED8;
            outline-offset: 2px;
        }

        .court-picker__box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            width: 26px;
            height: 26px;
            box-sizing: border-box;
            border: 2px solid var(--cp-box-border);
            border-radius: 7px;
            background: var(--cp-card-bg);
            color: #FFFFFF;
            transition: border-color 150ms ease, background-color 150ms ease;
        }

        .court-picker__check {
            width: 16px;
            height: 16px;
            opacity: 0;
            transform: scale(0.75);
            transition: opacity 120ms ease, transform 120ms ease;
        }

        .court-picker__info {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .court-picker__name {
            font-size: 17px;
            font-weight: 600;
            color: var(--cp-text);
        }

        .court-picker__description {
            font-size: 14px;
            color: var(--cp-muted);
        }

        .court-picker__status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: none;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
        }

        .court-picker__status.is-available {
            background: var(--cp-ok-bg);
            color: var(--cp-ok-text);
        }

        .court-picker__status.is-unavailable {
            background: var(--cp-full-bg);
            color: var(--cp-full-text);
        }

        .court-picker__input:checked + .court-picker__card {
            border-color: var(--cp-accent-border);
            background: var(--cp-accent-bg);
        }

        .court-picker__input:checked + .court-picker__card .court-picker__box {
            border-color: var(--cp-accent);
            background: var(--cp-accent);
        }

        .court-picker__input:checked + .court-picker__card .court-picker__check {
            opacity: 1;
            transform: scale(1);
        }

        .court-picker__input:disabled + .court-picker__card {
            border-style: dashed;
            background: var(--cp-disabled-bg);
            cursor: not-allowed;
        }

        .court-picker__input:disabled + .court-picker__card .court-picker__box {
            border-color: var(--cp-box-border);
            background: transparent;
        }

        .court-picker__input:disabled + .court-picker__card .court-picker__check {
            opacity: 0;
        }

        .court-picker__empty {
            margin: 0;
            color: var(--cp-muted);
            font-size: 14px;
        }

        @media (max-width: 560px) {
            .court-picker__card {
                gap: 12px;
                min-height: 64px;
                padding: 10px 14px;
            }

            .court-picker__name {
                font-size: 16px;
            }

            .court-picker__status {
                padding: 5px 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .court-picker__card,
            .court-picker__box,
            .court-picker__check {
                transition: none;
            }
        }
    </style>
@endonce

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
