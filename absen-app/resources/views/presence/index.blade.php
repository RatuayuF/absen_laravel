@extends('layouts.main')

@section('content')
    <div class="container my-4">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">Absensi Harian Guru</h4>
                    </div>
                        <div class="col text-end">
                            <a href="{{ route('presence.create') }} " class="btn btn-primary">
                                Tambah Data
                            </a>
                        </div>
                </div>
                    <div class="card-body">
                        <table class="table table-stripred">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Hari</th>
                                    <th>Tanggal</th>
                                    <th>Waktu Mulai</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                                <tbody>
                                    @if ($presence->isEmpty())
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @else
                                        @foreach ($presence as $presence)
                                            <tr>
                                                {{-- Menggunakan $loop->iteration untuk nomor urut --}}
                                                <td>{{ $loop->iteration }}</td> 
                                                <td>{{ $presence->Nama_Kegiatan }}</td>
                                                <td>{{ date('d-m-Y', strtotime($presence->tgl)) }}</td>
                                                <td>{{ date('H:i', strtotime($presence->Waktu_Mulai)) }}</td>
                                                <td>

                                                    <a href="{{ route('presence.show', $presence->id) }}" method="post"class="btn btn-secondary">
                                                        Detail
                                                    </a>
                                                    <a href="{{ route('presence.edit', $presence->id) }}" method="post"class="btn btn-warning">
                                                        Edit
                                                    </a>
                                                        <form action="{{ route('presence.destroy', $presence->id) }}" method="post"
                                                            class="d-inline">
                                                            @csrf 
                                                            @method('delete')
                                                                <button type="submit" class="btn btn-danger" 
                                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                                    Hapus
                                                                </button>
                                                        </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                        </table>
                    </div>
            </div>
        </div>
    </div>
@endsection