@extends('layout.dashboard.main_dashboard')
@section('content')
<div class="container mt-5">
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

    <form id="multiStepForm" class="mt-5">
        <div class="step" id="step1">
            <div class="card border-bottom-primary shadow mb-5">
                <div class="card-header">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold">Klasifikasikan Peran Anda</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="jobTitle">Jabatan</label>
                        <input type="text" class="form-control" id="jobTitle" placeholder="Masukkan nama jabatan">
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
                        <label for="location">Lokasi</label>
                        <input type="text" class="form-control" id="location" placeholder="Masukkan lokasi">
                    </div>
                    <div class="col-sm-12 text-end mt-2">
                        <button type="button" class="btn btn-secondary prev-step">Kembali</button>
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
                        <label for="description">Deskripsi Pekerjaan</label>
                        <textarea class="form-control" id="description"
                            placeholder="Masukkan deskripsi pekerjaan"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="responsibility">Responsibilitas Pekerjaan</label>
                        <textarea class="form-control" id="responsibility"
                            placeholder="Masukkan responsibilitas pekerjaan"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="kualifikasi">Kualifikasi</label>
                        <textarea class="form-control" id="kualifikasi"
                            placeholder="Masukkan kualifikasi kandidat"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="benefit">Benefits</label>
                        <textarea class="form-control" id="benefit" placeholder="Masukkan benefits"></textarea>
                    </div>
                    <div class="col-sm-12 text-end mt-2">
                        <button type="button" class="btn btn-secondary prev-step">Kembali</button>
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
                        <button type="button" class="btn btn-secondary prev-step">Kembali</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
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
@endsection