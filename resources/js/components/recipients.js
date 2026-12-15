// Who gets the thank-you: pick a group, search, filter. Save keeps the choice right away, closing puts the old one back.
import { sendForm } from './send-form.js'

export function initialiseRecipients() {
  for (const dialog of document.querySelectorAll('[data-recipients]')) {
    const people = [...dialog.querySelectorAll('[data-recipient]')].map((element) => ({
      element,
      checkbox: element.querySelector('input'),
      status: element.dataset.status,
      name: element.dataset.name.toLowerCase(),
    }))
    const search = dialog.querySelector('[data-recipients-search]')
    const filters = [...dialog.querySelectorAll('[data-recipients-filter]')]
    const groups = [...dialog.querySelectorAll('[name="recipient-group"]')]
    const clear = dialog.querySelector('[data-recipients-clear]')
    const empty = dialog.querySelector('[data-recipients-empty]')
    const opener = document.querySelector('[data-recipients-open]')
    const save = dialog.querySelector('[data-recipients-save]')
    const error = dialog.querySelector('[data-recipients-error]')
    const total = document.querySelector('[data-recipients-total]')

    if (!opener) {
      continue
    }

    let saved = []
    let filter = ''
    let isSaving = false

    for (const element of dialog.querySelectorAll('[data-recipients-script]')) {
      element.hidden = false
    }

    const selection = () => people.map(({ checkbox }) => checkbox.checked)
    const selected = () => selection().filter(Boolean).length

    const isInGroup = ({ status }, group) => group.value.split(' ').includes(status)

    // The group that matches the ticks exactly, otherwise none: nobody is chosen until the host picks.
    const updateGroup = () => {
      const matches = (group) =>
        people.some((person) => person.checkbox.checked) &&
        people.every((person) => person.checkbox.checked === isInGroup(person, group))
      const match = groups.find(matches)

      for (const group of groups) {
        group.checked = group === match
      }
    }

    const updateSelected = () => {
      dialog.querySelector('[data-recipients-selected]').textContent = selected()
    }

    const updateList = () => {
      const term = search.value.trim().toLowerCase()

      for (const person of people) {
        person.element.hidden =
          !person.name.includes(term) ||
          (filter !== '' && !filter.split(' ').includes(person.status))
      }

      for (const chip of filters) {
        const isActive = chip.dataset.recipientsFilter === filter

        chip.classList.toggle('is-active', isActive)
        chip.setAttribute('aria-pressed', String(isActive))
      }

      clear.hidden = filter === '' && term === ''
      empty.hidden = people.some(({ element }) => !element.hidden)
      empty.textContent = term === '' ? 'Nobody in this group.' : 'Nobody with this name.'
    }

    const clearFilters = () => {
      search.value = ''
      filter = ''
      updateList()
    }

    const updatePage = () => {
      const count = selected() + Number(total.dataset.others)

      total.textContent = `${count} ${count === 1 ? 'person' : 'people'}`
      document.querySelector('[data-recipients-chosen]').textContent = selected()
      document.querySelector('[data-recipients-card]').classList.add('is-chosen')
    }

    const restore = () => {
      for (const [index, { checkbox }] of people.entries()) {
        checkbox.checked = saved[index]
      }
    }

    opener.addEventListener('click', () => {
      saved = selection()
      updateGroup()
      updateSelected()
    })

    dialog.addEventListener('change', updateSelected)

    // A click, not a change: picking the active group again ticks everyone in it again.
    for (const group of groups) {
      group.addEventListener('click', () => {
        for (const person of people) {
          person.checkbox.checked = isInGroup(person, group)
        }

        updateSelected()
      })
    }

    search.addEventListener('input', updateList)
    search.form.addEventListener('submit', (event) => event.preventDefault())

    for (const chip of filters) {
      chip.addEventListener('click', () => {
        filter = chip.dataset.recipientsFilter
        updateList()
      })
    }

    clear.addEventListener('click', () => {
      clearFilters()
      search.focus()
    })

    save.addEventListener('click', async (event) => {
      event.preventDefault()

      if (isSaving) {
        return
      }

      const label = save.querySelector('.button__label')
      const choice = selection()
      const ids = people.filter(({ checkbox }) => checkbox.checked).map((p) => p.checkbox.value)

      isSaving = true
      label.textContent = 'Saving…'
      error.textContent = ''

      try {
        await sendForm(
          search.form,
          ids.map((id) => ['recipients[]', id]),
        )
        saved = choice
        dialog.close()
        restore()
        updatePage()
      } catch ({ message }) {
        error.textContent = `Not saved. ${message}`
      }

      isSaving = false
      label.textContent = 'Save'
    })

    dialog.addEventListener('close', () => {
      restore()
      clearFilters()
      error.textContent = ''
    })
  }
}
