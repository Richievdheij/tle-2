# Donations

This branch covers signed-in, one-time demo donations and personal statements for issues #21 and #22. It uses the existing donations table, account navigation, session alerts and local assets. No payment credentials or external services are required.

1. Sign in, open **Donate**, and choose a preset or enter an amount in euros. Decimal commas and points are supported.
2. Select **Simulate donation**. The success notice confirms the amount and the new entry appears under **My donations**. The form never requests card details. A reused submission ID is rejected for 24 hours while the configured cache retains it.
3. Choose a year and select **Show year**. Download a PDF for the entire year or use the PDF link for one record. Only account-linked, dated paid and simulated entries appear. The year follows the application calendar in Europe/Amsterdam using the creation date. Pending and cancelled records are excluded.
4. An event with published results and an open donation link can also start the flow. Closing the link prevents further event donations, including from a form that was already open.

Simulated gifts are never marked paid. They do not contribute to public funds raised or donor thank-you emails. Demo records are removed when the account is deleted. Statements show separate totals and are personal records, not tax certificates. The fixed-layout PDF uses standard fonts and falls back to ASCII transliteration for names outside Windows-1252. Guest payments, recurring billing and company invoices are outside this flow.

Run the feature tests with `composer test -- --filter=DonationTest` and compile assets with `composer build`.
