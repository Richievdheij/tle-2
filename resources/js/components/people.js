// Filters a long list of people by name. Without JavaScript the whole list is there to scroll.
export function initialisePeople() {
  for (const dialog of document.querySelectorAll('[data-people]')) {
    const search = dialog.querySelector('[data-people-search]')

    if (!search) {
      continue
    }

    const people = [...dialog.querySelectorAll('[data-person]')]
    const empty = dialog.querySelector('[data-people-empty]')

    const update = () => {
      const term = search.value.trim().toLowerCase()

      for (const person of people) {
        person.hidden = !person.lastElementChild.textContent.toLowerCase().includes(term)
      }

      empty.textContent = people.every((person) => person.hidden) ? 'Nobody with this name.' : ''
    }

    dialog.querySelector('[data-people-tools]').hidden = false
    search.addEventListener('input', update)
    dialog.addEventListener('close', () => {
      search.value = ''
      update()
    })
  }
}
