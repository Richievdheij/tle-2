// The host's own results: a filled-in result folds into a row, the next empty one is the "Add a result" form.
import { showFieldError } from './field-errors.js'

// The same notation as ResultType::format() in PHP.
function formatAmount(type, amount) {
  const number = amount.toLocaleString('en', { maximumFractionDigits: 1 })

  switch (type) {
    case 'hours':
      return `${number} ${amount === 1 ? 'hr' : 'hrs'}`
    case 'euro':
      return `€${amount.toLocaleString('en', { minimumFractionDigits: Number.isInteger(amount) ? 0 : 2 })}`
    case 'percent':
      return `${number}%`
    default:
      return number
  }
}

function createResult(element) {
  const part = (name) => element.querySelector(`[data-own-result-${name}]`)
  const name = element.querySelector('[name$="[name]"]')
  const amount = element.querySelector('[name$="[amount]"]')

  const result = {
    element,
    part,
    name,
    amount,
    saved: null,
    isEditing: false,
    get type() {
      return element.querySelector('input[type="radio"]:checked')
    },
    get isFolded() {
      return result.saved !== null && !result.isEditing
    },
    get isEmpty() {
      return name.value === '' && amount.value === ''
    },
    get isComplete() {
      return (
        name.value !== '' && amount.value !== '' && name.validity.valid && amount.validity.valid
      )
    },
  }

  if (result.isComplete && !element.querySelector('.field--invalid')) {
    result.saved = valuesOf(result)
  }

  return result
}

function valuesOf({ name, amount, type }) {
  return {
    name: name.value.trim(),
    amount: amount.value,
    type: type.value,
    label: type.dataset.label,
  }
}

function fill(result, values) {
  result.name.value = values?.name ?? ''
  result.amount.value = values?.amount ?? ''
  result.element.querySelector(`input[value="${values?.type ?? 'number'}"]`).checked = true
  showFieldError(result.name, '')
  showFieldError(result.amount, '')
}

function render(result) {
  const { element, part, name, amount, type, saved, isFolded, isEditing } = result
  const description = name.value.trim()

  element.classList.toggle('is-saved', saved !== null)
  element.classList.toggle('is-folded', isFolded)
  part('row').hidden = saved === null
  part('edit').hidden = isEditing
  part('remove').hidden = isEditing
  part('cancel').hidden = !isEditing

  if (saved) {
    part('value').textContent = formatAmount(saved.type, Number(saved.amount))
    part('name').textContent = saved.name
    part('type').textContent = saved.label
  }

  // Half a result cannot be published; an empty one can.
  name.required = amount.value !== ''
  amount.required = description !== ''
  amount.max = type.dataset.max

  // The fields stay as they are while they slide shut.
  if (isFolded) {
    return
  }

  part('title').textContent = isEditing ? 'Edit result' : 'Add a result'
  part('explanation').textContent = type.dataset.explanation
  // The preview shows what the host typed; a field that is still empty shows the example instead.
  const hasAmount = amount.value !== '' && amount.validity.valid

  part('example-value').textContent = hasAmount
    ? formatAmount(type.value, Number(amount.value))
    : type.dataset.example
  part('example-value').classList.toggle('is-example', !hasAmount)
  part('example-name').textContent = description || type.dataset.name
  part('example-name').classList.toggle('is-example', description === '')
  amount.placeholder = saved?.amount ?? `For example: ${type.dataset.amount}`
  name.placeholder = saved?.name ?? `For example: ${type.dataset.name}`
  part('add').hidden = false
  part('save').querySelector('.button__label').textContent = isEditing
    ? 'Save result'
    : 'Add result'

  if (amount.value !== '' && amount.validity.valid) {
    showFieldError(amount, '')
  }
}

export function initialiseOwnResults() {
  for (const container of document.querySelectorAll('[data-own-results]')) {
    const results = [...container.querySelectorAll('[data-own-result]')].map(createResult)

    const renderAll = () => {
      const open = results.filter((result) => !result.isFolded)
      const active = open.find((result) => result.isEditing) ?? open[0]

      for (const result of results) {
        render(result)
        result.element.hidden = !result.isFolded && result !== active && result.isEmpty
      }

      container.querySelector('[data-own-results-count]').textContent = results.filter(
        ({ saved }) => saved,
      ).length
    }

    // The character counter listens to input too, so it follows values that were set here.
    const refresh = (result) => {
      result.name.dispatchEvent(new Event('input', { bubbles: true }))
      renderAll()
    }

    const fold = (result) => {
      result.saved = valuesOf(result)
      result.isEditing = false
    }

    // Keeps what is filled in correctly, and puts back the last saved result otherwise.
    const close = (result) => {
      if (!result.isComplete) {
        fill(result, result.saved)
      }

      result.isEditing = false

      if (!result.isEmpty) {
        fold(result)
      }

      refresh(result)
    }

    const save = (result) => {
      const controls = [result.name, result.amount]

      result.name.value = result.name.value.trim()
      controls.forEach((control) => (control.required = true))

      // checkValidity() shows the error of a field, so every field is checked.
      const isValid = controls.filter((control) => !control.checkValidity()).length === 0

      if (isValid) {
        fold(result)
      }

      renderAll()

      if (isValid) {
        result.part('edit').focus()
      }
    }

    const edit = (result) => {
      results.filter((other) => other !== result && !other.isFolded).forEach(close)
      result.isEditing = true
      renderAll()
      result.name.focus({ preventScroll: true })
    }

    const cancel = (result) => {
      fill(result, result.saved)
      result.isEditing = false
      refresh(result)
      result.part('edit').focus()
    }

    const remove = (result) => {
      fill(result, null)
      result.saved = null
      result.isEditing = false
      refresh(result)
      results.find((other) => !other.element.hidden && !other.isFolded).name.focus()
    }

    for (const result of results) {
      result.element.addEventListener('input', renderAll)
      result.part('save').addEventListener('click', () => save(result))
      result.part('edit').addEventListener('click', () => edit(result))
      result.part('cancel').addEventListener('click', () => cancel(result))
      result.part('remove').addEventListener('click', () => remove(result))
      result.part('panel').addEventListener('transitionend', ({ target, currentTarget }) => {
        if (target === currentTarget && result.isEditing) {
          result.element.scrollIntoView({ block: 'nearest', behavior: 'smooth' })
        }
      })
      result.element.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && event.target.matches('input')) {
          event.preventDefault()
          save(result)
        }
      })
    }

    renderAll()

    // Measuring applies the folded state first, so nothing slides while the page loads.
    container.getBoundingClientRect()
    container.classList.add('is-ready')
  }
}
