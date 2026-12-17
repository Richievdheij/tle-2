// Photos: cropped in the browser and saved one by one, so many large photos never hit the upload limit.
import { cropPhotos, editPhoto } from './photo-crop.js'
import { sendForm } from './send-form.js'

const MAX_BYTES = 10 * 1024 * 1024

function problemWith(file) {
  if (!['image/jpeg', 'image/png'].includes(file.type)) {
    return `${file.name} is not a JPG or PNG photo.`
  }

  return file.size > MAX_BYTES ? `${file.name} is larger than 10 MB.` : null
}

export function initialisePhotoPickers() {
  for (const picker of document.querySelectorAll('[data-photo-picker]')) {
    const find = (name) => picker.querySelector(`[data-photo-${name}]`)
    const list = find('list')
    const input = find('input')
    const drop = find('drop')
    const status = find('status')
    const cropDialog = document.getElementById('photo-crop')
    const removeAllDialog = document.getElementById('remove-photos')
    const removeAllForm = document.getElementById('photo-remove-all')
    const updateForm = document.getElementById('photo-update')
    const max = Number(picker.dataset.max)
    let isBusy = false

    const update = () => {
      const count = list.children.length

      find('count').textContent = count
      input.disabled = count >= max

      if (count > 0 && !list.querySelector(':checked')) {
        list.querySelector('input').checked = true
      }
    }

    const add = async (files) => {
      if (isBusy || input.disabled || files.length === 0) {
        return
      }

      const room = max - list.children.length
      const problems = files.map(problemWith).filter(Boolean)
      const usable = files.filter((file) => !problemWith(file))

      if (usable.length > room) {
        problems.push(`You can add up to ${max} photos, so ${usable.length - room} were left out.`)
      }

      isBusy = true
      status.textContent = ''

      const { photos, unreadable } = await cropPhotos(cropDialog, usable.slice(0, room), () => {
        status.textContent = 'Preparing your photos…'
      })

      problems.push(...unreadable.map((name) => `${name} could not be read.`))

      for (const [index, photo] of photos.entries()) {
        status.textContent = `Adding photo ${index + 1} of ${photos.length}…`

        try {
          const { html } = await sendForm(input.form, [
            ['photos[]', photo.file, photo.name],
            ...Object.entries(photo.crop).map(([key, value]) => [`crops[0][${key}]`, value]),
          ])

          list.insertAdjacentHTML('beforeend', html)
          enhance(list.lastElementChild)
          update()
        } catch (error) {
          problems.push(`${photo.name}: ${error.message}`)
        }
      }

      isBusy = false
      status.textContent = problems.join(' ')
    }

    const remove = async (button) => {
      const photo = button.closest('[data-photo]')
      const neighbour = photo.nextElementSibling ?? photo.previousElementSibling

      button.disabled = true

      try {
        await sendForm(button.form, [], button.formAction)
        photo.remove()
        update()
        status.textContent = 'Photo removed.'

        const nextFocus = neighbour?.querySelector('[data-photo-remove]') ?? input

        nextFocus.focus({ preventScroll: true })
      } catch (error) {
        button.disabled = false
        status.textContent = error.message
      }
    }

    // Opens a photo again to choose another part, make it the cover or remove it.
    const edit = async (photo) => {
      const radio = photo.querySelector('input[name="cover"]')

      if (isBusy) {
        status.textContent = 'Your photos are still being added. Try again in a moment.'

        return
      }

      isBusy = true
      status.textContent = ''

      try {
        const answer = await editPhoto(cropDialog, {
          url: photo.dataset.original,
          crop: JSON.parse(photo.dataset.crop || 'null'),
          isCover: radio.checked,
        })

        if (answer.choice === 'remove') {
          isBusy = false
          await remove(photo.querySelector('[data-photo-remove]'))

          return
        }

        if (answer.choice === 'done') {
          status.textContent = 'Saving your photo…'

          const isCover = radio.checked || answer.isCover
          const { html } = await sendForm(
            updateForm,
            [
              ...Object.entries(answer.crop).map(([key, value]) => [`crop[${key}]`, value]),
              ['cover', answer.isCover ? '1' : '0'],
            ],
            photo.dataset.update,
          )

          photo.insertAdjacentHTML('afterend', html)

          const saved = enhance(photo.nextElementSibling)

          photo.remove()
          photo = saved
          photo.querySelector('input[name="cover"]').checked = isCover
          status.textContent = 'Photo saved.'
        }

        photo.querySelector('[data-photo-edit]').focus({ preventScroll: true })
      } catch (error) {
        status.textContent = error.message
      }

      isBusy = false
    }

    const removeAll = async () => {
      try {
        await sendForm(removeAllForm)
        list.replaceChildren()
        update()
        status.textContent = 'All photos removed.'
      } catch (error) {
        status.textContent = error.message
      }

      removeAllDialog.close()
      input.focus({ preventScroll: true })
    }

    // With script, a click on a photo opens it; the cover is chosen in that window.
    const enhance = (photo) => {
      photo.querySelector('[data-photo-edit]').hidden = false
      photo.querySelector('input[name="cover"]').tabIndex = -1

      return photo
    }

    list.querySelectorAll('[data-photo]').forEach(enhance)
    find('fallback').hidden = true

    input.addEventListener('change', () => {
      const files = [...input.files]

      input.value = ''
      add(files)
    })

    drop.addEventListener('dragover', (event) => {
      drop.classList.toggle(
        'is-dragging',
        !input.disabled && event.dataTransfer.types.includes('Files'),
      )
    })

    drop.addEventListener('dragleave', (event) => {
      if (!drop.contains(event.relatedTarget)) {
        drop.classList.remove('is-dragging')
      }
    })

    drop.addEventListener('drop', (event) => {
      drop.classList.remove('is-dragging')
      add([...event.dataTransfer.files])
    })

    // A photo dropped just beside the zone would open in the browser and replace the page.
    for (const type of ['dragover', 'drop']) {
      document.addEventListener(type, (event) => {
        if (event.dataTransfer.types.includes('Files')) {
          event.preventDefault()
        }
      })
    }

    list.addEventListener('click', (event) => {
      const button = event.target.closest('[data-photo-remove]')
      const editButton = event.target.closest('[data-photo-edit]')

      if (button) {
        event.preventDefault()
        remove(button)
      } else if (editButton) {
        edit(editButton.closest('[data-photo]'))
      }
    })

    removeAllForm.addEventListener('submit', (event) => {
      event.preventDefault()
      removeAll()
    })

    // A click beside the crop window would throw away every photo that was just chosen.
    cropDialog.addEventListener(
      'click',
      (event) => event.target === cropDialog && event.stopImmediatePropagation(),
      true,
    )

    picker.closest('form').addEventListener('submit', (event) => {
      if (isBusy) {
        event.preventDefault()
        event.stopImmediatePropagation()
        status.textContent = 'Your photos are still being added. Try again in a moment.'
        status.scrollIntoView({ block: 'center' })
      }
    })
  }
}
