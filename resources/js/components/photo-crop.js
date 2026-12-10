// Lets the host choose which part of a photo to show: a box at the standard size, darker around it.
const RATIO = 3 / 2
const MAX_ZOOM = 3
const ORIGINAL_EDGE = 2400
const SHARP_WIDTH = 900
const THUMB_WIDTH = 240
const CANVAS_WIDTH = 1500
const MIN_VIEW = 1
const RING = 3
const MAX_VIEW = 2

const clamp = (value, min, max) => Math.min(Math.max(value, min), max)

function largestWidth({ width, height }) {
  return Math.min(width, height * RATIO)
}

// The standard: the middle, as large as it fits. Crops are fractions of the photo.
function standardCrop(bitmap) {
  const width = largestWidth(bitmap)

  return {
    x: (1 - width / bitmap.width) / 2,
    y: (1 - width / RATIO / bitmap.height) / 2,
    width: width / bitmap.width,
  }
}

function toBox(bitmap, crop) {
  const box = {
    width: crop.width * bitmap.width,
    left: crop.x * bitmap.width,
    top: crop.y * bitmap.height,
  }

  return fit(bitmap, box)
}

function toCrop(bitmap, box) {
  return { x: box.left / bitmap.width, y: box.top / bitmap.height, width: box.width / bitmap.width }
}

function fit(bitmap, box) {
  const largest = largestWidth(bitmap)

  box.width = clamp(box.width, largest / MAX_ZOOM, largest)
  box.height = box.width / RATIO
  box.left = clamp(box.left, 0, bitmap.width - box.width)
  box.top = clamp(box.top, 0, bitmap.height - box.height)

  return box
}

// A smaller JPG of the whole photo, turned upright. The server cuts the chosen part out of it.
async function shrink(bitmap) {
  const scale = Math.min(1, ORIGINAL_EDGE / Math.max(bitmap.width, bitmap.height))
  const canvas = document.createElement('canvas')

  canvas.width = Math.max(1, Math.round(bitmap.width * scale))
  canvas.height = Math.max(1, Math.round(bitmap.height * scale))

  const context = canvas.getContext('2d')

  context.fillStyle = 'white'
  context.fillRect(0, 0, canvas.width, canvas.height)
  context.drawImage(bitmap, 0, 0, canvas.width, canvas.height)

  return new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.9))
}

