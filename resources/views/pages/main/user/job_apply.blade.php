@extends('layout.main.main')
@section('content')
    <section class="section-5 bg-2">
        <div class="container py-5">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                            <li class="breadcrumb-item active">Jobs Applied</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                @include('pages.main.user.component.account')
                <div class="col-lg-9">
                    <div class="card border-bottom-primary shadow mb-4 p-3">
                        <div class="card-body card-form">
                            <h3 class="fs-4 mb-1">Jobs Applied</h3>
                            <div class="table-responsive">
                                <table class="table table-hover" id="datatable_1">
                                    <thead class="bg-light">
                                        <tr>
                                            <th scope="col">Title</th>
                                            <th scope="col">Category</th>
                                            <th scope="col">Job Location</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Date Applied</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($jobList as $item)
                                            <tr>
                                                <td class="text-primary" style="text-decoration: underline">
                                                    <a href="{{ route('job.detail', $item->mj_id) }}" class="text-primary"
                                                        style="text-decoration: underline">
                                                        {{ $item->mj_title }}
                                                    </a>
                                                </td>
                                                <td>{{ $item->category }}</td>
                                                <td>{{ $item->location }}</td>
                                                <td>
                                                    @if ($item->tja_progress == 1 && $item->tja_active == 1)
                                                        <span class="badge badge-pill text-black badge-warning">Screening CV</span>
                                                    @elseif ($item->tja_progress == 2 && $item->tja_active == 1)
                                                        <span class="badge badge-pill badge-info">Interview HC</span>
                                                    @elseif ($item->tja_progress == 3 && $item->tja_active == 1)
                                                        <span class="badge badge-pill badge-primary">Interview User</span>
                                                    @elseif ($item->tja_progress == 4 && $item->tja_active == 1)
                                                        <span class="badge badge-pill badge-success">Offering Letter</span>
                                                    @elseif ($item->tja_active == 0)
                                                        <span class="badge badge-pill badge-danger">Rejected</span>
                                                    @endif
                                                </td>
                                                <td>{{ date('d/m/Y H:i:s', strtotime($item->tja_created_at)) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No Job Applied.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $.fn.dataTable.ext.errMode = 'none';
        $(document).ready(function () {
            $('#datatable_1').DataTable();
        });
    </script>
@endsection