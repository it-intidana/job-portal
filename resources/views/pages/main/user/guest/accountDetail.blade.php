@extends('layout.main')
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
            @include('pages.main.user.guest.component.account')
            <form action="{{ url('/updateAccount') }}" method="POST" class="col-lg-9" id="updateAccountForm">
                @csrf
                <div>
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body  p-4">
                            <h3 class="fs-4 mb-1">Account Detail</h3>
                            <div class="mb-4">
                                <label for="" class="mb-2">Umur*</label>
                                <input type="number" name="umur" placeholder="Enter Umur" class="form-control"
                                    value="{{ $userDetail->tsd_umur ?? '' }}">
                            </div>
                            <div class="mb-4">
                                <label for="gender" class="mb-2">Jenis Kelamin*</label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="" selected disabled>Pilih Jenis Kelamin
                                    </option>
                                    <option value="L" {{ $userDetail && $userDetail->tsd_gender == 'L' ? 'selected' : '' }}>Laki - Laki</option>
                                    <option value="P" {{ $userDetail && $userDetail->tsd_gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="education" class="mb-2">Pendidikan Terakhir*</label>
                                <select name="education" id="education" class="form-control" required>
                                    <option value="" selected disabled>Pilih Pendidikan</option>
                                    @foreach($educations as $education)
                                        <option value="{{ $education->pc_fieldcd }}" {{ $userDetail && $userDetail->tsd_education == $education->pc_fieldcd ? 'selected' : '' }}>
                                            {{ $education->pc_descrip }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="married" class="mb-2">Status Menikah*</label>
                                <select name="married" id="married" class="form-control" required>
                                    <option value="" selected disabled>
                                        Pilih Status</option>
                                    @foreach($maritalStatuses as $status)
                                        <option value="{{ $status->pc_fieldcd }}" {{ $userDetail && $userDetail->tsd_married == $status->pc_fieldcd ? 'selected' : '' }}>
                                            {{ $status->pc_descrip }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="experience" class="mb-2">Work Experience*</label>
                                <select name="experience" id="experience" class="form-control" required>
                                    <option value="" selected disabled>Pilih Tahun</option>
                                    @foreach($experiences as $experience)
                                        <option value="{{ $experience->pc_fieldcd }}" {{ $userDetail && $userDetail->tsd_experience == $experience->pc_fieldcd ? 'selected' : '' }}>
                                            {{ $experience->pc_descrip }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="salary" class="mb-2">Ekspektasi Gaji*</label>
                                <input type="text" placeholder="Enter Salary" name="salary" id="salary"
                                    class="form-control"    
                                    value="{{ isset($userDetail) ? number_format((float) $userDetail->tsd_salary, 0, ',', '.') : '' }}"
                                    required>
                            </div>
                            <div class="mb-4">
                                <label for="alamat" class="mb-2">Alamat*</label>
                                <textarea name="alamat" id="alamat" placeholder="Enter Alamat" class="form-control"
                                    rows="5" required>{{ $userDetail->tsd_alamat ?? '' }}</textarea>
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
@endsection