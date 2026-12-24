import InputError from '@/Components/InputError'
import InputLabel from '@/Components/InputLabel'
import TextInput from '@/Components/TextInput'
import Cropper from 'react-easy-crop'
import { useEffect, useState } from 'react'

export default function ImageCropInput({
  id,
  label,
  image,
  currentImage,
  onImageChange,
  onCropChange,
  error,
  cropError,
}) {
  const [previewUrl, setPreviewUrl] = useState(null)
  const [crop, setCrop] = useState({ x: 0, y: 0 })
  const [zoom, setZoom] = useState(1)

  useEffect(() => {
    if (!image) {
      setPreviewUrl(null)
      return
    }

    const url = URL.createObjectURL(image)
    setPreviewUrl(url)

    return () => URL.revokeObjectURL(url)
  }, [image])

  const handleImageChange = (event) => {
    const file = event.target.files?.[0] ?? null
    event.target.value = ''
    setCrop({ x: 0, y: 0 })
    setZoom(1)
    onCropChange(null)
    onImageChange(file)
  }

  const handleCropComplete = (_, area) => {
    onCropChange({
      x: area.x,
      y: area.y,
      width: area.width,
      height: area.height,
    })
  }

  return (
    <div className="mb-4">
      <InputLabel htmlFor={id} value={label} />
      <TextInput
        id={id}
        type="file"
        name="image"
        accept="image/jpeg,image/png,image/webp"
        className="mt-1 block w-full"
        onChange={handleImageChange}
      />
      <InputError message={error} className="mt-2 text-red-500" />

      {!previewUrl && currentImage && (
        <img
          src={currentImage}
          alt="Current banner"
          className="mt-3 aspect-[3/1] w-full max-w-3xl rounded object-cover"
        />
      )}

      {previewUrl && (
        <>
          <p className="mt-3 text-sm text-gray-600 dark:text-gray-300">
            Drag the image to choose the banner crop. Use the slider to zoom.
          </p>
          <div className="relative mt-2 h-64 w-full max-w-3xl overflow-hidden rounded bg-gray-900">
            <Cropper
              image={previewUrl}
              crop={crop}
              zoom={zoom}
              aspect={3}
              onCropChange={setCrop}
              onZoomChange={setZoom}
              onCropComplete={handleCropComplete}
              maxZoom={4}
              roundCropAreaPixels
            />
          </div>
          <div className="mt-3 flex max-w-3xl items-center gap-3">
            <label htmlFor={`${id}_zoom`} className="text-sm font-medium">
              Zoom
            </label>
            <input
              id={`${id}_zoom`}
              type="range"
              min="1"
              max="4"
              step="0.01"
              value={zoom}
              onChange={(event) => setZoom(Number(event.target.value))}
              className="w-full"
            />
          </div>
          <InputError message={cropError} className="mt-2 text-red-500" />
        </>
      )}
    </div>
  )
}
