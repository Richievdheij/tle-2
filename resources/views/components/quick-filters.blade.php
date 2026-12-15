{{--
    Quick filters: a row of filter chips above a table, with "Clear filters" when a non-first filter is active or something was searched.

    <x-quick-filters label="Filter participants" :clear-href="$baseUrl" :filters="[
        ['label' => 'All', 'count' => 46, 'href' => $baseUrl, 'active' => $status === null],
        ['label' => 'Present', 'count' => 38, 'href' => $baseUrl.'?status=present', 'active' => $status === 'present'],
    ]" />

    Props: filters (required; list of ['label', 'count', 'href', 'active'], first is "All"), label (required; group name), clearHref (null hides the link), searched (true while a search term is set).
--}}
@props([
    'filters',
    'label',
    'clearHref' => null,
    'searched' => false,
])

@php
    $filters = array_values($filters);
    $isFiltered = $searched || collect($filters)->skip(1)->contains(fn (array $filter): bool => (bool) ($filter['active'] ?? false));
@endphp

<nav {{ $attributes->class('quick-filters') }} aria-label="{{ $label }}">
    <ul class="quick-filters__list" role="list">
        @foreach ($filters as $filter)
            <li>
                <x-filter-chip
                    :href="$filter['href'] ?? null"
                    :count="$filter['count'] ?? null"
                    :active="(bool) ($filter['active'] ?? false)"
                >{{ $filter['label'] }}</x-filter-chip>
            </li>
        @endforeach
    </ul>

    @if ($isFiltered && $clearHref)
        <a class="quick-filters__clear" href="{{ $clearHref }}">Clear filters</a>
    @endif
</nav>
