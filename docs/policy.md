# Policies

Policies decide who may do what. Below is what each policy allows.

## EventPolicy

- `view`: everyone sees a published or ended event; the host and support also see it before that. Anyone else gets a 404.
- `join`: anyone, guest or supporter, signs up for a published event that has not started and still has room.
- `update`: a host updates their own event; an admin updates any event.
- `reviewAny`, `approve`, `reject`: support and admins review events that are in review.
- `wrapUp`: the host wraps up their event once it has started; an admin wraps up any event at any time.
