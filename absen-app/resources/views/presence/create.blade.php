@extends('layouts.main')

@section('content')
  <div class="container my-4">
    <div  class="card">
      <div class="card-header">
        <div class="row">
          <div class="col">
            <h4 class="card-title">
              Detail Absen
            </h4>
          </div>
          <div class="col text-end">
            <a href="{{ route('presence.index') }}" class="btn btn secondary">
              Kembali
            </a>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="{{ route('presence.store') }}" method="post">
          @csrf
        <div class="mb-3">
          <label for="Absen">Nama Kegiatan</label>
          <input type="text" class="form-control" name="nama_kegiatan" id="nama_kegiatan" value="{{ old('nama_kegiatan') }}">
          @error('nama_kegiatan')
            <div class="text-danger small">{{ $message }}</div>
          @enderror
        </div>


      <div class="mb-3">
    <label for="tgl">Tanggal</label> 
    <input type="date" class="form-control" name="tgl" id="tgl" value="{{ old('tgl') }}">
    @error('tgl')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>



        <div class="mb-3">
          <label for="waktu_mulai">Waktu Mulai</label>
          <input type="time" class="form-control" name="waktu_mulai" id="waktu_mulai" value="{{ old('waktu_mulai') }}">
          @error('waktu_mulai')
            <div class="text-danger small">{{ $message }}</div>
          @enderror 
        </div>
        <button type="submit" class="btn btn-primary">
          Simpan
        </button>
      </form>

      </div>
    </div>
  </div> 
@endsection