<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>

    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">

        @csrf

        <div>
            <label>Kode Jurusan</label>
            <input type="text" name="kode"
                value="{{ old('kode') }}">

            @error('kode')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Nama Jurusan</label>
            <input type="text" name="nama"
                value="{{ old('nama') }}">

            @error('nama')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Jenjang</label>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                <option value="S1" @selected(old('jenjang') == 'S1')>S1</option>
                <option value="S2" @selected(old('jenjang') == 'S2')>S2</option>
                <option value="S3" @selected(old('jenjang') == 'S3')>S3</option>
            </select>

            @error('jenjang')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Akreditasi</label>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                <option value="Unggul" @selected(old('akreditasi') == 'Unggul')>Unggul</option>
                <option value="Terakreditasi" @selected(old('akreditasi') == 'Terakreditasi')>Terakreditasi</option>
            </select>

            @error('akreditasi')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label>
            <br>
            <textarea name="keterangan" rows="4" cols="40">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('jurusan.index') }}">Kembali</a>

    </form>

</body>
</html>
