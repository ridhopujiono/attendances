@extends('layouts.app')

@section('title', 'Ubah Siswa')

@section('content')
    <div class="dashboard-topbar mb-4">
        <div>
            <div class="page-pretitle text-primary fw-bold">Manajemen Siswa</div>
            <h1 class="page-title mb-1">Ubah Siswa</h1>
            <div class="dashboard-subtitle">Perbarui profil siswa dan metadata fingerprint.</div>
        </div>
    </div>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @php($submitLabel = 'Perbarui Siswa')
        @include('students._form')
    </form>
@endsection
