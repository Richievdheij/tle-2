// The eye in a password field: shows or hides what was typed.
export function initialisePasswordReveals() {
  for (const reveal of document.querySelectorAll('[data-password-reveal]')) {
    const button = reveal.querySelector('button')
    const control = document.getElementById(button.getAttribute('aria-controls'))

    const show = (shown) => {
      control.type = shown ? 'text' : 'password'
      button.setAttribute('aria-label', shown ? 'Hide password' : 'Show password')
      reveal.querySelector('[data-when="hidden"]').hidden = shown
      reveal.querySelector('[data-when="shown"]').hidden = !shown
    }

    button.addEventListener('click', () => show(control.type === 'password'))

    // Back to dots before sending, so the browser does not remember the password as ordinary text.
    control.form?.addEventListener('submit', () => show(false))

    reveal.hidden = false
  }
}
