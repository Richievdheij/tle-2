// Copies the link in data-copy-link. The button stays hidden without JavaScript.
export function initialiseCopyLinks() {
  for (const button of document.querySelectorAll('[data-copy-link]')) {
    const label = button.querySelector('[data-copy-label]')
    const {
      copyLink: link,
      copiedLabel = 'Link copied',
      failedLabel = `Copy this link: ${link}`,
    } = button.dataset

    button.hidden = false
    button.addEventListener('click', async () => {
      label.textContent = (await copyText(link, button)) ? copiedLabel : failedLabel
      button.focus()
    })
  }
}

export async function copyText(text, button) {
  try {
    await navigator.clipboard.writeText(text)

    return true
  } catch {
    return copyThroughField(text, button)
  }
}

// Over http browsers offer no navigator.clipboard, so copy from a selected field instead.
// The field goes inside an open dialog, because nothing outside it can be selected.
function copyThroughField(text, button) {
  const field = document.createElement('textarea')

  field.value = text
  field.readOnly = true
  field.style.position = 'fixed'
  field.style.opacity = '0'
  const parent = button.closest('dialog') ?? document.body
  parent.append(field)
  field.select()

  const isCopied = document.execCommand('copy')

  field.remove()

  return isCopied
}
