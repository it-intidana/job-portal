@extends('layout.dashboard.main_dashboard')
@section('content')
    <div class="container-fluid">
        <div id="loading-overlay">
            <div class="loading-spinner"></div>
        </div>
        <div class="row">
            <div class="col-lg-12 mb-4">
             <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Report Job</h6>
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
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($job as $jobs)
                                        <tr>
                                            <td>
                                                @if ($jobs->mj_status == 1)
                                                    <span class="badge badge-pill badge-primary">Active</span>
                                                @elseif ($jobs->mj_status == 2)
                                                    <span class="badge badge-pill badge-success">Selesai</span>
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
                                                <a href="{{ route('report.candidate', $jobs->mj_id) }}"
                                                    style="text-decoration: underline" class="text-primary">
                                                    {{ $jobs->candidate_count }}
                                                </a>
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
    @endsection
@endsection