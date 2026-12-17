// Shows the chosen image: <input type="file" data-image-preview="preview-id"> fills <img id="preview-id" hidden>.
// The form sends a smaller copy, because the live server refuses requests over 1 MB.
import { showFieldError } from './field-errors.js'
import { shrinkPhoto } from './shrink-photo.js'

async function toSmallFile(file) {
  const bitmap = await createImageBitmap(file)

  try {
    const name = `${file.name.replace(/\.[^.]+$/, '')}.jpg`

    return new File([await shrinkPhoto(bitmap)], name, { type: 'image/jpeg' })
  } finally {
    bitmap.close()
  }
}

export function initialiseImagePreviews() {
  for (const input of document.querySelectorAll('[data-image-preview]')) {
    const preview = document.getElementById(input.dataset.imagePreview)

    if (!(preview instanceof HTMLImageElement)) {
      continue
    }

    const label = input.parentElement.querySelector('[data-image-label]')
    const labelText = label.textContent
    let busyWith = null
    let isSubmitWaiting = false

    input.addEventListener('change', async () => {
      const [file = null] = input.files

      busyWith = file
      isSubmitWaiting = false
      preview.hidden = true
      URL.revokeObjectURL(preview.src)
      showFieldError(input, '')
      label.textContent = file ? 'Preparing your image…' : labelText

      if (!file) {
        return
      }

      const photo = await toSmallFile(file).catch(() => null)

      // Another image was chosen in the meantime.
      if (busyWith !== file) {
        return
      }

      busyWith = null
      label.textContent = labelText

      if (!photo) {
        input.value = ''
        showFieldError(input, 'This image could not be read. Choose a JPG or PNG image.')

        return
      }

      const transfer = new DataTransfer()

      transfer.items.add(photo)
      input.files = transfer.files
      preview.src = URL.createObjectURL(photo)
      preview.hidden = false

      if (isSubmitWaiting) {
        isSubmitWaiting = false
        input.form.requestSubmit()
      }
    })

    // Sent before the smaller copy is ready: wait for it, then send.
    input.form.addEventListener('submit', (event) => {
      if (busyWith) {
        event.preventDefault()
        isSubmitWaiting = true
      }
    })
  }
}
