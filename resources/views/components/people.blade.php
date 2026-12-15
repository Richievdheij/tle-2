{{--
    People: overlapping faces with who they are next to them. Names that do not fit in the sentence open in a dialog; resources/js/components/people.js makes a long list searchable.

    <x-people label="Who’s joining" :names="['Anna V.', 'Bram J.']" :total="30" />

    Props: label (required), names (required; only the names people chose to show), total (everyone, also who joined anonymously), id (default "people"; unique per page).
--}}
@props([
    'label',
    'names',
    'total',
    'id' => 'people',
])

@php
    $names = collect($names)->values();
    $anonymous = $total - $names->count();
    $anonymousText = $anonymous === 1 ? '1 anonymous participant' : $anonymous.' anonymous participants';

    // The faces: names first, then anonymous people, five at most.
    $faces = $names->take(5)->pad(min(5, $total), null);
    $rest = $total - $faces->count();

    // The sentence names two people; whoever is left over is in the dialog.
    $hasMore = $names->count() > 2;
    $others = $total - 2;
    $sentence = match (true) {
        $total === 1 && $anonymous === 1 => 'Anonymous participant',
        $hasMore => $names->take(2)->push($others === 1 ? '1 other' : $others.' others')->join(', ', ' and '),
        default => $names->when($anonymous > 0, fn ($list) => $list->concat([$anonymousText]))->join(', ', ' and '),
    };

    $isLong = $names->count() > 10;
    $tones = ['accent', 'primary', 'subtle'];
@endphp

<div {{ $attributes->class(['people', 'people--row' => $total > 2]) }}>
    <div class="people__faces" aria-hidden="true">
        @foreach ($faces as $name)
            <span class="people__face" data-tooltip-host>
                <x-avatar :name="$name" :tone="$name === null ? 'neutral' : $tones[$loop->index % 3]" />
                <x-tooltip position="bottom">{{ $name ?? 'Anonymous' }}</x-tooltip>
            </span>
        @endforeach
        @if ($rest > 0)
            <span class="people__face" data-tooltip-host>
                <x-avatar :initials="'+'.$rest" tone="neutral" />
                <x-tooltip position="bottom">{{ $rest }} more</x-tooltip>
            </span>
        @endif
    </div>

    <div class="people__text">
        <p class="people__label">{{ $label }}@if ($total > 1 && $names->isNotEmpty()) | {{ $total }} participants @endif</p>
        <strong>{{ $sentence }}</strong>
    </div>

    @if ($hasMore)
        <x-button class="people__button" variant="secondary" command="show-modal" commandfor="{{ $id }}">View participants</x-button>

        <x-modal
            name="{{ $id }}"
            title="Participants"
            :text="$total.' people joined. You only see the names people chose to show.'"
            fit
            data-people
        >
            @if ($isLong)
                <div data-people-tools hidden>
                    <x-field name="{{ $id }}-search" type="search" label="Search by name" autocomplete="off" flush data-people-search />
                </div>
            @endif

            <ul @class(['people__list', 'people__list--long' => $isLong]) role="list" @if ($isLong) tabindex="0" aria-label="Participants" @endif>
                @foreach ($names->sort(SORT_NATURAL | SORT_FLAG_CASE)->values() as $name)
                    <li class="people__person" data-person>
                        <x-avatar :name="$name" size="sm" :tone="$tones[$loop->index % 3]" />
                        <span>{{ $name }}</span>
                    </li>
                @endforeach
                @if ($anonymous > 0)
                    <li class="people__person people__person--wide" data-person>
                        <x-avatar size="sm" tone="neutral" />
                        <span>{{ $anonymousText }}</span>
                    </li>
                @endif
                @if ($isLong)
                    <li class="people__empty" role="status" data-people-empty></li>
                @endif
            </ul>

            <x-slot:actions>
                <x-button variant="secondary" command="close" commandfor="{{ $id }}" autofocus>Close</x-button>
            </x-slot:actions>
        </x-modal>
    @endif
</div>
