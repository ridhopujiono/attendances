@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="dashboard-topbar mb-4">
        <div>
            <div class="page-pretitle text-primary fw-bold">Manajemen Siswa</div>
            <h1 class="page-title mb-1">Tambah Siswa</h1>
            <div class="dashboard-subtitle">Buat profil siswa baru untuk absensi fingerprint.</div>
        </div>
    </div>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        @php($submitLabel = 'Simpan Siswa')
        @include('students._form')
    </form>
@endsection
