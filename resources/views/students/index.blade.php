@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
    <div class="dashboard-topbar mb-4">
        <div>
            <div class="page-pretitle text-primary fw-bold">Manajemen Siswa</div>
            <h1 class="page-title mb-1">Data Siswa</h1>
            <div class="dashboard-subtitle">Kelola master data siswa fingerprint, impor batch, dan ekspor laporan dengan cepat.</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('students.create') }}" class="btn btn-primary">Tambah Siswa</a>
            <a href="{{ route('students.template') }}" class="btn btn-outline-secondary">Unduh Template</a>
            <a href="{{ route('students.export', request()->query()) }}" class="btn btn-outline-success">Ekspor Excel</a>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#importModal">
                Impor Data
            </button>
        </div>
    </div>

    <div id="importStatusAlert"></div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('students.index') }}" class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label for="search" class="form-label">Pencarian</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Cari berdasarkan nama lengkap atau NISN"
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-lg-3">
                    <label for="class_room" class="form-label">Kelas</label>
                    <select id="class_room" name="class_room" class="form-select">
                        <option value="">Semua Kelas</option>
                        @foreach ($classRooms as $classRoom)
                            <option value="{{ $classRoom }}" @selected(request('class_room') === $classRoom)>
                                {{ $classRoom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2">
                    <label for="is_active" class="form-label">Status</label>
                    <select id="is_active" name="is_active" class="form-select">
                        <option value="">Semua</option>
                        <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                        <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                    </select>
                </div>

                <div class="col-lg-2 d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    <a href="{{ route('students.index') }}" class="btn btn-light">Atur Ulang</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-vcenter card-table mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Fingerprint</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Nomor HP Orang Tua</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>{{ $students->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $student->fingerprint_id }}</td>
                                <td>{{ $student->nisn ?: '-' }}</td>
                                <td>{{ $student->full_name }}</td>
                                <td>{{ $student->class_room }}</td>
                                <td>{{ $student->parent_phone }}</td>
                                <td>
                                    @if ($student->is_active)
                                        <span class="badge bg-success-lt text-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-lt text-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-list justify-content-end">
                                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Hapus data siswa ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-5">Data siswa tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $students->links() }}
    </div>

    <div class="modal modal-blur fade" id="importModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Impor Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="importModalAlert"></div>

                    <form id="importForm" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="import_file">Berkas Excel (.xlsx/.xls)</label>
                            <input type="file" id="import_file" name="file" class="form-control" accept=".xlsx,.xls" required>
                        </div>
                    </form>

                    <div id="importProgressWrapper" class="d-none">
                        <label class="form-label">Progres Impor</label>
                        <div class="progress progress-sm">
                            <div
                                id="importProgressBar"
                                class="progress-bar progress-bar-striped progress-bar-animated"
                                role="progressbar"
                                style="width: 0%;"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-valuenow="0"
                            ></div>
                        </div>
                        <div class="small text-secondary mt-2" id="importProgressText">0%</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" form="importForm" id="importSubmitButton" class="btn btn-primary">Mulai Impor</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const importForm = document.getElementById('importForm');
            const submitButton = document.getElementById('importSubmitButton');
            const progressWrapper = document.getElementById('importProgressWrapper');
            const progressBar = document.getElementById('importProgressBar');
            const progressText = document.getElementById('importProgressText');
            const importModalAlert = document.getElementById('importModalAlert');
            const importStatusAlert = document.getElementById('importStatusAlert');
            const importModal = document.getElementById('importModal');
            const importFileInput = document.getElementById('import_file');

            const importUrl = '{{ route('students.import') }}';
            const progressUrlBase = '{{ url('/api/batch-progress') }}';
            let pollingInterval = null;

            const renderAlert = (target, type, message) => {
                target.innerHTML = '';
                const alert = document.createElement('div');
                alert.className = `alert alert-${type}`;
                alert.setAttribute('role', 'alert');
                alert.textContent = message;
                target.appendChild(alert);
            };

            const setProgress = (value) => {
                const safeValue = Math.max(0, Math.min(100, Number(value) || 0));
                progressBar.style.width = `${safeValue}%`;
                progressBar.setAttribute('aria-valuenow', String(safeValue));
                progressText.textContent = `${safeValue}%`;
            };

            const stopPolling = () => {
                if (pollingInterval) {
                    clearInterval(pollingInterval);
                    pollingInterval = null;
                }
            };

            const closeModal = () => {
                const modalInstance = window.bootstrap?.Modal?.getOrCreateInstance(importModal);

                if (modalInstance) {
                    modalInstance.hide();
                }
            };

            const showSavedImportAlert = () => {
                const savedMessage = localStorage.getItem('students_import_alert');

                if (!savedMessage) {
                    return;
                }

                localStorage.removeItem('students_import_alert');
                renderAlert(importStatusAlert, 'success', savedMessage);
            };

            const pollBatch = (batchId) => {
                pollingInterval = setInterval(async () => {
                    try {
                        const response = await fetch(`${progressUrlBase}/${batchId}`, {
                            headers: {
                                'Accept': 'application/json',
                            },
                        });

                        if (!response.ok) {
                            throw new Error('Gagal mengambil progres batch.');
                        }

                        const result = await response.json();
                        setProgress(result.progress ?? 0);

                        if (Array.isArray(result.errors) && result.errors.length > 0) {
                            renderAlert(importModalAlert, 'warning', `Sebagian chunk gagal diproses. ${result.errors[0]}`);
                        }

                        if (result.finished) {
                            stopPolling();
                            submitButton.disabled = false;
                            submitButton.textContent = 'Mulai Impor';

                            if ((result.failed_jobs ?? 0) > 0) {
                                renderAlert(importModalAlert, 'warning', 'Batch selesai tetapi ada data gagal. Cek log queue untuk detail.');
                                return;
                            }

                            localStorage.setItem('students_import_alert', 'Impor data siswa selesai dengan sukses.');
                            closeModal();
                            window.location.reload();
                        }
                    } catch (error) {
                        stopPolling();
                        submitButton.disabled = false;
                        submitButton.textContent = 'Mulai Impor';
                        renderAlert(importModalAlert, 'danger', error.message || 'Gagal saat memantau progres batch.');
                    }
                }, 1000);
            };

            importForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                importModalAlert.innerHTML = '';

                if (!importFileInput.files.length) {
                    renderAlert(importModalAlert, 'warning', 'Silakan pilih berkas Excel terlebih dahulu.');
                    return;
                }

                submitButton.disabled = true;
                submitButton.textContent = 'Mengunggah...';
                progressWrapper.classList.remove('d-none');
                setProgress(0);

                try {
                    const formData = new FormData(importForm);
                    const response = await fetch(importUrl, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        const message = result?.message || 'Permintaan impor gagal.';
                        throw new Error(message);
                    }

                    submitButton.textContent = 'Sedang impor...';
                    pollBatch(result.batch_id);
                } catch (error) {
                    submitButton.disabled = false;
                    submitButton.textContent = 'Mulai Impor';
                    renderAlert(importModalAlert, 'danger', error.message || 'Impor gagal.');
                }
            });

            showSavedImportAlert();
        })();
    </script>
@endpush
