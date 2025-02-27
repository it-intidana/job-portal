@extends('layout.dashboard.main_dashboard')
@section('content')
    @foreach ($kandidat as $item)
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Candidate</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="datatable_1">
                                    <thead class="thead-light">
                                        <tr>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Pendidikan Terakhir</th>
                                            <th scope="col">Pengalaman</th>
                                            <th scope="col">Waktu Pemberitahuan</th>
                                            <th scope="col">Gaji Bulanan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-warning" style="text-decoration: underline"
                                                onclick="showSidebar('{{ $item->mu_name }}', '{{ $item->profile_image_url }}', '{{ $item->mu_email }}', '{{ $item->mu_mobile }}')">
                                                {{ $item->mu_name }}
                                            </td>
                                            <td>{{ $item->education }}</td>
                                            <td>{{ $item->experience }}</td>
                                            <td>{{ $item->join_notice }}</td>
                                            <td>Rp {{ $item->formatted_salary }}</td>
                                        </tr>
    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <div id="overlay-2" class="overlay-2" onclick="hideSidebar()"></div>

        <div id="sidebar-2" class="sidebar-2">
            <div class="card border-left-primary border-bottom-primary shadow mb-4 p-3">
                <div class="d-flex align-items-center">
                    <img id="sidebar-profile-image" src="" alt="avatar" class="rounded-circle img-fluid shadow"
                        style="width: 100px; height: 100px;">
                    <div>
                        <h2 id="sidebar-title" class="ml-4"></h2>
                        <div id="sidebar-contact-info" class="ml-4">
                            <span id="sidebar-email" class="text-decoration-underline"></span>
                            <span id="sidebar-mobile" class="ml-3 text-decoration-underline"></span>
                        </div>
                    </div>
                </div>
                <!-- isi konten -->
                <hr>
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile"
                            type="button" role="tab" aria-controls="nav-profile" aria-selected="true">Profile</button>
                        <button class="nav-link" id="nav-resume-tab" data-bs-toggle="tab" data-bs-target="#nav-resume"
                            type="button" role="tab" aria-controls="nav-resume" aria-selected="false">Resume</button>
                    </div>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="age" class="mb-2">Age</label>
                                        <input type="number" id="age" class="form-control" value="{{ $item->tsd_umur }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="gender" class="mb-2">Gender</label>
                                        <input type="text" id="gender" class="form-control"
                                            value="{{ $item->tsd_gender == 'L' ? 'Laki - Laki' : 'Perempuan' }}" readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="education" class="mb-2">Last Education</label>
                                        <input type="text" id="education" class="form-control" value="{{ $item->education }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="joinNotice" class="mb-2">Join Notice Time</label>
                                        <input type="text" id="joinNotice" class="form-control" value="{{ $item->join_notice }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="experience" class="mb-2">Work Experience</label>
                                        <input type="text" id="experience" class="form-control" value="{{ $item->experience }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="salary" class="mb-2">Salary Expectation</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="text" id="salary" class="form-control"
                                                value="{{ $item->formatted_salary }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="alamat" class="mb-2">Address</label>
                                <textarea id="alamat" class="form-control" style="resize: none; min-height: 100px;"
                                    disabled>{{ $item->tsd_alamat }}</textarea>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="nav-resume" role="tabpanel" aria-labelledby="nav-resume-tab">
    <div class="card-body p-4">
        @if (!empty($item->file_url))
            @php
                $fileExtension = pathinfo($item->file_url, PATHINFO_EXTENSION);
            @endphp
            
            @if (in_array($fileExtension, ['pdf']))
                <iframe src="{{ asset('storage/files/cv/' . $item->file_url) }}" width="100%" height="600px"></iframe>
            @else
                <a href="{{ asset('storage/files/cv/' . $item->file_url) }}" target="_blank" class="btn btn-primary">
                    Download Resume
                </a>
            @endif
        @else
            <p class="text-muted">No resume available.</p>
        @endif
    </div>
</div>

                </div>
            </div>
        </div>
    @endforeach
    @section('script')
        <script>
            $(document).ready(function () {
                $('#datatable_1').DataTable();
            });
        </script>
        <script>
            function showSidebar(name, profileImage, email, mobile) {
                document.getElementById('sidebar-title').innerText = name;
                document.getElementById('sidebar-profile-image').src = profileImage;
                document.getElementById('sidebar-email').innerText = email;
                document.getElementById('sidebar-mobile').innerText = mobile;
                document.getElementById('overlay-2').style.display = 'block';
                document.getElementById('sidebar-2').style.display = 'block';
            }

            function hideSidebar() {
                document.getElementById('overlay-2').style.display = 'none';
                document.getElementById('sidebar-2').style.display = 'none';
            }
        </script>
    @endsection
@endsection