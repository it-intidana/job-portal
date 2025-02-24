@extends('layout.dashboard.main_dashboard')
@section('content')
    <div class="container-fluid">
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
                        <table class="table table-hover" id="datatable_1">
                            <thead class="thead-light">
                                <tr>
                                    <!-- <th scope="col">No</th> -->
                                    <th scope="col">Status</th>
                                    <th scope="col">Lowongan</th>
                                    <th scope="col">Tipe</th>
                                    <th scope="col">Kandidat</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($job as $jobs)
                                    <tr>
                                        <!-- <td>{{ $no++ }}</td> -->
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
                                            <a href="{{ route('job.edit', $jobs->mj_id) }}" style="text-decoration: underline">
                                                {{ $jobs->mj_title }}
                                            </a>
                                            <br>
                                            {{ $jobs->location }}
                                        </td>
                                        <td>{{ $jobs->job_type }}</td>
                                        <td> </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-link dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <li><a class="dropdown-item text-primary" href="#">Active</a></li>
                                                    <li><a class="dropdown-item text-warning" href="#">Draft</a></li>
                                                    <li><a class="dropdown-item text-secondary" href="#">Selesai</a></li>
                                                    <div class="dropdown-divider"></div>
                                                    <li><a class="dropdown-item text-danger" href="#">Hapus Pekerjaan</a></li>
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
    @section('script')
        <script>
            $(document).ready(function () {
                $('#datatable_1').DataTable();
            });
        </script>
    @endsection
@endsection