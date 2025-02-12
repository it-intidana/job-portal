@extends('layout.main.main')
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
            @include('pages.main.user.component.account')
            <div class="col-lg-9">
                <form action="{{ url('/update-profile') }}" method="POST" id="updateProfileForm">
                    @csrf
                    <div class="card border-bottom-primary shadow mb-4">
                        <div class="card-body p-4">
                            <h3 class="fs-4 mb-1">My Profile</h3>
                            <div class="mb-4">
                                <label for="" class="mb-2">Name <small class="text-danger mt-2">*</small></label>
                                <input type="text" name="name" placeholder="Enter Name" class="form-control"
                                    value="{{  $user->mu_name ?? '' }}" required>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Email <small class="text-danger mt-2">*</small></label>
                                <input type="text" name="email" placeholder="Enter Email" class="form-control"
                                    value="{{  $user->mu_email ?? '' }}" required>
                            </div>
                            <div class="mb-4">
                                <label for="" class="mb-2">Mobile <small class="text-danger mt-2">*</small></label>
                                <input type="number" name="mobile" placeholder="Mobile" class="form-control"
                                value="{{ $user->mu_mobile ?? '' }}">
                            </div>
                        </div>
                        <div class="card-footer  p-4">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>

                <form action="{{ url('/resetPass') }}" method="POST" id="resetPasswordForm">
                    @csrf
                    <div class="card border-bottom-primary shadow mb-4">
                        <div class="card-body p-4">
                            <h3 class="fs-4 mb-1">Change Password</h3>
                            <div class="mb-4">
                                <label for="password_old" class="mb-2">Old Password <small class="text-danger mt-2">*</small></label>
                                <input type="password" name="password_old" id="password_old" placeholder="Old Password"
                                    class="form-control" required>
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword1"
                                    style="position: absolute; top: 27%; right: 40px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                            </div>
                            <div class="mb-4">
                                <label for="password" class="mb-2">New Password <small class="text-danger mt-2">*</small></label>
                                <input type="password" name="password" id="password" placeholder="New Password"
                                    class="form-control" required>
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword2"
                                    style="position: absolute; top: 47%; right: 40px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                            </div>
                            <div class="mb-4">
                                <label for="password_confirm" class="mb-2">Confirm Password <small class="text-danger mt-2">*</small></label>
                                <input type="password" name="password_confirm" id="password_confirm"
                                    placeholder="Confirm Password" class="form-control" required>
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword3"
                                    style="position: absolute; top: 68%; right: 40px; cursor: pointer; transform: translateY(-50%); width: 25px;">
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