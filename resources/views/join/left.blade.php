@extends('layouts.app')

@section('judul', 'Hasil Left Join')

@section('isi')

    <h3>Data Seluruh Anggota dan Peminjaman</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Tanggal Pinjam</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->tanggal_pinjam ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data anggota.</td>
                </tr>
            @endforelse
        </tbody>

    </table>

@endsection
