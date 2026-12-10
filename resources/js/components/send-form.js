// Sends a form in the background: its hidden inputs (token and method) plus the given entries.
export async function sendForm(form, entries = [], url = form.action) {
  const body = new FormData()

  for (const input of form.querySelectorAll('input[type="hidden"]')) {
    body.append(input.name, input.value)
  }

  for (const entry of entries) {
    body.append(...entry)
  }

  const response = await fetch(url, {
    method: 'POST',
    headers: { Accept: 'application/json' },
    body,
  }).catch(() => null)
  const data = await response?.json().catch(() => null)

  if (!response?.ok) {
    throw new Error(Object.values(data?.errors ?? {})[0]?.[0] ?? 'Something went wrong. Try again.')
  }

  return data
}
