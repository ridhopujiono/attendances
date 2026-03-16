@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1">Periksa kembali kesalahan berikut:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body p-4 p-lg-5">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="fingerprint_id">ID Fingerprint</label>
                <input
                    type="text"
                    class="form-control @error('fingerprint_id') is-invalid @enderror"
                    id="fingerprint_id"
                    name="fingerprint_id"
                    value="{{ old('fingerprint_id', $student->fingerprint_id ?? '') }}"
                    required
                >
            </div>

            <div class="col-md-6">
                <label class="form-label" for="nisn">NISN</label>
                <input
                    type="text"
                    class="form-control @error('nisn') is-invalid @enderror"
                    id="nisn"
                    name="nisn"
                    value="{{ old('nisn', $student->nisn ?? '') }}"
                >
            </div>

            <div class="col-md-6">
                <label class="form-label" for="full_name">Nama Lengkap</label>
                <input
                    type="text"
                    class="form-control @error('full_name') is-invalid @enderror"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name', $student->full_name ?? '') }}"
                    required
                >
            </div>

            <div class="col-md-6">
                <label class="form-label" for="class_room">Kelas</label>
                <input
                    type="text"
                    class="form-control @error('class_room') is-invalid @enderror"
                    id="class_room"
                    name="class_room"
                    value="{{ old('class_room', $student->class_room ?? '') }}"
                    required
                >
            </div>

            <div class="col-md-6">
                <label class="form-label" for="parent_phone">Nomor HP Orang Tua</label>
                <input
                    type="text"
                    class="form-control @error('parent_phone') is-invalid @enderror"
                    id="parent_phone"
                    name="parent_phone"
                    value="{{ old('parent_phone', $student->parent_phone ?? '') }}"
                    required
                >
            </div>

            <div class="col-md-6 d-flex align-items-center">
                <input type="hidden" name="is_active" value="0">
                <label class="form-check mt-4">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', isset($student) ? (int) $student->is_active : 1) ? 'checked' : '' }}
                    >
                    <span class="form-check-label">Siswa Aktif</span>
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('students.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        </div>
    </div>
</div>
