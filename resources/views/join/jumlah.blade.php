@extends('layouts.app')

@section('judul', 'Jumlah Peminjaman')

@section('isi')

    <h3>Jumlah Peminjaman Setiap Anggota</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Jumlah Pinjam</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->peminjaman_count }}</td>
                </tr>
            @endforeach
        </tbody>

    </table>

@endsection
