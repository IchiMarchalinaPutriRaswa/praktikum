@extends('layouts.app')

@section('judul', 'Anggota Aktif')

@section('isi')

    <h3>Daftar Anggota yang Pernah Meminjam Buku</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Belum ada anggota yang meminjam buku.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection
