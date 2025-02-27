@extends('layout.dashboard.main_dashboard')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">List User</h1>
        <a href="{{ route('user.create') }}" type="button" class="btn btn-outline-info">Tambah user</a>
    </div>
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">List User</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-responsive table-hover" id="datatable_1">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $user->mu_name }}</td>
                                    <td>{{ $user->mu_email }}</td>
                                    <td>
                                        <form id="resetPasswordForm-{{ $user->mu_id }}"
                                            action="{{ route('user.resetPassword', $user->mu_id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                        <button type="button" class="btn btn-sm btn-warning resetPasswordBtn"
                                            data-id="{{ $user->mu_id }}" data-password="{{ $defaultPassword }}">
                                            Reset Password
                                        </button>
                                        <button type="button" class="btn btn-sm btn-info">Profile</button>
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
        });
    });
</script>
@endsection
@endsection