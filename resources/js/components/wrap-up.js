// Publishing asks for confirmation first; without JavaScript the server asks after saving the draft.
export function initialiseWrapUp() {
  const form = document.querySelector('[data-wrap-up]')
  const dialog = document.getElementById('confirm-publish')

  if (!form || !dialog) {
    return
  }

  form.addEventListener('submit', (event) => {
    if (event.submitter?.value === 'publish') {
      event.preventDefault()
      dialog.showModal()
    }
  })
}
