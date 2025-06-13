<div id="overlay-2" class="overlay-2" onclick="hideSidebar()"></div>
        <div id="sidebar-2" class="sidebar-2">
            <div class="card border-right-primary border-bottom-primary shadow p-3">
                <div class="d-flex align-items-center">
                    <img id="sidebar-profile-image" src="" alt="avatar" class="rounded-circle img-fluid shadow"
                        style="width: 100px; height: 100px;">
                    <div>
                        <h2 id="sidebar-title" class="ml-4"></h2>
                        <div id="sidebar-contact-info" class="ml-4">
                            <i class="fa-regular fa-envelope mr-2"></i><span id="sidebar-email"
                                class="text-decoration-underline mb-1"></span>
                            @php
                                $mu_mobile = $detail->mu_mobile;
                                if (substr($mu_mobile, 0, 1) == '0') {
                                    $mu_mobile = '62' . substr($mu_mobile, 1);
                                }
                            @endphp
                            <a href="https://wa.me/{{ $mu_mobile  }}"><i class="fa-solid fa-phone mr-2 ml-2"></i><span
                                    id="sidebar-mobile" class="text-decoration-underline mb-1"></span></a>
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
                                        <input type="number" id="age" class="form-control" value="{{ $detail->tsd_umur }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="gender" class="mb-2">Gender</label>
                                        <input type="text" id="gender" class="form-control"
                                            value="{{ $detail->tsd_gender == 'L' ? 'Laki - Laki' : 'Perempuan' }}" readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="university" class="mb-2">University</label>
                                        <input type="text" id="university" class="form-control" value="{{ $detail->universitas }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="education" class="mb-2">Last Education</label>
                                        <input type="text" id="education" class="form-control" value="{{ $detail->education }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label for="joinNotice" class="mb-2">Join Notice Time</label>
                                        <input type="text" id="joinNotice" class="form-control" value="{{ $detail->join_notice }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="experience" class="mb-2">Work Experience</label>
                                        <input type="text" id="experience" class="form-control" value="{{ $detail->experience }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="major" class="mb-2">Majors</label>
                                        <input type="text" id="major" class="form-control" value="{{ $detail->jurusan }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="gpa" class="mb-2">GPA (Grade Point Average)</label>
                                        <input type="text" id="gpa" class="form-control" value="{{ $detail->tsd_gpa }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="salary" class="mb-2">Salary Expectation</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="salary" class="form-control" value="{{ $detail->formatted_salary }}"
                                        readonly>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="alamat" class="mb-2">Address</label>
                                <textarea id="alamat" class="form-control" style="resize: none; min-height: 100px;"
                                    disabled>{{ $detail->tsd_alamat }}</textarea>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="nav-resume" role="tabpanel" aria-labelledby="nav-resume-tab">
                        <div class="card-body p-4">
                            @if (!empty($detail->file_url))
                                @php
                                    $fileExtension = pathinfo($detail->file_url, PATHINFO_EXTENSION);
                                @endphp

                                @if (in_array($fileExtension, ['pdf']))
                                    <iframe src="{{ asset('storage/files/cv/' . $detail->file_url) }}" width="100%"
                                        height="600px"></iframe>
                                @else

                                    <a href="{{ asset('storage/files/cv/' . $detail->file_url) }}" target="_blank"
                                        class="btn btn-primary">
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
            @if ($detail->tja_active == 1)
                <div class="col-lg-12 text-end mb-4">
                    <button class="button btn btn-danger" data-job-id="{{ $detail->tja_job_id }}"
                        data-user-id="{{ $detail->tja_user_id }}">
                        <i class="fa-regular fa-thumbs-up" style="transform: rotate(180deg);"></i>&nbsp;Tidak Cocok
                    </button>
                    <button id="progressButton" class="button btn btn-primary m-3" data-job-id="{{ $detail->tja_job_id }}"
                        data-user-id="{{ $detail->tja_user_id }}">
                        <span id="progressText">Interview HC</span>&nbsp;
                        <i class="fa-regular fa-thumbs-up" aria-hidden="true"></i>
                    </button>
                </div>
            @endif
        </div>