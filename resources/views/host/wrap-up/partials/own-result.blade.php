@use('App\Enums\ResultType')
@use('App\Models\EventResult')

@php
    $type = ResultType::tryFrom($own['type'] ?? '') ?? ResultType::Number;
@endphp

{{-- own-results.js folds the fields into the row once they are filled in. --}}
<fieldset class="own-result" data-own-result>
    <legend class="sr-only">Own result {{ $index + 1 }}</legend>

    <div class="own-result__row" data-own-result-row hidden>
        <p class="own-result__text"><strong class="own-result__value" data-own-result-value></strong> <span data-own-result-name></span></p>
        <span class="own-result__type" data-own-result-type></span>
        <div class="own-result__actions">
            <button class="own-result__edit" type="button" data-own-result-edit>Edit<span class="sr-only"> result {{ $index + 1 }}</span></button>
            <button class="own-result__edit" type="button" data-own-result-cancel hidden>Cancel<span class="sr-only"> editing result {{ $index + 1 }}</span></button>
            <button class="own-result__remove" type="button" data-own-result-remove>
                <x-icon name="close" size="12" label="Remove result {{ $index + 1 }}" />
            </button>
        </div>
    </div>

    <div class="own-result__panel" data-own-result-panel>
        <div class="own-result__fields">
            <p class="own-result__title" data-own-result-title>Add a result</p>

            <div class="own-result__field" role="radiogroup" aria-labelledby="own-result-{{ $index }}-type" aria-describedby="own-result-{{ $index }}-explanation">
                <p class="own-result__label" id="own-result-{{ $index }}-type">What kind of result?</p>
                <div class="own-result__types">
                    @foreach (ResultType::cases() as $option)
                        <label class="own-result__option">
                            <input
                                class="sr-only"
                                type="radio"
                                name="own_results[{{ $index }}][type]"
                                value="{{ $option->value }}"
                                data-label="{{ $option->name }}"
                                data-max="{{ $option->max() }}"
                                data-explanation="{{ $option->explanation() }}"
                                data-amount="{{ $option->example()['amount'] }}"
                                data-example="{{ $option->format($option->example()['amount']) }}"
                                data-name="{{ $option->example()['name'] }}"
                                @checked($option === $type)
                            >
                            {{ $option->name }}
                        </label>
                    @endforeach
                </div>
                <div class="own-result__guide" id="own-result-{{ $index }}-explanation" aria-live="polite">
                    <p data-own-result-explanation>{{ $type->explanation() }}</p>
                    <p class="own-result__example"><span class="own-result__example-label">Preview</span> <strong class="is-example" data-own-result-example-value>{{ $type->format($type->example()['amount']) }}</strong> <span class="is-example" data-own-result-example-name>{{ $type->example()['name'] }}</span></p>
                </div>
            </div>

            <x-field
                name="own_results[{{ $index }}][amount]"
                id="own-result-{{ $index }}-amount"
                type="number"
                label="Amount"
                :value="$own['amount'] ?? null"
                :error="$errors->first('own_results.'.$index.'.amount') ?: null"
                :placeholder="'For example: '.$type->example()['amount']"
                min="0.1"
                max="999999"
                step="0.1"
                data-required="Fill in an amount."
                inputmode="decimal"
                autocomplete="off"
                mark
                flush
            />

            <x-field
                name="own_results[{{ $index }}][name]"
                id="own-result-{{ $index }}-name"
                label="Description"
                :value="$own['name'] ?? null"
                :error="$errors->first('own_results.'.$index.'.name') ?: null"
                :placeholder="'For example: '.$type->example()['name']"
                minlength="3"
                :maxlength="EventResult::MAX_NAME"
                data-required="Describe your result."
                autocomplete="off"
                mark
                flush
            />

            <div data-own-result-add hidden>
                <x-button variant="secondary" icon="plus" icon-position="start" block data-own-result-save>Add result</x-button>
            </div>

        </div>
    </div>
</fieldset>
