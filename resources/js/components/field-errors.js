// Validation errors in our own style: a red border with the message below the field, instead of the browser's pop-up.
export function showFieldError(control, message) {
  const field = control.closest('.field')
  const hint = field.querySelector(':scope > .field__hint')
  let error = field.querySelector('.field__error')

  if (!error && message === '') {
    return
  }

  if (!error) {
    error = document.createElement('p')
    error.className = 'field__error'
    error.id = `${control.id}-error`
    field.append(error)
    control.setAttribute(
      'aria-describedby',
      [error.id, control.getAttribute('aria-describedby')].filter(Boolean).join(' '),
    )
  }

  error.textContent = message
  control.setAttribute('aria-invalid', String(message !== ''))
  error.hidden = message === ''
  field.classList.toggle('field--invalid', message !== '')

  // The error takes the place of the hint, so the fields below stay where they are.
  if (hint) {
    hint.hidden = message !== ''
  }
}

function messageFor(control) {
  const { validity } = control

  if (validity.customError) {
    return control.validationMessage
  }

  if (validity.badInput) {
    return 'Fill in a number.'
  }

  if (validity.valueMissing) {
    return control.dataset.required ?? 'Fill in this field.'
  }

  if (validity.tooShort) {
    return `Use at least ${control.minLength} characters.`
  }

  if (validity.rangeUnderflow) {
    return 'Fill in a number above 0.'
  }

  if (validity.rangeOverflow) {
    return `Fill in ${Number(control.max).toLocaleString('en')} at most.`
  }

  return validity.stepMismatch ? 'Use at most one decimal.' : control.validationMessage
}

export function initialiseFieldErrors() {
  for (const form of document.querySelectorAll('[data-field-errors]')) {
    let first = null

    form.addEventListener(
      'invalid',
      (event) => {
        if (!event.target.closest('.field')) {
          return
        }

        event.preventDefault()
        showFieldError(event.target, messageFor(event.target))

        if (first === null) {
          first = event.target

          setTimeout(() => {
            first.scrollIntoView({ block: 'center' })
            first.focus({ preventScroll: true })
            first = null
          })
        }
      },
      true,
    )

    form.addEventListener('input', ({ target }) => {
      if (target.closest('.field--invalid') && target.validity.valid) {
        showFieldError(target, '')
      }
    })
  }
}
