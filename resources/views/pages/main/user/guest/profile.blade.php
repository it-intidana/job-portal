@extends('layout.main')
@section('content')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class=" rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                <div class="card border-0 shadow mb-4 p-3">
                    <div class="s-body text-center mt-3">
                        <img src="{{ asset('images/default-profile.png') }}" alt="avatar"
                            class="rounded-circle img-fluid" style="width: 150px;">
                        <h5 class="mt-3 pb-0">{{ session('user_name') }}</h5>
                        <p class="text-muted mb-1 fs-6">Full Stack Developer</p>
                        <div class="d-flex justify-content-center mb-2">
                            <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button"
                                class="btn btn-primary">Change Profile Picture</button>
                        </div>
                    </div>
                </div>
                <div class="card account-nav border-0 shadow mb-4 mb-lg-0">
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush ">
                            <li class="list-group-item d-flex justify-content-between p-3">
                                <a href="{{ route('profile') }}"><i class="bi bi-person-fill m-2"></i>Profile</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between p-3">
                                <a href="account.html"><i class="bi bi-person-lines-fill m-2"></i>Account Detail</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <a href="job-applied.html"><i class="bi bi-clipboard2-check m-2"></i>Jobs Applied</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <a href="saved-jobs.html"><i class="bi bi-bookmarks m-2"></i>Saved Jobs</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    class="d-flex align-items-center">
                                    @csrf
                                    <button type="submit"
                                        class="btn p-0 m-0 d-flex align-items-center">
                                        <i class="bi bi-box-arrow-in-left m-2"></i> Log Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card border-0 shadow mb-4">
                    <div class="card-body  p-4">
                        <h3 class="fs-4 mb-1">My Profile</h3>
                        <div class="mb-4">
                            <label for="" class="mb-2">Name*</label>
                            <input type="text" placeholder="Enter Name" class="form-control"
                                value="{{ session('user_name') }}">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Email*</label>
                            <input type="text" placeholder="Enter Email" class="form-control"
                                value="{{ session('user_email') }}">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Designation*</label>
                            <input type="text" placeholder="Designation" class="form-control">
                        </div>
                        <div class="mb-4">
                            <label for="" class="mb-2">Mobile*</label>
                            <input type="text" placeholder="Mobile" class="form-control">
                        </div>
                    </div>
                    <div class="card-footer  p-4">
                        <button type="button" class="btn btn-primary">Update</button>
                    </div>
                </div>

                <form action="{{ url('/resetPass') }}" method="POST" id="resetPasswordForm">
                    @csrf
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body p-4">
                            <h3 class="fs-4 mb-1">Change Password</h3>
                            <div class="mb-4">
                                <label for="password_old" class="mb-2">Old Password*</label>
                                <input type="password" name="password_old" id="password_old" placeholder="Old Password"
                                    class="form-control" required>
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword1"
                                    style="position: absolute; top: 27%; right: 40px; cursor: pointer; transform: translateY(-50%); width: 30px;">
                            </div>
                            <div class="mb-4">
                                <label for="password" class="mb-2">New Password*</label>
                                <input type="password" name="password" id="password" placeholder="New Password"
                                    class="form-control" required>
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword2"
                                    style="position: absolute; top: 47%; right: 40px; cursor: pointer; transform: translateY(-50%); width: 30px;">
                            </div>
                            <div class="mb-4">
                                <label for="password_confirm" class="mb-2">Confirm Password*</label>
                                <input type="password" name="password_confirm" id="password_confirm"
                                    placeholder="Confirm Password" class="form-control" required>
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword3"
                                    style="position: absolute; top: 68%; right: 40px; cursor: pointer; transform: translateY(-50%); width: 30px;">
                            </div>
                        </div>
                        <div class="card-footer p-4">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#confirmModal">Update</button>
                        </div>
                    </div>
                </form>

                <!-- Modal Konfirmasi -->
                <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="confirmModalLabel">Confirm Password Change</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to change your password?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                                <button type="button" class="btn btn-primary" id="confirmUpdate">Yes</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- script -->
<script>
    document.getElementById('confirmUpdate').addEventListener('click', function () {
        document.getElementById('resetPasswordForm').submit();
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword1 = document.getElementById('togglePassword1');
        const togglePassword2 = document.getElementById('togglePassword2');
        const togglePassword3 = document.getElementById('togglePassword3');

        const passwordField1 = document.getElementById('password_old');
        const passwordField2 = document.getElementById('password');
        const passwordField3 = document.getElementById('password_confirm');

        togglePassword1.addEventListener('click', function () {
            const isPassword = passwordField1.getAttribute('type') === 'password';
            passwordField1.setAttribute('type', isPassword ? 'text' : 'password');
            this.src = isPassword ? '{{ asset("images/eye-off.png") }}' : '{{ asset("images/eye.png") }}';
        });

        togglePassword2.addEventListener('click', function () {
            const isPassword = passwordField2.getAttribute('type') === 'password';
            passwordField2.setAttribute('type', isPassword ? 'text' : 'password');
            this.src = isPassword ? '{{ asset("images/eye-off.png") }}' : '{{ asset("images/eye.png") }}';
        });

        togglePassword3.addEventListener('click', function () {
            const isPassword = passwordField3.getAttribute('type') === 'password';
            passwordField3.setAttribute('type', isPassword ? 'text' : 'password');
            this.src = isPassword ? '{{ asset("images/eye-off.png") }}' : '{{ asset("images/eye.png") }}';
        });
    });
</script>
@endsection