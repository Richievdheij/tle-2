// Publishing asks for confirmation first; without JavaScript it publishes right away.
export function initialiseWrapUp() {
  const form = document.querySelector('[data-wrap-up]')
  const dialog = document.getElementById('confirm-publish')

  if (!form || !dialog) {
    return
  }

  form.addEventListener('submit', (event) => {
    if (event.submitter?.value === 'publish' && !dialog.contains(event.submitter)) {
      event.preventDefault()
      dialog.showModal()
    }
  })
}
