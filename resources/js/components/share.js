import { copyText } from './copy-link.js'

export function initialiseShare() {
  for (const link of document.querySelectorAll('[data-copy-text]')) {
    link.addEventListener('click', () => copyText(link.dataset.copyText, link))
  }

  // The share menu of the phone or computer itself. Browsers have none over http.
  if (!navigator.share) {
    return
  }

  for (const item of document.querySelectorAll('[data-share-more]')) {
    const button = item.querySelector('button')
    const { shareTitle: title, shareText: text } = button.dataset

    item.hidden = false
    button.addEventListener('click', async () => {
      try {
        await navigator.share({ title, text })
      } catch {
        // Closing the share menu without choosing an app also ends up here.
      }
    })
  }
}
