# Donations

This branch covers signed-in one-time and monthly demo donations, personal statements and donor support for issues #21, #22, #23 and #25. It uses the existing donations table, account navigation, session alerts and local assets. No payment credentials or external services are required.

1. Sign in, open **Donate**, and choose a preset or enter an amount in euros. Decimal commas and points are supported.
2. Select **Simulate donation**. The success notice confirms the amount and the new entry appears under **My donations**. The form never requests card details. A reused submission ID is rejected for 24 hours while the configured cache retains it.
3. Choose a year and select **Show year**. Download a PDF for the entire year or use the PDF link for one record. Only account-linked, dated paid and simulated entries appear. The year follows the application calendar in Europe/Amsterdam using the creation date. Pending and cancelled records are excluded.
4. An event with published results and an open donation link can also start the flow. Closing the link prevents further event donations, including from a form that was already open.

Simulated gifts are never marked paid. They do not contribute to public funds raised or donor thank-you emails. Demo records are removed when the account is deleted. Statements show separate totals and are personal records, not tax certificates. The PDF looks like the impact report: both use `<x-layouts.report>` and `App\Support\PdfDocument`. A name in a script that our font does not have, such as Greek, is written in Latin letters. Guest payments, recurring billing and company invoices are outside this flow.

## Monthly demo donations

Run `php artisan migrate` before using the branch. Sign in, select **Donate → Monthly** and submit an amount. The first demo entry and the monthly plan are created together. Event donations remain one-time gifts.

The Laravel scheduler runs `php artisan donations:simulate` daily at 08:00 Amsterdam time. Run `php artisan schedule:work` locally for automatic processing. Only active monthly plans with a due simulation date generate a new demo entry. A row lock prevents duplicate runs. The next date is one calendar month after processing, capped at the end of the month. Missed months are never backfilled. Existing plans without a simulation date are excluded. This app never contacts a payment provider.

## Access and changes

- **My donations** lets account holders update their own monthly amount, pause, resume or confirm cancellation. Resuming a demo schedules the next entry one month ahead. Cancellation is final. Previous gifts and receipts stay unchanged.
- **Manage donations** in the account menu is restricted to support and admin. Search by name or email to see donor contact details, account-linked event participation, recorded donations and individual receipts. Staff can manage monthly plans on behalf of the donor. They cannot change individual payments or download someone else's annual statement.
- The subscription policy enforces both roles and ownership. Each successful change records the acting account, name at the time, date, old and new amounts and statuses in the same transaction. Staff can inspect this under **Change history**. Removing a demo account deletes its demo plans and their change history.

Run the feature tests with `composer test -- --filter=Donation` and compile assets with `composer build`.
