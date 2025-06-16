@extends('layout.dashboard.main_dashboard')
@section('content')
<div class="container mt-5 mb-5">
    <div class="col-sm-12 mb-3">
        <a href="{{route('job.list')}}"><i class="fa fa-arrow-left" aria-hidden="true"></i> &nbsp;Kembali</a>
    </div>
    <div class="progress-container">
        <ul class="progress-steps">
            <li class="active" data-step="1">Klasifikasi</li>
            <li data-step="2">Jenis Iklan</li>
            <li data-step="3">Tulis</li>
            <li data-step="4">Kelola</li>
        </ul>
        <div class="progress-2">
            <div id="progressBar" class="progress-bar-2"></div>
        </div>
    </div>

    <form action="{{ route('job.saveDuplicate', $job->mj_id) }}" method="POST" id="multiStepForm" class="mt-5">
        @csrf
        <div class="step" id="step1">
            <div class="card border-bottom-primary shadow mb-5">
                <div class="card-header">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold">Klasifikasikan Peran Anda</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="font-weight-bold" for="jobTitle">Nama Jabatan</label>
                        <input type="text" name="title" class="form-control" id="jobTitle"
                            placeholder="Masukkan nama jabatan" value="{{ $job->mj_title }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="location">Lokasi Penempatan</label>
                        <select name="location" class="form-control" id="location">
                            <option value="">Select Location</option>
                            @foreach($jobLocation as $location)
                                <option value="{{ $location->pc_fieldcd }}" {{ $job->mj_location == $location->pc_fieldcd ? 'selected' : '' }}>{{ $location->pc_descrip }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold">Status Karyawan</label>
                        @foreach($jobType as $jobTipe)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jobType"
                                    id="jobType{{ $jobTipe->pc_fieldcd }}" value="{{ $jobTipe->pc_fieldcd }}"
                                    {{$job->mj_type_job == $jobTipe->pc_fieldcd ? 'checked' : ''}}>
                                <label class="form-check-label" for="jobType{{ $jobTipe->pc_fieldcd }}">
                                    {{ $jobTipe->pc_descrip }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="gaji">Kisaran Gaji</label>
                        <p class="text-muted">
                            Masukkan kisaran gaji untuk ditawarkan ke kandidat. Jika gaji memiliki jumlah yang pasti,
                            masukkan jumlah yang sama di kedua kolom.
                        </p>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label>Minimal Gaji</label>
                                <input type="text" name="gajiStart" class="form-control" id="gajiStart"
                                    placeholder="Masukkan gaji minimal"
                                    value="{{ number_format($job->mj_gaji_start, 0, ',', '.') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label>Maksimal Gaji</label>
                                <input type="text" name="gajiEnd" class="form-control" id="gajiEnd"
                                    placeholder="Masukkan gaji maksimal"
                                    value="{{ number_format($job->mj_gaji_end, 0, ',', '.') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold">Tampilkan upah di lowongan</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="showGaji" id="showGaji-1" value="1"
                                {{$job->mj_gaji_show == 1 ? 'checked' : ''}}>
                            <label class="form-check-label" for="showGaji-1">
                                Tampilkan gaji
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="showGaji" id="showGaji-2" value="0"
                                {{$job->mj_gaji_show == 0 ? 'checked' : ''}}>
                            <label class="form-check-label" for="showGaji-2">
                                Sembunyikan gaji
                            </label>
                        </div>
                    </div>

                    <div class="col-sm-12 text-end mt-2">
                        <button type="button" class="btn btn-primary next-step">Selanjutnya</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="step d-none" id="step2">
            <div class="card border-bottom-primary shadow mb-5">
                <div class="card-header">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold">Jenis Iklan</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="font-weight-bold" for="category">Kategori Pekerjaan</label>
                        <select name="category" class="form-control" id="" required>
                            <option value="">Select Category</option>
                            @foreach($jobCategory as $category)
                                <option value="{{ $category->pc_fieldcd }}" {{ $job->mj_category == $category->pc_fieldcd ? 'selected' : '' }}>
                                    {{ $category->pc_descrip }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="category">Minimal Pengalaman</label>
                        <select name="experience" class="form-control" id="" required>
                            <option value="">Select Experience</option>
                            @foreach($jobExperience as $experience)
                                <option value="{{ $experience->pc_fieldcd }}" {{ $job->mj_experience == $experience->pc_fieldcd ? 'selected' : '' }}>
                                    {{ $experience->pc_descrip }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="gaji">Tanggal Lowongan</label>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label>Tanggal Awal</label>
                                <input type="date" name="startDate" class="form-control" id="startDate"
                                    value="{{$job->mj_start_date}}" required>
                            </div>
                            <div class="col-md-6">
                                <label>Tanggal Akhir</label>
                                <input type="date" name="endDate" class="form-control" id="endDate" value="{{$job->mj_end_date}}" 
                                    placeholder="Pilih tanggal akhir lowongan" min="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 text-end mt-2">
                        <button type="button" class="btn btn-secondary prev-step mr-1">Kembali</button>
                        <button type="button" class="btn btn-primary next-step">Selanjutnya</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="step d-none" id="step3">
            <div class="card border-bottom-primary shadow mb-5">
                <div class="card-header">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold">Tulis Iklan</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="font-weight-bold" for="description">Deskripsi Pekerjaan</label>
                        <textarea class="form-control" id="description" name="description"
                            placeholder="Masukkan deskripsi pekerjaan">{{$job->mj_description}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="responsibility">Tugas & Tanggung Jawab</label>
                        <textarea class="form-control" id="responsibility" name="responsibility"
                            placeholder="Masukkan responsibilitas pekerjaan">{{$job->mj_responsibility}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="kualifikasi">Kualifikasi</label>
                        <textarea class="form-control" id="kualifikasi" name="kualifikasi"
                            placeholder="Masukkan kualifikasi kandidat">{{$job->mj_kualifikasi}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="font-weight-bold" for="benefit">Benefit</label>
                        <textarea class="form-control" id="benefit" name="benefit"
                            placeholder="Masukkan benefits">{{$job->mj_benefits}}</textarea>
                    </div>
                    <div class="col-sm-12 text-end mt-2">
                        <button type="button" class="btn btn-secondary prev-step mr-1">Kembali</button>
                        <button type="button" class="btn btn-primary next-step">Selanjutnya</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="step d-none" id="step4">
            <div class="card border-bottom-primary shadow mb-5">
                <div class="card-header">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold">Kelola</h6>
                    </div>
                </div>
                <div class="card-body">
                    <p>Pastikan semua data yang dimasukkan sudah benar.</p>
                    <div class="col-sm-12 text-end mt-2">
                        <button type="button" class="btn btn-secondary prev-step mr-1">Kembali</button>
                        <button type="submit" name="action" value="A" class="btn btn-warning mr-1">Draft</button>
                        <button type="submit" name="action" value="B" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let currentStep = 1;
        const totalSteps = 4;

        function showStep(step) {
            document.querySelectorAll('.step').forEach((el) => el.classList.add('d-none'));
            document.getElementById(`step${step}`).classList.remove('d-none');

            let percentage = ((step - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progressBar').style.width = percentage + '%';

            const steps = document.querySelectorAll('.progress-steps li');
            steps.forEach((item, index) => {
                if (index < step) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        }

        document.querySelectorAll('.next-step').forEach((btn) => {
            btn.addEventListener('click', function () {
                if (currentStep < totalSteps) {
                    currentStep++;
                    showStep(currentStep);
                }
            });
        });

        document.querySelectorAll('.prev-step').forEach((btn) => {
            btn.addEventListener('click', function () {
                if (currentStep > 1) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });

        showStep(currentStep);
    });
</script>
<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
    ClassicEditor
        .create(document.querySelector('#responsibility'))
        .catch(error => {
            console.error(error);
        });
    ClassicEditor
        .create(document.querySelector('#kualifikasi'))
        .catch(error => {
            console.error(error);
        });
    ClassicEditor
        .create(document.querySelector('#benefit'))
        .catch(error => {
            console.error(error);
        });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        function formatRupiah(input) {
            let angka = input.value.replace(/\./g, ""); // Hapus titik lama
            let formatted = angka.replace(/\B(?=(\d{3})+(?!\d))/g, "."); // Tambahkan titik setiap 3 angka
            input.value = formatted;
        }

        document.getElementById("gajiStart").addEventListener("input", function () {
            formatRupiah(this);
        });

        document.getElementById("gajiEnd").addEventListener("input", function () {
            formatRupiah(this);
        });
    });
</script>
@endsection