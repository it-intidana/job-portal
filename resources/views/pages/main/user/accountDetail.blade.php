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
                                                <option value="L" {{ $userDetail && $userDetail->tsd_gender == 'L' ? 'selected' : '' }}>Male</option>
                                                <option value="P" {{ $userDetail && $userDetail->tsd_gender == 'P' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label for="university" class="mb-2">University <small
                                                    class="text-danger mt-2">*</small></label>
                                            <input type="text" id="university" placeholder="Enter University"
                                                class="form-control" autocomplete="off" value="{{ $universityName ?? '' }}"
                                                required>
                                            <input type="hidden" name="university_id" id="university_id"
                                                value="{{ $userDetail->tsd_university ?? '' }}">
                                            <span><small class="text-danger mt-2">* Notes: choose a university from the
                                                    options</small></span>

                                            <ul id="university-list" class="list-group position-absolute w-100"
                                                style="max-height: 200px; overflow-y: auto; display: none; z-index: 1000;max-width: fit-content">
                                            </ul>

                                            <div id="loading-university" class="text-muted text-center mt-1"
                                                style="display: none;">
                                                Loading...</div>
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
                                        <div class="mb-4 position-relative">
                                            <label for="majors" class="mb-2">Majors <small
                                                    class="text-danger mt-2">*</small></label>
                                            <input type="text" id="majors" placeholder="Enter Majors" class="form-control"
                                                autocomplete="off" value="{{ $majorName ?? '' }}" required>
                                            <input type="hidden" name="majors_id" id="majors_id"
                                                value="{{ $userDetail->tsd_major ?? '' }}">
                                            <span><small class="text-danger mt-2">* Notes: choose a major from the
                                                    options</small></span>

                                            <ul id="majors-list" class="list-group position-absolute w-100"
                                                style="max-height: 200px; overflow-y: auto; display: none; z-index: 1000;">
                                            </ul>

                                            <div id="loading" class="text-muted text-center mt-1" style="display: none;">
                                                Loading...</div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="gpa" class="mb-2">GPA (Grade Point Average) <small
                                                    class="text-danger mt-2">*</small></label>
                                            <input type="text" id="gpa" name="gpa" placeholder="Enter GPA"
                                                class="form-control" value="{{ $userDetail->tsd_gpa ?? '' }}" required>
                                        </div>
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
                                    <div class="mb-4">
                                        <label for="alamat" class="mb-2">Address <small
                                                class="text-danger mt-2">*</small></label>
                                        <textarea name="alamat" id="alamat" placeholder="Enter Address" class="form-control"
                                            style="resize: none; min-height: 100px;"
                                            required>{{ $userDetail->tsd_alamat ?? '' }}</textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label for="cv" class="mb-2">Document CV <small
                                                class="text-danger mt-2">*</small></label>
                                        <input type="file" id="fileInput" class="form-control" name="cv" accept=".pdf">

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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    <script>
        document.getElementById('gpa').addEventListener('input', function (e) {
            let input = e.target.value;

            input = input.replace(/\./g, ',');

            if (!/^\d*,?\d*$/.test(input)) {
                e.target.value = input.slice(0, -1);
                return;
            }

            let parts = input.split(',');
            let integerPart = parts[0];
            let decimalPart = parts[1] || '';

            if (integerPart.length > 1 || parseInt(integerPart) > 4) {
                e.target.value = '4,00';
                return;
            }

            if (decimalPart.length > 2) {
                e.target.value = `${integerPart},${decimalPart.slice(0, 2)}`;
                return;
            }

            let gpaValue = parseFloat(input.replace(',', '.'));
            if (gpaValue > 4.00) {
                e.target.value = '4,00';
                return;
            }

            e.target.value = input;
        });
    </script>
    <script>
        $(document).ready(function () {
            $("#university").on("keyup", function () {
                let query = $(this).val();
                let list = $("#university-list");
                let loading = $("#loading-university");

                if (query.length > 1) {
                    loading.show();
                    list.hide();

                    $.ajax({
                        url: "/search-university",
                        type: "GET",
                        data: { q: query },
                        success: function (data) {
                            list.empty();
                            loading.hide();

                            if (data.length > 0) {
                                data.slice(0, 10).forEach(function (item) {
                                    list.append(`<li class="list-group-item list-group-item-action" data-id="${item.univ_id}">${item.nama_universitas}</li>`);
                                });
                                list.show();
                            } else {
                                list.hide();
                            }
                        }
                    });
                } else {
                    list.empty().hide();
                    loading.hide();
                }
            });

            $(document).on("click", "#university-list li", function () {
                const selectedText = $(this).text();
                const selectedId = $(this).data("id");

                $("#university").val(selectedText);
                $("#university_id").val(selectedId);
                $("#university-list").hide();
            });


            $(document).click(function (e) {
                if (!$(e.target).closest("#university").length && !$(e.target).closest("#university-list").length) {
                    $("#university-list").hide();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $("#majors").on("keyup", function () {
                let query = $(this).val();
                let list = $("#majors-list");
                let loading = $("#loading");

                if (query.length > 1) {
                    loading.show();
                    list.hide();

                    $.ajax({
                        url: "/search-majors",
                        type: "GET",
                        data: { q: query },
                        success: function (data) {
                            list.empty();
                            loading.hide();

                            if (data.length > 0) {
                                data.slice(0, 10).forEach(function (item) {
                                    list.append(`<li class="list-group-item list-group-item-action" data-id="${item.jurusan_id}">${item.nama_jurusan}</li>`);
                                });
                                list.show();
                            } else {
                                list.hide();
                            }
                        }
                    });
                } else {
                    list.empty().hide();
                    loading.hide();
                }
            });

            $(document).on("click", "#majors-list li", function () {
                const selectedText = $(this).text();
                const selectedId = $(this).data("id");

                $("#majors").val(selectedText);
                $("#majors_id").val(selectedId);
                $("#majors-list").hide();
            });


            $(document).click(function (e) {
                if (!$(e.target).closest("#majors").length && !$(e.target).closest("#majors-list").length) {
                    $("#majors-list").hide();
                }
            });
        });
    </script>
@endsection