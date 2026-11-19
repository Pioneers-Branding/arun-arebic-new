# Builds 1200x630 JPEG share images (Open Graph / WhatsApp previews) in assets/og/.
# WhatsApp and some Facebook surfaces handle JPEG more reliably than WebP, and
# a preview image should stay well under ~300 KB.
#
#   powershell -NoProfile -ExecutionPolicy Bypass -File tools/make-og-images.ps1

Add-Type -AssemblyName System.Drawing
$root = Split-Path -Parent $PSScriptRoot
$out = Join-Path $root 'assets/og'
New-Item -ItemType Directory -Force $out | Out-Null

$codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
$params = New-Object System.Drawing.Imaging.EncoderParameters 1
$params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter ([System.Drawing.Imaging.Encoder]::Quality), 80L

function Save-Og([string]$src, [string]$dest, [string]$anchorY = 'center') {
    $img = [System.Drawing.Image]::FromFile($src)
    try {
        $W = 1200; $H = 630
        $scale = [Math]::Max($W / $img.Width, $H / $img.Height)
        $sw = [int][Math]::Round($W / $scale); $sh = [int][Math]::Round($H / $scale)
        $sx = [int](($img.Width - $sw) / 2)
        $sy = if ($anchorY -eq 'top') { 0 } else { [int](($img.Height - $sh) / 2) }
        $bmp = New-Object System.Drawing.Bitmap $W, $H
        $g = [System.Drawing.Graphics]::FromImage($bmp)
        $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
        $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
        $g.DrawImage($img, (New-Object System.Drawing.Rectangle 0, 0, $W, $H), (New-Object System.Drawing.Rectangle $sx, $sy, $sw, $sh), [System.Drawing.GraphicsUnit]::Pixel)
        $bmp.Save($dest, $codec, $params)
        $g.Dispose(); $bmp.Dispose()
    } finally { $img.Dispose() }
}

# Site-wide card: the doctor's portrait, cropped from the top to keep the face.
Save-Og (Join-Path $root 'assets/dr-arun-saroha.png') (Join-Path $out 'dr-arun-saroha.jpg') 'top'

# One card per treatment from its hero image.
Get-ChildItem (Join-Path $root 'assets') -Filter 'hero-*.png' | ForEach-Object {
    $slug = $_.BaseName -replace '^hero-', ''
    if ($slug -in @('bg', 'home')) { return }
    Save-Og $_.FullName (Join-Path $out "$slug.jpg")
}

Get-ChildItem $out -Filter *.jpg | ForEach-Object { '{0,-42} {1,6:N0} KB' -f $_.Name, ($_.Length / 1KB) }
