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

    <div id="overlay-2" class="overlay-2" onclick="hideSidebar()"></div>
    <div id="sidebar-2" class="sidebar-2"></div>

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
            $(document).ready(function () {
                // Event delegation untuk tombol detail kandidat
                $(document).on('click', '.show-candidate-detail', function (e) {
                    e.preventDefault();
                    var candidateId = $(this).data('id');

                    $.get('/candidate/detail/' + candidateId, function (data) {
                        var $tempDiv = $('<div>').html(data);
                        $('#overlay-2').show();
                        $('#sidebar-2').html($tempDiv.find('#sidebar-2').html()).show();
                    });
                });

                window.hideSidebar = function () {
                    $('#overlay-2').hide();
                    $('#sidebar-2').hide();
                }
            });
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
                // Fungsi untuk handle API request
                async function handleApiRequest(url, method, data) {
                    try {
                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(data)
                        });

                        return await response.json();
                    } catch (error) {
                        console.error('Error:', error);
                        return { success: false, message: 'Terjadi kesalahan jaringan' };
                    }
                }

                // Fungsi untuk handle progress
                async function handleProgress(event) {
                    const button = event.currentTarget;
                    const jobId = button.dataset.jobId;
                    const userId = button.dataset.userId;

                    const result = await Swal.fire({
                        title: 'Konfirmasi',
                        text: 'Apakah anda yakin ingin melanjutkan ke tahap selanjutnya?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Lanjutkan',
                        cancelButtonText: 'Batal'
                    });

                    if (result.isConfirmed) {
                        const response = await handleApiRequest('/api/candidate/progress', 'POST', {
                            job_id: jobId,
                            user_id: userId
                        });

                        if (response.success) {
                            await Swal.fire('Berhasil!', response.message, 'success');
                            location.reload();
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    }
                }

                // Fungsi untuk handle reject
                async function handleReject(event) {
                    const button = event.currentTarget;
                    const jobId = button.dataset.jobId;
                    const userId = button.dataset.userId;

                    const result = await Swal.fire({
                        title: 'Tolak Kandidat?',
                        text: 'Kandidat akan dihapus dari daftar aktif!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Tolak',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#dc3545'
                    });

                    if (result.isConfirmed) {
                        const response = await handleApiRequest('/api/candidate/reject', 'POST', {
                            job_id: jobId,
                            user_id: userId
                        });

                        if (response.success) {
                            await Swal.fire('Ditolak!', response.message, 'success');
                            location.reload();
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    }
                }

                // Event delegation untuk tombol yang di-load secara dinamis
                $(document).on('click', '.btn-danger[data-job-id][data-user-id]', handleReject);
                $(document).on('click', '#progressButton[data-job-id][data-user-id]', handleProgress);

                // Untuk tombol yang sudah ada saat page load
                document.querySelectorAll('.btn-danger[data-job-id][data-user-id]').forEach(btn => {
                    btn.addEventListener('click', handleReject);
                });

                document.querySelectorAll('#progressButton[data-job-id][data-user-id]').forEach(btn => {
                    btn.addEventListener('click', handleProgress);
                });
            });
        </script>
    @endsection
@endsection