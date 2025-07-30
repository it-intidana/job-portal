@extends('layout.dashboard.main_dashboard')
@section('content')
    <div class="container-fluid">
        <div id="loading-overlay">
            <div class="loading-spinner"></div>
        </div>
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">List Job</h1>
            <a href="{{ route('job.create') }}" type="button" class="btn btn-outline-info text-end">Buat Pekerjaan</a>
        </div>
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">List Job</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="datatable_1">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">Status</th>
                                        <th scope="col">Lowongan</th>
                                        <th scope="col">Tipe</th>
                                        <th scope="col">Kandidat</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($job as $jobs)
                                        <tr>
                                            <td>
                                                @if ($jobs->mj_status == 0)
                                                    <span class="badge badge-pill text-black badge-warning">Draft</span>
                                                @elseif ($jobs->mj_status == 1)
                                                    <span class="badge badge-pill badge-primary">Active</span>
                                                @elseif ($jobs->mj_status == 2)
                                                    <span class="badge badge-pill badge-warning">Nonactive</span>
                                                @elseif ($jobs->mj_status == 3)
                                                    <span class="badge badge-pill badge-secondary">Kadaluwarsa</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('job.edit', $jobs->mj_id) }}"
                                                    style="text-decoration: underline">
                                                    {{ $jobs->mj_title }}
                                                </a>
                                                <br>
                                                {{ $jobs->location }}
                                            </td>
                                            <td>{{ $jobs->job_type }}</td>
                                            <td>
                                                <a href="{{ route('candidate.list', $jobs->mj_id) }}"
                                                    style="text-decoration: underline" class="text-primary">
                                                    {{ $jobs->candidate_count }}
                                                </a>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-link dropdown-toggle" type="button"
                                                        id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                                    </button>
<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
    <li>
            <a class="dropdown-item" href="{{ route('job.duplicate', $jobs->mj_id) }}">Duplicate Job</a>
        </li>
        <div class="dropdown-divider"></div>
                                                    @if ($jobs->mj_status == 0)
        <li>
            <a class="dropdown-item text-primary" href="#" data-id="{{ $jobs->mj_id }}" data-status="1" onclick="confirmUpdateStatus(this)">Active</a>
        </li>
        <div class="dropdown-divider"></div>
        <li>
            <a class="dropdown-item text-danger" href="#" data-id="{{ $jobs->mj_id }}" onclick="confirmDeleteJob(this)">Hapus Pekerjaan</a>
        </li>
    @elseif ($jobs->mj_status == 1)
        <li>
            <a class="dropdown-item text-warning" href="#" data-id="{{ $jobs->mj_id }}" data-status="0" onclick="confirmUpdateStatus(this)">Draft</a>
        </li>
        <div class="dropdown-divider"></div>
        <li>
            <a class="dropdown-item text-success" href="#" data-id="{{ $jobs->mj_id }}" data-status="3" onclick="confirmUpdateStatus(this)">Selesai</a>
        </li>
    @elseif ($jobs->mj_status == 2)
        <li>
            <a class="dropdown-item text-primary" href="#" data-id="{{ $jobs->mj_id }}" data-status="1" onclick="confirmUpdateStatus(this)">Active</a>
        </li>
        <div class="dropdown-divider"></div>
        <li>
            <a class="dropdown-item text-danger" href="#" data-id="{{ $jobs->mj_id }}" onclick="confirmDeleteJob(this)">Hapus Pekerjaan</a>
        </li>
    @elseif ($jobs->mj_status == 3)
    <li>
            <a class="dropdown-item text-primary" href="#" data-id="{{ $jobs->mj_id }}" data-status="1" onclick="confirmUpdateStatus(this)">Active</a>
        </li>
        <div class="dropdown-divider"></div>
        <li>
            <a class="dropdown-item text-danger" href="#" data-id="{{ $jobs->mj_id }}" onclick="confirmDeleteJob(this)">Hapus Pekerjaan</a>
        </li>
    @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    @section('script')
        <script>
            $(document).ready(function () {
                $('#datatable_1').DataTable({
                    "ordering": false
                });
            });
        </script>
        <script>
            function showLoading() {
                $("#loading-overlay").css("display", "flex");
            }

            function hideLoading() {
                $("#loading-overlay").hide();
            }

            function confirmUpdateStatus(element) {
                const jobId = element.getAttribute('data-id');
                const status = element.getAttribute('data-status');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Anda akan mengubah status pekerjaan ini.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, ubah status!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoading();

                        fetch(`/job/update-status/${jobId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ status: status })
                        }).then(response => {
                            hideLoading();
                            if (response.ok) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: 'Status pekerjaan berhasil diubah.',
                                    icon: 'success'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: 'Terjadi kesalahan saat mengubah status.',
                                    icon: 'error'
                                });
                            }
                        }).catch(error => {
                            hideLoading();
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan jaringan!',
                                icon: 'error'
                            });
                        });
                    }
                });
            }

            function confirmDeleteJob(element) {
                const jobId = element.getAttribute('data-id');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Anda akan menghapus pekerjaan ini.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoading();

                        fetch(`/job/delete/${jobId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        }).then(response => {
                            hideLoading();
                            if (response.ok) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: 'Pekerjaan berhasil dihapus.',
                                    icon: 'success'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Gagal!',
                                    text: 'Terjadi kesalahan saat menghapus pekerjaan.',
                                    icon: 'error'
                                });
                            }
                        }).catch(error => {
                            hideLoading();
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Terjadi kesalahan jaringan!',
                                icon: 'error'
                            });
                        });
                    }
                });
            }
        </script>
    @endsection
@endsection