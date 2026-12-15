// Copies the link in data-copy-link. The button stays hidden without JavaScript.
export function initialiseCopyLinks() {
  for (const button of document.querySelectorAll('[data-copy-link]')) {
    const label = button.querySelector('[data-copy-label]')
    const link = button.dataset.copyLink

    button.hidden = false
    button.addEventListener('click', async () => {
      label.textContent = (await copyText(link)) ? 'Link copied' : `Copy this link: ${link}`
      button.focus()
    })
  }
}

async function copyText(text) {
  try {
    await navigator.clipboard.writeText(text)

    return true
  } catch {
    return copyThroughField(text)
  }
}

// Over http browsers offer no navigator.clipboard, so copy from a selected field instead.
function copyThroughField(text) {
  const field = document.createElement('textarea')

  field.value = text
  field.readOnly = true
  field.style.position = 'fixed'
  field.style.opacity = '0'
  document.body.append(field)
  field.select()

  const isCopied = document.execCommand('copy')

  field.remove()

  return isCopied
}
