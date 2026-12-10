// Photo viewer: one photo at a time with previous, next, thumbnails and the arrow keys. Without JavaScript the photos scroll sideways.

export function initialisePhotoViewers() {
  for (const viewer of document.querySelectorAll('[data-photo-viewer]')) {
    const items = [...viewer.querySelector('[data-photo-viewer-list]').children]
    const thumbs = [...viewer.querySelectorAll('[data-photo-viewer-thumb]')]
    const counter = viewer.querySelector('[data-photo-viewer-counter]')
    let current = 0

    const show = (index) => {
      current = (index + items.length) % items.length

      items.forEach((item, position) => item.classList.toggle('is-current', position === current))
      thumbs.forEach((thumb, position) =>
        thumb.setAttribute('aria-current', String(position === current)),
      )
      thumbs[current]?.scrollIntoView({ block: 'nearest', inline: 'nearest' })
      counter.textContent = `${current + 1} of ${items.length}`
    }

    viewer.classList.add('is-enhanced')

    for (const control of viewer.querySelectorAll('[data-photo-viewer-control]')) {
      control.hidden = false
    }

    viewer
      .querySelector('[data-photo-viewer-previous]')
      ?.addEventListener('click', () => show(current - 1))
    viewer
      .querySelector('[data-photo-viewer-next]')
      ?.addEventListener('click', () => show(current + 1))
    thumbs.forEach((thumb, position) => thumb.addEventListener('click', () => show(position)))

    viewer.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') {
        show(current - 1)
      } else if (event.key === 'ArrowRight') {
        show(current + 1)
      }
    })

    // Every photo on the page opens the viewer at itself.
    for (const opener of document.querySelectorAll(
      `[commandfor="${viewer.id}"][data-photo-index]`,
    )) {
      opener.addEventListener('click', () => show(Number(opener.dataset.photoIndex)))
    }

    show(0)
  }
}
