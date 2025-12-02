<!DOCTYPE html>
<html>
<head>
    <title>Deteksi Wajah</title>
</head>
<body>
    <h1>Upload Gambar untuk Deteksi Wajah</h1>
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('face.detect') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Deteksi</button>
    </form>
</body>
</html>