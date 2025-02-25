@extends('layout.main.main')
@section('content')
    <section class="section-5 bg-2">
        <div class="container py-5">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                            <li class="breadcrumb-item active">Account Detail</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                @include('pages.main.user.component.account')
                <form action="{{ url('/updateAccount') }}" method="POST" enctype="multipart/form-data" class="col-lg-9"
                    id="updateAccountForm">
                    @csrf
                    <div>
                        <div class="card border-bottom-primary shadow mb-4">
                            <div class="card-body p-4">
                                <h3 class="fs-4 mb-1">Account Detail</h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="" class="mb-2">Age <small class="text-danger mt-2">*</small></label>
                                            <input type="number" name="umur" placeholder="Enter Age" class="form-control"
                                                value="{{ $userDetail->tsd_umur ?? '' }}" required>
                                        </div>
                                        <div class="mb-4">
                                            <label for="gender" class="mb-2">Gender<small
                                                    class="text-danger mt-2">*</small></label>
                                            <select name="gender" id="gender" class="form-control" required>
                                                <option value="" selected disabled>Select Gender
                                                </option>
                                                <option value="L" {{ $userDetail && $userDetail->tsd_gender == 'L' ? 'selected' : '' }}>Laki - Laki</option>
                                                <option value="P" {{ $userDetail && $userDetail->tsd_gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label for="education" class="mb-2">Last Education <small
                                                    class="text-danger mt-2">*</small></label>
                                            <select name="education" id="education" class="form-control" required>
                                                <option value="" selected disabled>Select Education</option>
                                                @foreach($educations as $education)
                                                    <option value="{{ $education->pc_fieldcd }}" {{ $userDetail && $userDetail->tsd_education == $education->pc_fieldcd ? 'selected' : '' }}>
                                                        {{ $education->pc_descrip }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label for="joinNotice" class="mb-2">Join Notice Time <small
                                                    class="text-danger mt-2">*</small></label>
                                            <select name="joinNotice" id="joinNotice" class="form-control" required>
                                                <option value="" selected disabled>
                                                    Select Time</option>
                                                @foreach($maritalStatuses as $status)
                                                    <option value="{{ $status->pc_fieldcd }}" {{ $userDetail && $userDetail->tsd_join_notice == $status->pc_fieldcd ? 'selected' : '' }}>
                                                        {{ $status->pc_descrip }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label for="experience" class="mb-2">Work Experience <small
                                                    class="text-danger mt-2">*</small></label>
                                            <select name="experience" id="experience" class="form-control" required>
                                                <option value="" selected disabled>Select Experience</option>
                                                @foreach($experiences as $experience)
                                                    <option value="{{ $experience->pc_fieldcd }}" {{ $userDetail && $userDetail->tsd_experience == $experience->pc_fieldcd ? 'selected' : '' }}>
                                                        {{ $experience->pc_descrip }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label for="salary" class="mb-2">Salary Expectation <small
                                                    class="text-danger mt-2">*</small></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="text" placeholder="Enter Salary" name="salary" id="salary"
                                                    class="form-control"
                                                    value="{{ isset($userDetail) ? number_format((float) $userDetail->tsd_salary, 0, ',', '.') : '' }}"
                                                    required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="alamat" class="mb-2">Alamat <small
                                            class="text-danger mt-2">*</small></label>
                                    <textarea name="alamat" id="alamat" placeholder="Enter Alamat" class="form-control"
                                        style="resize: none; min-height: 100px;"
                                        required>{{ $userDetail->tsd_alamat ?? '' }}</textarea>
                                </div>
                                <div class="mb-4">
                                    <label for="cv" class="mb-2">Dokumen CV <small
                                            class="text-danger mt-2">*</small></label>
                                    <input type="file" id="fileInput" class="form-control" name="cv" accept=".pdf" required>

                                    @if (!empty($userFile))
                                        <div class="input-group mt-2">
                                            <input type="text" class="form-control" value="{{ $userFile->tf_filename }}"
                                                disabled>
                                            <a class="btn btn-primary" target="_blank"
                                                href="{{ url('download-cv/' . $userFile->tf_id) }}">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger"
                                                onclick="confirmDelete('{{ $userFile->tf_id }}')">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer p-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- form delete -->
    <form id="deleteForm" action="{{ route('deleteCV') }}" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="file_id" id="fileId">
    </form>

    <!-- script -->
    <script>
        const salaryInput = document.getElementById('salary');

        salaryInput.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '');
            this.value = new Intl.NumberFormat('id-ID').format(value);
        });

        salaryInput.addEventListener('blur', function () {
            if (this.value === '') {
                this.value = '0';
            }
        });
    </script>
    <script>
        function confirmDelete(fileId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "File CV ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Isi input hidden dengan file ID
                    document.getElementById('fileId').value = fileId;

                    // Submit form delete
                    document.getElementById('deleteForm').submit();
                }
            });
        }
    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#historyJob'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection