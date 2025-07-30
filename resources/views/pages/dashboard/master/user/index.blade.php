@extends('layout.dashboard.main_dashboard')
@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">List User</h1>
            <a href="{{ route('user.create') }}" type="button" class="btn btn-outline-info">Tambah user</a>
        </div>
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">List User</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0" id="datatable_1" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th width="25%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->mu_name }}</td>
                                        <td>{{ $user->mu_email }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <form id="resetPasswordForm-{{ $user->mu_id }}"
                                                    action="{{ route('user.resetPassword', $user->mu_id) }}" method="POST">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm btn-warning resetPasswordBtn"
                                                        data-id="{{ $user->mu_id }}" data-password="{{ $defaultPassword }}">
                                                        <i class="fas fa-key"></i> Reset
                                                    </button>
                                                </form>

                                                <a href="{{ route('user.edit', $user->mu_id) }}"
                                                    class="btn btn-sm btn-info ml-2">
                                                    <i class="fas fa-user"></i> Profile
                                                </a>

                                                <form id="deleteForm-{{ $user->mu_id }}"
                                                    action="{{ route('user.delete', $user->mu_id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="button" class="btn btn-sm btn-danger ml-2 deleteBtn"
                                                        data-id="{{ $user->mu_id }}" data-name="{{ $user->mu_name }}">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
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

    @section('script')
        <script>
            $(document).ready(function () {
                $('#datatable_1').DataTable();
            });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('datatable_1').addEventListener('click', function (e) {
                    if (e.target && e.target.classList.contains('resetPasswordBtn')) {
                        const userId = e.target.getAttribute('data-id');
                        const defaultPassword = e.target.getAttribute('data-password');

                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            html: `Password pengguna ini akan direset menjadi: <strong>${defaultPassword}</strong>`,
                            icon: 'info',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, Reset Password',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById(`resetPasswordForm-${userId}`).submit();
                            }
                        });
                    }

                    if (e.target && e.target.classList.contains('deleteBtn')) {
                        const userId = e.target.getAttribute('data-id');
                        const userName = e.target.getAttribute('data-name');

                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            html: `Anda akan menghapus pengguna: <strong>${userName}</strong>`,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal',
                            dangerMode: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById(`deleteForm-${userId}`).submit();
                            }
                        });
                    }
                });
            });
        </script>
    @endsection
@endsection