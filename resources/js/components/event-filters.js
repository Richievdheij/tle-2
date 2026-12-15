// Search and filter the events without a reload, so you keep your place on the page.
export function initialiseEventFilters() {
  const region = document.querySelector('[data-event-filters]')
  const status = document.querySelector('[data-event-filters-status]')

  if (!region) {
    return
  }

  let request = null

  // Returns whether the new events are in place; a newer request cancels this one.
  const load = async (url) => {
    request?.abort()
    request = new AbortController()

    try {
      const response = await fetch(url, { signal: request.signal })
      const page = new DOMParser().parseFromString(await response.text(), 'text/html')
      const update = page.querySelector('[data-event-filters]')

      if (!response.ok || !update) {
        throw new Error('No events in the response')
      }

      region.replaceChildren(...update.childNodes)
    } catch (error) {
      if (error.name !== 'AbortError') {
        location.assign(url)
      }

      return false
    }

    const count = region.querySelectorAll('[data-event-result]').length

    status.textContent = `${count} ${count === 1 ? 'event' : 'events'} found`

    return true
  }

  // The clicked element is gone after the swap, so the focus moves to its replacement.
  const visit = async (url, focus) => {
    if (await load(url)) {
      history.pushState(null, '', url)
      region.querySelector(focus)?.focus({ preventScroll: true })
    }
  }

  region.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]')
    const opensElsewhere = event.metaKey || event.ctrlKey || event.shiftKey || event.altKey

    if (!link || opensElsewhere || link.pathname !== location.pathname) {
      return
    }

    event.preventDefault()
    visit(link.href, '[aria-current="true"]')
  })

  region.addEventListener('submit', (event) => {
    event.preventDefault()
    visit(
      `${location.pathname}?${new URLSearchParams(new FormData(event.target))}`,
      '#event-search',
    )
  })

  window.addEventListener('popstate', () => load(location.href))
}