// The box stays in place; the host drags the photo underneath it.
function createCropper(dialog) {
  const canvas = dialog.querySelector('[data-crop-canvas]')
  const zoom = dialog.querySelector('[data-crop-zoom]')
  const small = dialog.querySelector('[data-crop-small]')
  let frame = null
  let bitmap = null
  let box = null
  let drag = null

  // Canvas pixels per pixel of the photo.
  const scale = () => frame.width / box.width

  // The photo sits inside a narrow band, so the line around the box always has room outside it.
  const layout = () => {
    const band = RING * (canvas.width / (canvas.getBoundingClientRect().width || canvas.width))
    const inner = { width: canvas.width - 2 * band, height: canvas.height - 2 * band }
    const width = Math.min(inner.width, inner.height * RATIO)

    frame = { width, height: width / RATIO }
    frame.left = (canvas.width - frame.width) / 2
    frame.top = (canvas.height - frame.height) / 2

    return { band, line: band / RING }
  }

  const draw = () => {
    const context = canvas.getContext('2d')
    const style = getComputedStyle(canvas)
    const { band, line } = layout()
    const ratio = scale()

    context.clearRect(0, 0, canvas.width, canvas.height)
    context.save()
    context.beginPath()
    context.rect(band, band, canvas.width - 2 * band, canvas.height - 2 * band)
    context.clip()
    context.fillStyle = style.getPropertyValue('--photo-crop-empty')
    context.fill()
    context.drawImage(
      bitmap,
      frame.left - box.left * ratio,
      frame.top - box.top * ratio,
      bitmap.width * ratio,
      bitmap.height * ratio,
    )

    context.fillStyle = style.getPropertyValue('--photo-crop-shade')
    context.beginPath()
    context.rect(0, 0, canvas.width, canvas.height)
    context.rect(frame.left, frame.top, frame.width, frame.height)
    context.fill('evenodd')
    context.restore()

    // A light and a dark line just outside the box: one of the two always stands out from the photo.
    for (const [offset, width, colour] of [
      [0, 1, '--photo-crop-line'],
      [1, RING - 1, '--photo-crop-edge'],
    ]) {
      const middle = (offset + width / 2) * line

      context.strokeStyle = style.getPropertyValue(colour)
      context.lineWidth = width * line
      context.strokeRect(
        frame.left - middle,
        frame.top - middle,
        frame.width + 2 * middle,
        frame.height + 2 * middle,
      )
    }

    small.classList.toggle(
      'is-shown',
      box.width * Math.min(1, ORIGINAL_EDGE / Math.max(bitmap.width, bitmap.height)) < SHARP_WIDTH,
    )
    zoom.value = largestWidth(bitmap) / box.width
    zoom.setAttribute('aria-valuetext', `${Number(zoom.value).toFixed(1)} times`)
  }

  const setSize = (width) => {
    const centre = { x: box.left + box.width / 2, y: box.top + box.height / 2 }

    box.width = width
    box.left = centre.x - width / 2
    box.top = centre.y - width / RATIO / 2
    fit(bitmap, box)
    draw()
  }

  canvas.addEventListener('pointerdown', (event) => {
    if (bitmap) {
      drag = { x: event.clientX, y: event.clientY, left: box.left, top: box.top }
      canvas.setPointerCapture(event.pointerId)
      canvas.classList.add('is-dragging')
    }
  })

  canvas.addEventListener('pointermove', (event) => {
    if (!bitmap || !drag) {
      return
    }

    const pixels = canvas.width / canvas.getBoundingClientRect().width / scale()

    box.left = drag.left - (event.clientX - drag.x) * pixels
    box.top = drag.top - (event.clientY - drag.y) * pixels
    fit(bitmap, box)
    draw()
  })

  const stop = () => {
    drag = null
    canvas.classList.remove('is-dragging')
  }

  canvas.addEventListener('pointerup', stop)
  canvas.addEventListener('pointercancel', stop)

  canvas.addEventListener('keydown', (event) => {
    if (!bitmap) {
      return
    }

    const step = box.width / 20
    const move = {
      ArrowLeft: [-step, 0],
      ArrowRight: [step, 0],
      ArrowUp: [0, -step],
      ArrowDown: [0, step],
    }[event.key]
    const grow = { '+': 1 / 1.08, '=': 1 / 1.08, '-': 1.08 }[event.key]

    if (move) {
      event.preventDefault()
      box.left += move[0]
      box.top += move[1]
      fit(bitmap, box)
      draw()
    } else if (grow) {
      event.preventDefault()
      setSize(box.width * grow)
    }
  })

  zoom.addEventListener('input', () => setSize(largestWidth(bitmap) / Number(zoom.value)))

  new ResizeObserver(() => bitmap && draw()).observe(canvas)

  return {
    // The view follows the shape of the photo, so there is only room around the box where the photo goes on.
    show(source, crop) {
      const view = clamp(source.width / source.height, MIN_VIEW, MAX_VIEW)

      canvas.width = CANVAS_WIDTH
      canvas.height = Math.round(CANVAS_WIDTH / view)
      layout()
      bitmap = source
      box = toBox(bitmap, crop ?? standardCrop(bitmap))
      draw()
    },
    get crop() {
      return toCrop(bitmap, box)
    },
    // Called before a photo is closed, so a late redraw does not reach it.
    clear() {
      bitmap = null
      drag = null
    },
  }
}

let cropper = null

function setUp(dialog, { title, text, done, all = null, isEditing = false }) {
  cropper ??= createCropper(dialog)
  dialog.querySelector('.modal__title').textContent = title
  dialog.querySelector('[data-crop-text]').textContent = text
  dialog.querySelector('[data-crop-done] .button__label').textContent = done
  dialog.querySelector('[data-crop-all]').hidden = all === null
  dialog.querySelector('[data-crop-all] .button__label').textContent = all ?? ''
  dialog.querySelector('[data-crop-remove]').hidden = !isEditing
  dialog.querySelector('[data-crop-cover]').hidden = !isEditing
  dialog.querySelector('[data-crop-photos]').hidden = true

  // The photo gets focus for the arrow keys, without a focus ring around it after a click.
  if (!dialog.open) {
    dialog.showModal()
    dialog.querySelector('[data-crop-canvas]').focus({ focusVisible: false })
  }
}

// Resolves with the button the host pressed: 'done', 'all', 'remove' or 'cancel'.
function waitForChoice(dialog, onPhoto = null) {
  const listeners = new AbortController()
  const listen = (selector, type, listener) =>
    dialog.querySelector(selector).addEventListener(type, listener, { signal: listeners.signal })

  return new Promise((resolve) => {
    const finish = (choice) => {
      listeners.abort()
      resolve(choice)
    }

    listen('[data-crop-done]', 'click', () => finish('done'))
    listen('[data-crop-all]', 'click', () => finish('all'))
    listen('[data-crop-remove]', 'click', () => finish('remove'))
    dialog.addEventListener('close', () => finish('cancel'), { signal: listeners.signal })

    if (onPhoto) {
      listen('[data-crop-photos]', 'click', (event) => {
        const button = event.target.closest('[data-crop-photo]')

        if (button) {
          finish(Number(button.dataset.cropPhoto))
        }
      })
    }
  })
}

