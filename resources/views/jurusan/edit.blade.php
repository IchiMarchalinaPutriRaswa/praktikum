<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Jurusan</title>
</head>
<body>

    <h1>Edit Data Jurusan</h1>

    <p>Silakan ubah data jurusan pada form berikut.</p>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">

        @csrf
        @method('PUT')

        <table cellpadding="8" cellspacing="0">

            <tr>
                <td><label>Kode Jurusan</label></td>
                <td>
                    <input type="text" name="kode"
                        value="{{ old('kode', $jurusan->kode) }}"
                        size="40">

                    @error('kode')
                        <br><span style="color:red">{{ $message }}</span>
                    @enderror
                </td>
            </tr>

            <tr>
                <td><label>Nama Jurusan</label></td>
                <td>
                    <input type="text" name="nama"
                        value="{{ old('nama', $jurusan->nama) }}"
                        size="40">

                    @error('nama')
                        <br><span style="color:red">{{ $message }}</span>
                    @enderror
                </td>
            </tr>

            <tr>
                <td><label>Jenjang</label></td>
                <td>
                    <select name="jenjang">
                        <option value="">-- Pilih Jenjang --</option>
                        <option value="S1" @selected(old('jenjang', $jurusan->jenjang) == 'S1')>S1</option>
                        <option value="S2" @selected(old('jenjang', $jurusan->jenjang) == 'S2')>S2</option>
                        <option value="S3" @selected(old('jenjang', $jurusan->jenjang) == 'S3')>S3</option>
                    </select>

                    @error('jenjang')
                        <br><span style="color:red">{{ $message }}</span>
                    @enderror
                </td>
            </tr>

            <tr>
                <td><label>Akreditasi</label></td>
                <td>
                    <select name="akreditasi">
                        <option value="">-- Pilih Akreditasi --</option>
                        <option value="Unggul" @selected(old('akreditasi', $jurusan->akreditasi) == 'Unggul')>Unggul</option>
                        <option value="Terakreditasi" @selected(old('akreditasi', $jurusan->akreditasi) == 'Terakreditasi')>Terakreditasi</option>
                    </select>

                    @error('akreditasi')
                        <br><span style="color:red">{{ $message }}</span>
                    @enderror
                </td>
            </tr>

            <tr>
                <td><label>Keterangan</label></td>
                <td>
                    <textarea name="keterangan" rows="4" cols="38">{{ old('keterangan', $jurusan->keterangan) }}</textarea>

                    @error('keterangan')
                        <br><span style="color:red">{{ $message }}</span>
                    @enderror
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="{{ route('jurusan.index') }}">Kembali</a>
                </td>
            </tr>

        </table>

    </form>

</body>
</html>
