# Donations

Donating works for everyone with an account, once or monthly. Every payment is simulated: no money is charged, the form never asks for card details and the app never contacts a payment provider.

Not built yet: donating as a guest, donating for a company (company name, KvK number (Dutch Chamber of Commerce) and invoice number) and real payments.

## Donate

1. Log in and open **Donate**. Choose a preset or enter an amount in euros, with a comma or a point.
2. Select **Simulate donation**. A notice confirms the amount, and the donation appears under **My donations**. Sending the same form twice saves it once.

You can also donate through an event, from its impact page. That works once the results are published, and only while the host keeps the donation link open. A donation through an event is always one-time.

## Receipts and the annual statement

Under **My donations**, choose a year and select **Show year**. Download a receipt for one donation, or one PDF for the whole year.

- Only paid and simulated donations appear, each with its own total. Pending and cancelled ones do not.
- The year follows the date of the donation in Europe/Amsterdam.
- The PDF is for personal records. It is not a tax certificate.
- It has the same style as the impact report: both use `<x-layouts.report>` and `App\Support\PdfDocument`. A name in a script that our font does not have, such as Greek, is written in Latin letters.

A simulated donation is never marked as paid. It does not count in the impact figures, and the donor gets no thank-you email for it.

## Monthly donations

Select **Donate → Monthly** and enter an amount. The first donation is saved right away, the next one follows a month later.

- **The scheduler makes the next donations.** It runs `php artisan donations:simulate` every day at 08:00. Locally, start it with `php artisan schedule:work`; on a server it needs a cron job, see "Deployment" in the [README](../README.md#deployment).
- Only active plans whose date has come get a new donation, and never twice. Missed months are not made up for.
- A donor changes the amount, pauses, resumes or cancels under **My donations**. Resuming plans the next donation one month ahead. Cancelling is final. Earlier donations and receipts stay the same.

## Support

Support and admins open **Manage donations** in the account menu and search a donor by name or email. Only people who donated or have a monthly donation are in the list. They see the donor's details, donations, receipts and events, and can change a monthly donation for them. Every change is saved with who made it and when, under **Change history**. What they may see and change is in [policy.md](policy.md#subscriptionpolicy).

## Tests

`composer test -- --filter=Donation`
