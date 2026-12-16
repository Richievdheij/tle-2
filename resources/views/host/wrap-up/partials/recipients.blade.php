@use('App\Enums\ParticipantStatus')

@php
    $all = $event->participants->count();
    $joined = $event->participants->filter(fn ($participant) => $participant->status->tookPart())->count();
    $cancelled = $event->participants->where('status', ParticipantStatus::Cancelled)->count();
    $noShow = $event->participants->where('status', ParticipantStatus::NoShow)->count();
@endphp

<x-modal
    class="recipients"
    name="recipients"
    title="Who gets your thank-you"
    text="Pick a group, then untick anyone you want to leave out. People who donated always get it."
    fit
    data-recipients
>
    <div class="recipients__groups" role="radiogroup" aria-label="Send to" data-recipients-script hidden>
        @foreach ([
            ['All', $all, 'All sign-ups', 'registered present cancelled no_show'],
            ['Joined', $joined, 'Took part', 'registered present'],
            ['Cancelled', $cancelled, 'Signed off in time', 'cancelled'],
        ] as [$label, $count, $description, $statuses])
            <label class="recipients__group">
                <input class="recipients__radio" type="radio" name="recipient-group" form="recipient-tools" value="{{ $statuses }}">
                <span>
                    <span class="recipients__group-name">{{ $label }} <span class="recipients__group-count">({{ $count }})</span></span>
                    <span class="recipients__group-text">{{ $description }}</span>
                </span>
            </label>
        @endforeach
    </div>

    <div class="recipients__panel">
        <div class="recipients__toolbar" data-recipients-script hidden>
            <label class="recipients__search">
                <x-icon name="search" />
                <span class="sr-only">Search by name</span>
                <input class="recipients__search-input" type="search" form="recipient-tools" placeholder="Search by name" autocomplete="off" data-recipients-search>
            </label>
            <p class="recipients__selected" role="status"><strong data-recipients-selected></strong> of {{ $all }} selected</p>
        </div>

        <div class="quick-filters recipients__filters" role="group" aria-label="Show" data-recipients-script hidden>
            <x-filter-chip active :count="$all" data-recipients-filter="">All</x-filter-chip>
            <x-filter-chip :count="$joined" data-recipients-filter="registered present">Joined</x-filter-chip>
            <x-filter-chip :count="$cancelled" data-recipients-filter="cancelled">Cancelled</x-filter-chip>
            <x-filter-chip :count="$noShow" data-recipients-filter="no_show">No-show</x-filter-chip>
            <button class="quick-filters__clear" type="button" data-recipients-clear hidden>Clear filters</button>
        </div>

        <ul class="recipients__list" role="list" tabindex="0" aria-label="Participants">
            @foreach ($event->participants as $participant)
                <li data-recipient data-status="{{ $participant->status->value }}" data-name="{{ $participant->name }}">
                    <label class="recipients__person">
                        <span class="checkbox__box">
                            <input
                                class="checkbox__control"
                                type="checkbox"
                                name="recipients[]"
                                value="{{ $participant->id }}"
                                form="wrap-up"
                                @checked(old() === [] ? $participant->gets_thank_you : in_array($participant->id, (array) old('recipients')))
                            >
                            <x-icon class="checkbox__check" name="check" size="14" />
                        </span>
                        <x-avatar :name="$participant->name" size="sm" />
                        <span class="recipients__name">{{ $participant->name }}</span>
                        <span class="recipients__status"><x-tag :tone="$participant->status->tone()" :icon="$participant->status->icon()">{{ $participant->status->label() }}</x-tag></span>
                    </label>
                </li>
            @endforeach
        </ul>

        <p class="recipients__empty" data-recipients-empty hidden></p>
    </div>

    <p class="recipients__error" role="alert" data-recipients-error></p>

    <x-slot:actions>
        <x-button variant="secondary" command="close" commandfor="recipients">Cancel</x-button>
        <x-button variant="primary" command="close" commandfor="recipients" data-recipients-save>Save</x-button>
    </x-slot:actions>
</x-modal>
