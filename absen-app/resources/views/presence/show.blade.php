@extends('layouts.main')

@section('content')
  <div class="container my-4">
    <div  class="card">
      <div class="card-header">
        <div class="row">
          <div class="col">
            <h4 class="card-title">
              Detail Absensi
            </h4>
          </div>
          <div class="col text-end">
            <a href="{{ route('presence.index') }}" class="btn btn-secondary">
              Kembali
            </a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <p><strong>Nama Kegiatan:</strong> {{ $presence->nama_kegiatan }}</p>
        <p><strong>Tanggal:</strong> {{ date('d-m-Y', strtotime($presence->tgl)) }}</p>
        <p><strong>Waktu Mulai:</strong> {{ date('H:i', strtotime($presence->waktu_mulai)) }}</p>
      </div>
    </div>
  </div> 
@endsection