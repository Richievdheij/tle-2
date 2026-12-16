{{-- A donation receipt (one entry, no year) or an annual statement, turned into a PDF by App\Support\Donations\DonationPdf. --}}
@use('App\Support\Donations\DonationPdf')

@php
    $heading = $year === null ? 'Donation receipt' : 'Annual statement';
    $title = $year === null ? 'Donation OC-'.$entries->sole()->id : 'Donations in '.$year;
@endphp

<x-layouts.report :title="$heading.' | '.$title" :heading="$heading" :footer="$title">
    <x-slot:styles>
        .lines { margin-top: 32px; }
        .lines th { padding: 10px 12px; background-color: #f2f5f6; color: #006e7d; font-weight: 600; text-align: left; }
        .lines td { padding: 9px 12px; border-bottom: 1px solid #dde4e8; }
        .lines .lines__amount { text-align: right; }
        .lines__strong { font-weight: 600; }

        .totals { margin-top: 24px; padding: 14px 24px; border-radius: 10px; background-color: #003755; color: #ffffff; }
        .totals td { padding: 4px 0; vertical-align: middle; }
        .totals__label { font-size: 14px; font-weight: 600; }
        .totals__note { color: #b3c2ca; font-size: 11px; line-height: 17px; }
        .totals__amount { font-size: 28px; font-weight: 600; line-height: 36px; text-align: right; }

        .method { margin-top: 24px; }
    </x-slot:styles>

    <h1 class="title">{{ $title }}</h1>

    <table class="details">
        <tr>
            <td class="details__label" width="21.3%">Donor</td>
            <td width="36.8%">{{ DonationPdf::printable($user->name) }}</td>
            <td class="details__label" width="12.1%">Account</td>
            <td width="29.8%">#{{ $user->id }}</td>
        </tr>
        <tr>
            <td class="details__label">Email</td>
            <td colspan="3">{{ $user->email }}</td>
        </tr>
        <tr>
            <td class="details__label">{{ $year === null ? 'Received by' : 'Period' }}</td>
            <td>{{ $year === null ? 'OceanCleanse' : "1 January – 31 December {$year}" }}</td>
            <td class="details__label">Issued</td>
            <td>{{ now()->format('j F Y') }}</td>
        </tr>
    </table>

    <table class="lines">
        <thead>
            <tr>
                <th width="17%">Date</th>
                <th width="15%">Reference</th>
                <th width="36%">Donated to</th>
                <th width="15%">Status</th>
                <th class="lines__amount" width="17%">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entries as $gift)
                <tr>
                    <td>{{ $gift->created_at->format('j M Y') }}</td>
                    <td>OC-{{ $gift->id }}</td>
                    <td class="lines__strong">{{ Str::limit(DonationPdf::printable($gift->event->title ?? 'OceanCleanse'), 80) }}</td>
                    <td>{{ ucfirst($gift->status) }}</td>
                    <td class="lines__amount lines__strong">€{{ $gift->amount }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals together">
        <table>
            @if ($statuses->contains('paid'))
                <tr>
                    <td class="totals__label">Total paid</td>
                    <td class="totals__amount">€{{ $totals['paid'] }}</td>
                </tr>
            @endif
            @if ($statuses->contains('simulated'))
                <tr>
                    <td>
                        <p class="totals__label">Total simulated</p>
                        <p class="totals__note">Examples only, no money was transferred</p>
                    </td>
                    <td class="totals__amount">€{{ $totals['simulated'] }}</td>
                </tr>
            @endif
        </table>
    </div>

    <p class="method together">For personal records only. This document does not establish tax deductibility.</p>
</x-layouts.report>
