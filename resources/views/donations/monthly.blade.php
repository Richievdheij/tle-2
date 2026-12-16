@if ($plans->isNotEmpty())
    <section class="donations__entries" aria-labelledby="monthly-title">
        <h2 class="event-page__title" id="monthly-title">Monthly donations</h2>
        @foreach ($plans as $plan)
            @php($planErrors = $errors->getBag($plan->errorBag()))
            <article class="event-page__card">
                @if ($planErrors->any())
                    <x-alert tone="error" title="Unable to update the monthly donation">{{ $planErrors->first() }}</x-alert>
                @endif
                <div class="donations__tools">
                    <div>
                        <h3>€{{ $plan->amount }} per month</h3>
                        <p class="event-page__hint">Plan #{{ $plan->id }}
                            @if ($plan->next_simulation_on)
                                · Demo
                                @if ($plan->status === 'active')
                                    · Next simulation on {{ $plan->next_simulation_on->format('j M Y') }}
                                @endif
                            @endif
                        </p>
                    </div>
                    <x-tag :tone="$plan->status === 'active' ? 'success' : 'neutral'">{{ ucfirst($plan->status) }}</x-tag>
                </div>

                @if (in_array($plan->status, ['active', 'paused'], true))
                    <div class="donations__row">
                        <form class="donations__search" method="POST" action="{{ route('donations.monthly.update', $plan) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="amount">
                            <x-field name="amount" :id="'amount-'.$plan->id" :bag="$plan->errorBag()" label="New amount in euros" inputmode="decimal" placeholder="10.00" required flush />
                            <x-button type="submit" variant="secondary">Change amount</x-button>
                        </form>
                        <form method="POST" action="{{ route('donations.monthly.update', $plan) }}">
                            @csrf
                            @method('PATCH')
                            <x-button type="submit" name="action" :value="$plan->status === 'active' ? 'pause' : 'resume'" variant="secondary">
                                {{ $plan->status === 'active' ? 'Pause' : 'Resume' }}
                            </x-button>
                        </form>
                    </div>
                    <details class="donations__details">
                        <summary>Cancel monthly donation <x-icon name="chevron-down" /></summary>
                        <p>You can lower the amount or pause instead. Cancelling stops future donations permanently. Previous receipts stay available.</p>
                        <form method="POST" action="{{ route('donations.monthly.update', $plan) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="cancel">
                            <x-button type="submit" variant="danger" name="confirm" value="1">Confirm cancellation<span class="sr-only"> of plan #{{ $plan->id }}</span></x-button>
                        </form>
                    </details>
                @endif

                @if ($staff && $plan->changes->isNotEmpty())
                    <details class="donations__details">
                        <summary>Change history ({{ $plan->changes->count() }}) <x-icon name="chevron-down" /></summary>
                        @foreach ($plan->changes as $change)
                            <div class="donations__row">
                                <p>{{ $change->actor_name }} · {{ $change->created_at->format('j M Y, H:i') }}</p>
                                <strong>{{ ucfirst($change->action) }} · {{ $change->action === 'amount' ? '€'.$change->old_amount.' → €'.$change->new_amount : $change->old_status.' → '.$change->new_status }}</strong>
                            </div>
                        @endforeach
                    </details>
                @endif
            </article>
        @endforeach
    </section>
@endif
