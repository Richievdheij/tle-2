# Policies

Policies decide who may do what. Below is what each policy allows.

Anyone with an account can host an event: that only asks for a login, so there is no policy rule for it.

## EventPolicy

- `view`: everyone sees a published or ended event; the host and support also see it before that. Anyone else gets a 404.
- `join`: anyone, guest or supporter, signs up for a published event that has not started and still has room.
- `update`: a host updates their own event; an admin updates any event. No page uses this rule yet.
- `reviewAny`, `approve`, `reject`: support and admins review events that are in review.
- `wrapUp`: the host wraps up their event once it has started; an admin wraps up any event at any time.

## Cancelling an event (not built yet)

Ending an event already works: the host or an admin wraps it up and publishes the result, which sets it to `ended`. Cancelling is for an event that does not go ahead. This is how it should work:

- **Who**: the host cancels their own event; support and admins cancel any event. Only an admin can also delete it completely.
- **Reason**: always required, whoever cancels.
- **Who still sees it**: only the host, support and admins, marked as cancelled and with the reason. It disappears for everyone else.
- **What participants hear**: the host's own reason when the host cancels, and a standard message that the event has ended when support or an admin does.
- **Where**: a small, unobtrusive option on the dashboard.
