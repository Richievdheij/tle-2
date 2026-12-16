export function initialiseDonation() {
  const form = document.querySelector('[data-donation]')
  if (!form) return

  const amount = form.elements.namedItem('amount')
  const choices = form.querySelectorAll('[data-amount]')
  function sync() {
    const value = Number(amount.value.replace(',', '.'))
    for (const choice of choices) {
      choice.setAttribute('aria-pressed', String(Number(choice.dataset.amount) === value))
    }
  }

  for (const choice of choices) {
    choice.addEventListener('click', () => {
      amount.value = choice.dataset.amount
      sync()
    })
  }
  amount.addEventListener('input', sync)
  sync()
  form.querySelector('[data-presets]').hidden = false
}
