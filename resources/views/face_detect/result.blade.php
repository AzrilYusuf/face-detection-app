<!DOCTYPE html>
<html>
<head>
    <title>Hasil Deteksi Wajah</title>
    <style>
      #container {
        margin: 200px;
        display: flex;
      }
      /* #container-2 {
        margin: 200px;
        display: flex;
      } */
      .bounding-box {
        position: absolute;
        border: 2px solid red;
        pointer-events: none;
      }
      .image-container {
        position: relative;
        display: inline-block
      }
      #original-image {
        max-width: 400px;
        height: auto;
        display: block;
      }
    </style>
</head>
<body>
  <div id="container">
    <h1>Hasil Deteksi Wajah</h1>

    <div class="image-container" >
      <img src="{{ asset('storage/' . $imagePath) }}" >
      @if ($found && $bounds)
        <!-- bounding box pada gambar -->
        <div 
          {{-- id="box" --}}
          class="bounding-box" 
          style="left: {{ $bounds['x'] }}px; top: {{ $bounds['y'] }}px; width: {{ $bounds['w'] }}px; height: {{ $bounds['h'] }}px;">
          {{-- data-x="{{ $bounds['x'] }}"
          data-y="{{ $bounds['y'] }}"
          data-w="{{ $bounds['w'] }}"
          data-h="{{ $bounds['h'] }}">   --}}
        </div>
      @endif
    </div>
    </div>

    <div id="container-2">
    @if ($found)
      <p>Wajah ditemukan!</p>
      <p>Koordinat: x={{ $bounds['x'] }}, y={{ $bounds['y'] }}, width={{ $bounds['w'] }}, height={{ $bounds['h'] }}</p>
      <p>Crop wajah: </p>
      <img src="{{ asset('storage/uploads/' . $croppedFilename) }}" style="max-width: : 150px;">
    @else
      <p>Tidak ada wajah terdeteksi.</p>
    @endif

    <p><a href="{{ url('/face-detect') }}">Kembali</a></p>
    </div>
  </body>

<script>
  window.onload = fucntion() {
    const img = document.getElementById('original-image');
    const box = document.getElementById('box');

    if (!box) return;

    const x = parseFloat(box.dataset.x);
    const y = parseFloat(box.dataset.y);
    const w = parseFloat(box.dataset.w);
    const h = parseFloat(box.dataset.h);

    img.onload = () => applyScale();
    applyScale();

    function applyScale() {
      const originalWidth = img.naturalWidth;
      const displayWidth = img.clientWidth;

      const scale = displayWidth / originalWidth;

      box.style.left = (x * scale) + "px";
      box.style.top = (y * scale) + "px";
      box.style.width = (w * scale) + "px";
      box.style.height = (h * scale) + "px";
    }
  };
</script>
</html>