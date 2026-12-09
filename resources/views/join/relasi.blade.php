@extends('layouts.app')

@section('judul', 'Hasil Relasi Eloquent')

@section('isi')

    <h3>Data Peminjaman Menggunakan Relasi Eloquent</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->anggota->nama ?? '-' }}</td>
                    <td>{{ $item->buku->judul ?? '-' }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data peminjaman.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection
