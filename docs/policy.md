# Policies

Policies decide who may do what. Below is what each policy allows.

Anyone with an account can host an event: that only asks for a login, so there is no policy rule for it.

## EventPolicy

- `view`: everyone sees a published or ended event; the host and support also see it before that. Anyone else gets a 404.
- `join`: anyone, guest or supporter, signs up for a published event that has not started and still has room.
- `update`: a host updates their own event; an admin updates any event. No page uses this rule yet.
- `reviewAny`, `approve`, `reject`: support and admins review events that are in review.
- `wrapUp`: the host wraps up their event once it has started; an admin wraps up any event at any time.

## SubscriptionPolicy

A subscription is a monthly donation. Support and admins have the same rights here.

- `manageAny`: support and admins open **Manage donations** and the page of each donor. Guests, supporters and hosts cannot.
- `update`: a supporter changes their own monthly donation; support and admins change anyone's.

What support can see and change for a donor:

| Part              | Can see                                                     | Can change                                                            |
| ----------------- | ----------------------------------------------------------- | --------------------------------------------------------------------- |
| Details           | Name and email                                              | Nothing                                                               |
| Donations         | All paid and simulated donations, with a receipt for each   | Nothing                                                               |
| Annual overview   | Nothing, only the donor can download it                     | Nothing                                                               |
| Monthly donations | Amount, status, next date and who changed what              | The amount, and pause, resume or cancel it while it has not ended yet |
| Events            | The events the donor signed up for, with the sign-up status | Nothing                                                               |

Every change is saved with the name of who made it and the date. Support and admins see that history, the donor does not.

## Cancelling an event (not built yet)

Ending an event already works: the host or an admin wraps it up and publishes the result, which sets it to `ended`. Cancelling is for an event that does not go ahead. This is how it should work:

- **Who**: the host cancels their own event; support and admins cancel any event. Only an admin can also delete it completely.
- **Reason**: always required, whoever cancels.
- **Who still sees it**: only the host, support and admins, marked as cancelled and with the reason. It disappears for everyone else.
- **What participants hear**: the host's own reason when the host cancels, and a standard message that the event has ended when support or an admin does.
- **Where**: a small, unobtrusive option on the dashboard.
