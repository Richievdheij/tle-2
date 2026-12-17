// Makes a photo fit the upload limit of the live server (1 MB): a smaller JPG, turned upright.
export const MAX_EDGE = 2400

const MAX_BYTES = 900 * 1024

function draw(bitmap, edge) {
  const scale = Math.min(1, edge / Math.max(bitmap.width, bitmap.height))
  const canvas = document.createElement('canvas')

  canvas.width = Math.max(1, Math.round(bitmap.width * scale))
  canvas.height = Math.max(1, Math.round(bitmap.height * scale))

  const context = canvas.getContext('2d')

  context.fillStyle = 'white'
  context.fillRect(0, 0, canvas.width, canvas.height)
  context.drawImage(bitmap, 0, 0, canvas.width, canvas.height)

  return canvas
}

function toJpg(canvas, quality) {
  return new Promise((resolve, reject) => {
    canvas.toBlob(
      (blob) => (blob ? resolve(blob) : reject(new Error('This photo could not be read.'))),
      'image/jpeg',
      quality,
    )
  })
}

// Lowers the quality first, and only then the size: by as much as the file is still too large.
export async function shrinkPhoto(bitmap) {
  let edge = Math.min(MAX_EDGE, Math.max(bitmap.width, bitmap.height))
  let canvas = draw(bitmap, edge)
  let photo = await toJpg(canvas, 0.9)

  if (photo.size > MAX_BYTES) {
    photo = await toJpg(canvas, 0.75)
  }

  while (photo.size > MAX_BYTES) {
    edge *= Math.sqrt(MAX_BYTES / photo.size) * 0.95
    canvas = draw(bitmap, edge)
    photo = await toJpg(canvas, 0.75)
  }

  return photo
}
