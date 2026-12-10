// Shows the chosen image: <input type="file" data-image-preview="preview-id"> fills <img id="preview-id" hidden>.
export function initialiseImagePreviews() {
  for (const input of document.querySelectorAll('[data-image-preview]')) {
    const preview = document.getElementById(input.dataset.imagePreview)

    if (!(preview instanceof HTMLImageElement)) {
      continue
    }

    input.addEventListener('change', () => {
      const [file] = input.files

      if (!file) {
        preview.hidden = true
        return
      }

      URL.revokeObjectURL(preview.src)
      preview.src = URL.createObjectURL(file)
      preview.hidden = false
    })
  }
}
