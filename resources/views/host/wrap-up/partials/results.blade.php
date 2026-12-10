@use('App\Enums\ResultType')
@use('App\Models\EventResult')

@php
    $ownResults = array_values((array) old('own_results', $result->own_results ?? []));
@endphp

<section class="wrap-up__card wrap-up__card--flush" aria-labelledby="results-title">
    <div class="results">
        <div>
            <h2 class="wrap-up__subtitle" id="results-title">Your results</h2>
            <p class="wrap-up__hint">Filled in automatically. Everyone sees these on the impact page.</p>
        </div>

        <div>
            <p class="results__raised">{{ ResultType::Euro->format($figures->raised()) }}</p>
            <p class="wrap-up__hint">raised for OceanCleanse | {{ $figures->donationCount === 0 ? 'no donations yet' : Str::plural('donation', $figures->donationCount, prependCount: true) }}</p>
        </div>

        <div class="results__sources">
            <progress
                @class(['results__bar', 'results__bar--empty' => $figures->donationCount === 0])
                max="{{ $figures->raised() ?: 1 }}"
                value="{{ $figures->raisedByParticipants }}"
                aria-hidden="true"
            ></progress>

            <dl class="results__legend">
                <div class="results__source results__source--participants">
                    <dt>Participants</dt>
                    <dd class="results__amount">{{ ResultType::Euro->format($figures->raisedByParticipants) }}</dd>
                </div>
                <div class="results__source results__source--visitors">
                    <dt>Visitors</dt>
                    <dd class="results__amount">{{ ResultType::Euro->format($figures->raisedByVisitors) }}</dd>
                </div>
            </dl>
        </div>

        <dl class="results__tiles">
            <div class="results__tile">
                <dt class="results__label">took part</dt>
                <dd class="results__value">{{ $figures->tookPart }}</dd>
            </div>
            <div class="results__tile">
                <dt class="results__label">volunteer hours</dt>
                <dd class="results__value">{{ ResultType::Number->format($figures->volunteerHours()) }}</dd>
            </div>
            <div class="results__tile">
                <dt class="results__label">event duration</dt>
                <dd class="results__value">{{ $figures->hours > 0 ? ResultType::Hours->format($figures->hours) : 'Unknown' }}</dd>
            </div>
        </dl>

        @if ($figures->tookPart === 0 || $figures->donationCount === 0 || $figures->hours <= 0)
            <p class="wrap-up__hint">Results that are still empty don't show on the impact page.</p>
        @endif

        <x-wave-edge to="surface" />
    </div>

    <div class="own-results" data-own-results>
        <div>
            <h3 class="own-results__title">
                <span>Your own results <span class="wrap-up__hint">(optional)</span></span>
                <span class="wrap-up__hint"><span data-own-results-count>{{ count($ownResults) }}</span> of {{ EventResult::MAX_OWN_RESULTS }}</span>
            </h3>
            <p class="wrap-up__hint">Helpers, hours and donations are already counted above. Add what only you know, like bags of litter.</p>
        </div>

        @for ($index = 0; $index < EventResult::MAX_OWN_RESULTS; $index++)
            @include('host.wrap-up.partials.own-result', ['own' => (array) ($ownResults[$index] ?? [])])
        @endfor
    </div>
</section>
