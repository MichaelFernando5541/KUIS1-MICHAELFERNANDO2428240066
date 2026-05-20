<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Fakultas</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <h2>Form Tambah Fakultas</h2>

    {{-- Menampilkan feedback sukses --}}
    @if(session('success'))
        <div style="color: green; background: #e6ffe6; padding: 10px; margin-bottom: 15px; border: 1px solid green;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Menampilkan feedback gagal/error dari controller --}}
    @if(session('error'))
        <div style="color: red; background: #ffe6e6; padding: 10px; margin-bottom: 15px; border: 1px solid red;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Menampilkan pesan error validasi input --}}
    @if($errors->any())
        <div style="color: red; background: #ffe6e6; padding: 10px; margin-bottom: 15px; border: 1px solid red;">
            <b>Data gagal disimpan! Periksa kembali isian Anda:</b>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form input Fakultas --}}
    <form action="{{ route('fakultas.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 10px;">
            <label>Nama Fakultas:</label><br>
            <input type="text" name="nama_fakultas" value="{{ old('nama_fakultas') }}">
        </div>
        
        <div style="margin-bottom: 10px;">
            <label>Nama Dekan:</label><br>
            <input type="text" name="nama_dekan" value="{{ old('nama_dekan') }}">
        </div>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>