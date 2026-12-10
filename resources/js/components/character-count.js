// Every field with a maxlength: counts while typing, turns red at the limit and is invalid above it.
import { showFieldError } from './field-errors.js'

export function initialiseCharacterCounts() {
  for (const counter of document.querySelectorAll('[data-character-count]')) {
    const field = counter.closest('.field')
    const control = field.querySelector('.field__control')
    const output = counter.querySelector('[data-character-count-output]')

    const update = () => {
      const length = [...control.value].length
      const excess = length - Number(counter.dataset.characterCount)
      const wasTooLong = control.validity.customError
      const message =
        excess > 0
          ? `Too long by ${excess.toLocaleString('en')} character${excess === 1 ? '' : 's'}.`
          : ''

      output.textContent = length.toLocaleString('en')
      field.classList.toggle('field--full', excess >= 0)
      control.setCustomValidity(message)

      if (message !== '' || wasTooLong) {
        showFieldError(control, message)
      }
    }

    control.addEventListener('input', update)
    update()
  }
}
