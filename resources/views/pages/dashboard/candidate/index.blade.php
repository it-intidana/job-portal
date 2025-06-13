@extends('layout.dashboard.main_dashboard')
@section('content')
    <div class="container-fluid">
        <div class="col-sm-12 mb-3">
            <a href="{{route('job.list')}}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Kembali</a>
        </div>
        <div class="row">
            <!-- job information -->
            <div class="col-lg-12">
                <div class="card shadow mb-3">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Job Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6><b>Title :</b> {{ $job->mj_title }}</h6>
                                <h6><b>Location :</b> {{ $job->location }}</h6>
                                <h6><b>Type Job :</b> {{ $job->job_type }}</h6>
                            </div>
                            <div class="col-md-6">
                                <h6><b>Category :</b> {{ $job->category }}</h6>
                                <h6><b>Salary :</b> @if ($job->mj_gaji_start == $job->mj_gaji_end)
                                    Rp{{ number_format($job->mj_gaji_start, 0, ".", ".") }}
                                @else

                                        Rp{{ number_format($job->mj_gaji_start, 0, ".", ".") }} -
                                        Rp{{ number_format($job->mj_gaji_end, 0, ".", ".") }}
                                    @endif

                                </h6>
                                <h6><b>Published :</b> {{date('d/m/y', strtotime($job->mj_start_date))}} -
                                    {{date('d/m/y', strtotime($job->mj_end_date))}}
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- candidate list -->
            <div class="col-lg-12">
                <div class="card shadow mb-3 p-3">
                    <div class="card-header">
                        <!-- candidate -->
                        <ul class="nav nav-tabs" id="candidateTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="screening-tab" data-bs-toggle="tab" href="#screening"
                                    role="tab">Screening</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="interview-hc-tab" data-bs-toggle="tab" href="#interview-hc"
                                    role="tab">Interview
                                    HC</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="interview-user-tab" data-bs-toggle="tab" href="#interview-user"
                                    role="tab">Interview User</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="offering-letter-tab" data-bs-toggle="tab" href="#offering-letter"
                                    role="tab">Offering Letter</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="rejection-candidate-tab" data-bs-toggle="tab"
                                    href="#rejection-candidate" role="tab">Rejection Candidate</a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content" id="candidateTabContent">
                        <!-- Screening Tab -->
                        <div class="tab-pane fade show active" id="screening" role="tabpanel">
                            @include('pages.dashboard.candidate.component.candidate_table', ['candidates' => $screening, 'tableId' => 'datatable_screening'])
                        </div>

                        <!-- Interview HC Tab -->
                        <div class="tab-pane fade" id="interview-hc" role="tabpanel">
                            @include('pages.dashboard.candidate.component.candidate_table', ['candidates' => $interviewHC, 'tableId' => 'datatable_interview_hc'])
                        </div>

                        <!-- Interview User Tab -->
                        <div class="tab-pane fade" id="interview-user" role="tabpanel">
                            @include('pages.dashboard.candidate.component.candidate_table', ['candidates' => $interviewUser, 'tableId' => 'datatable_interview_user'])
                        </div>

                        <!-- Offering Letter Tab -->
                        <div class="tab-pane fade" id="offering-letter" role="tabpanel">
                            @include('pages.dashboard.candidate.component.candidate_table', ['candidates' => $offeringLetter, 'tableId' => 'datatable_offering_letter'])
                        </div>

                        <!-- Rejection Candidate Tab -->
                        <div class="tab-pane fade" id="rejection-candidate" role="tabpanel">
                            @include('pages.dashboard.candidate.component.candidate_table', ['candidates' => $rejectionCandidate, 'tableId' => 'datatable_rejection_candidate'])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($screening->merge($interviewHC)->merge($interviewUser)->merge($offeringLetter)->merge($rejectionCandidate) as $item)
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
                                $mu_mobile = $item->mu_mobile;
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
                                        <input type="number" id="age" class="form-control" value="{{ $item->tsd_umur }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="gender" class="mb-2">Gender</label>
                                        <input type="text" id="gender" class="form-control"
                                            value="{{ $item->tsd_gender == 'L' ? 'Laki - Laki' : 'Perempuan' }}" readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="university" class="mb-2">University</label>
                                        <input type="text" id="university" class="form-control" value="{{ $item->universitas }}"
                                            readonly>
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
                                        <label for="major" class="mb-2">Majors</label>
                                        <input type="text" id="major" class="form-control" value="{{ $item->jurusan }}"
                                            readonly>
                                    </div>
                                    <div class="mb-4">
                                        <label for="gpa" class="mb-2">GPA (Grade Point Average)</label>
                                        <input type="text" id="gpa" class="form-control" value="{{ $item->tsd_gpa }}"
                                            readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="salary" class="mb-2">Salary Expectation</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="salary" class="form-control" value="{{ $item->formatted_salary }}"
                                        readonly>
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
                                    <iframe src="{{ asset('storage/files/cv/' . $item->file_url) }}" width="100%"
                                        height="600px"></iframe>
                                @else

                                    <a href="{{ asset('storage/files/cv/' . $item->file_url) }}" target="_blank"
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
            @if ($item->tja_active == 1)
            <div class="col-lg-12 text-end mb-4">
                <button class="button btn btn-danger" data-job-id="{{ $item->tja_job_id }}"
                    data-user-id="{{ $item->tja_user_id }}">
                    <i class="fa-regular fa-thumbs-up" style="transform: rotate(180deg);"></i>&nbsp;Tidak Cocok
                </button>
                <button id="progressButton" class="button btn btn-primary m-3" data-job-id="{{ $item->tja_job_id }}"
                    data-user-id="{{ $item->tja_user_id }}">
                    <span id="progressText">Interview HC</span>&nbsp;
                    <i class="fa-regular fa-thumbs-up" aria-hidden="true"></i>
                </button>
            </div>
            @endif
        </div>
    @endforeach

    @section('script')
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script>
            $(document).ready(function () {
                function initializeDataTable(tableId) {
                    const table = $(`#${tableId}`);
                    if (table.length) {
                        const headerCount = table.find('thead th').length;
                        const bodyCount = table.find('tbody tr:first-child td').length;

                        if (headerCount === bodyCount && table.find('tbody tr').length > 0) {
                            table.DataTable({
                                "paging": true,
                                "searching": true,
                                "ordering": true,
                                "info": true
                            });
                        }
                    }
                }

                initializeDataTable('datatable_screening');
                initializeDataTable('datatable_interview_hc');
                initializeDataTable('datatable_interview_user');
                initializeDataTable('datatable_offering_letter');
                initializeDataTable('datatable_rejection_candidate');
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

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const progressButton = document.getElementById("progressButton");
                const progressText = document.getElementById("progressText");
                const tabs = document.querySelectorAll("#candidateTab .nav-link");

                function updateButtonText(activeTab) {
                    switch (activeTab) {
                        case "screening":
                            progressText.textContent = "Interview HC";
                            progressButton.disabled = false;
                            break;
                        case "interview-hc":
                            progressText.textContent = "Interview User";
                            progressButton.disabled = false;
                            break;
                        case "interview-user":
                            progressText.textContent = "Offering Letter";
                            progressButton.disabled = false;
                            break;
                        case "offering-letter":
                            progressText.textContent = "Sudah Selesai";
                            progressButton.disabled = true;
                            break;
                        case "rejection-candidate":
                            progressText.textContent = "Rejection Candidate";
                            progressButton.disabled = true;
                            break;
                    }
                }

                tabs.forEach((tab) => {
                    tab.addEventListener("click", function () {
                        const activeTab = this.getAttribute("href").replace("#", "");
                        updateButtonText(activeTab);
                    });
                });

                const activeTab = document.querySelector("#candidateTab .nav-link.active").getAttribute("href").replace("#", "");
                updateButtonText(activeTab);
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const progressButtons = document.querySelectorAll(".btn-primary");
                const rejectButtons = document.querySelectorAll(".btn-danger");

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

                function getCandidateData(button) {
                    return {
                        jobId: button?.getAttribute("data-job-id") || null,
                        userId: button?.getAttribute("data-user-id") || null
                    };
                }

                function handleProgressUpdate(event) {
                    const button = event.currentTarget;
                    const { jobId, userId } = getCandidateData(button);

                    if (!jobId || !userId) {
                        console.error("Job ID atau User ID tidak ditemukan!");
                        return;
                    }

                    Swal.fire({
                        title: "Konfirmasi",
                        text: "Apakah anda yakin ingin melanjutkan ke tahap selanjutnya?",
                        icon: "info",
                        showCancelButton: true,
                        confirmButtonText: "Ya, lanjutkan",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch(`/candidate/progress/${jobId}/${userId}`, {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": csrfToken,
                                    "Content-Type": "application/json"
                                }
                            })
                                .then(() => {
                                    Swal.fire("Sukses!", "Progress berhasil diperbarui!", "success").then(() => {
                                        location.reload();
                                    });
                                })
                                .catch(() => {
                                    Swal.fire("Error!", "Terjadi kesalahan saat memperbarui progress.", "error");
                                });
                        }
                    });
                }

                function handleRejectCandidate(event) {
                    const button = event.currentTarget;
                    const { jobId, userId } = getCandidateData(button);

                    if (!jobId || !userId) {
                        console.error("Job ID atau User ID tidak ditemukan!");
                        return;
                    }

                    Swal.fire({
                        title: "Tolak Kandidat?",
                        text: "Kandidat akan dihapus dari daftar aktif!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Ya, tolak",
                        cancelButtonText: "Batal"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch(`/candidate/reject/${jobId}/${userId}`, {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": csrfToken,
                                    "Content-Type": "application/json"
                                }
                            })
                                .then(() => {
                                    Swal.fire("Ditolak!", "Kandidat berhasil ditolak!", "success").then(() => {
                                        location.reload();
                                    });
                                })
                                .catch(() => {
                                    Swal.fire("Error!", "Terjadi kesalahan saat menolak kandidat.", "error");
                                });
                        }
                    });
                }

                progressButtons.forEach(button => {
                    button.addEventListener("click", handleProgressUpdate);
                });

                rejectButtons.forEach(button => {
                    button.addEventListener("click", handleRejectCandidate);
                });
            });
        </script>
    @endsection
@endsection