// The thumbnail shows the part the host chose, in the same shape as the box.
function drawThumb(button, bitmap, crop) {
  const canvas = document.createElement('canvas')

  canvas.width = THUMB_WIDTH
  canvas.height = THUMB_WIDTH / RATIO
  canvas
    .getContext('2d')
    .drawImage(
      bitmap,
      crop.x * bitmap.width,
      crop.y * bitmap.height,
      crop.width * bitmap.width,
      (crop.width * bitmap.width) / RATIO,
      0,
      0,
      canvas.width,
      canvas.height,
    )
  button.replaceChildren(canvas)
}

function showStrip(dialog, urls, current) {
  const strip = dialog.querySelector('[data-crop-photos]')

  strip.hidden = urls.length < 2

  if (strip.children.length !== urls.length) {
    strip.replaceChildren(
      ...urls.map((url, index) => {
        const item = document.createElement('li')
        const button = document.createElement('button')
        const image = document.createElement('img')

        button.type = 'button'
        button.className = 'photo-crop__thumb'
        button.dataset.cropPhoto = index
        button.setAttribute('aria-label', `Photo ${index + 1} of ${urls.length}`)
        image.src = url
        image.alt = ''
        button.append(image)
        item.append(button)

        return item
      }),
    )
  }

  for (const [index, button] of [...strip.querySelectorAll('button')].entries()) {
    button.setAttribute('aria-current', String(index === current))
  }

  strip
    .querySelector('[aria-current="true"]')
    .scrollIntoView({ block: 'nearest', inline: 'nearest' })
}

// New photos: one box per photo. The host can go through them one by one, or add them all at once.
export async function cropPhotos(dialog, files) {
  const unreadable = []
  const crops = new Map()
  let readable = [...files]
  let current = 0
  let bitmap = null
  let urls = readable.map((file) => URL.createObjectURL(file))

  const close = () => {
    cropper?.clear()
    bitmap?.close()
    urls.forEach((url) => URL.revokeObjectURL(url))
    dialog.querySelector('[data-crop-photos]').replaceChildren()
    dialog.close()
  }

  while (readable.length > 0) {
    const file = readable[current]

    try {
      cropper?.clear()
      bitmap?.close()
      bitmap = await createImageBitmap(file)
    } catch {
      unreadable.push(file.name)
      URL.revokeObjectURL(urls[current])
      readable = readable.filter((other) => other !== file)
      urls = urls.filter((_, index) => index !== current)
      current = Math.min(current, readable.length - 1)
      dialog.querySelector('[data-crop-photos]').replaceChildren()
      continue
    }

    const count = readable.length
    const isLast = current === count - 1

    setUp(dialog, {
      title: count === 1 ? 'Choose what to show' : `Photo ${current + 1} of ${count}`,
      text:
        count === 1
          ? 'Drag the photo to choose what people see in the box. Zoom in to show less.'
          : `You added ${count} photos. Drag each photo to choose what people see in the box. Photos you skip show their middle.`,
      done: isLast ? (count === 1 ? 'Add photo' : `Add ${count} photos`) : 'Next photo',
      all: isLast ? null : `Add all ${count} photos`,
    })
    showStrip(dialog, urls, current)
    cropper.show(bitmap, crops.get(file))

    const choice = await waitForChoice(dialog, true)

    if (choice === 'cancel') {
      close()

      return { photos: [], unreadable }
    }

    crops.set(file, cropper.crop)
    drawThumb(dialog.querySelectorAll('[data-crop-photo]')[current], bitmap, cropper.crop)

    if (typeof choice === 'number') {
      current = choice
    } else if (choice === 'done' && !isLast) {
      current += 1
    } else {
      break
    }
  }

  close()

  const photos = []

  for (const file of readable) {
    try {
      const source = await createImageBitmap(file)

      photos.push({
        name: file.name,
        file: await shrink(source),
        crop: crops.get(file) ?? standardCrop(source),
      })
      source.close()
    } catch {
      unreadable.push(file.name)
    }
  }

  return { photos, unreadable }
}

// A photo that is already added: choose another part, make it the cover or remove it.
export async function editPhoto(dialog, { url, crop, isCover }) {
  const response = await fetch(url).catch(() => null)
  const source = response?.ok
    ? await createImageBitmap(await response.blob()).catch(() => null)
    : null

  if (!source) {
    throw new Error('This photo could not be opened. Try again.')
  }

  const cover = dialog.querySelector('[data-crop-cover-input]')

  setUp(dialog, {
    title: 'Edit photo',
    text: 'Drag the photo to choose what people see in the box. Zoom in to show less.',
    done: 'Save',
    isEditing: true,
  })
  cover.checked = isCover
  cover.disabled = isCover
  dialog.querySelector('[data-crop-cover] .checkbox__label').textContent = isCover
    ? 'This is your cover photo'
    : 'Use as cover photo'
  cropper.show(source, crop)

  const choice = await waitForChoice(dialog)
  const answer = { choice, crop: cropper.crop, isCover: cover.checked }

  cropper.clear()
  source.close()
  dialog.close()

  return answer
}
