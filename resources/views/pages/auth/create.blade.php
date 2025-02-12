@extends('layout.main.main')
@section('content')
<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-bottom-primary p-5">
                    <h1 class="h3">Register</h1>
                    <form action="{{ url('/registerAccount') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="" class="mb-2">Name <small class="text-danger mt-2">*</small></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="" class="mb-2">Email <small class="text-danger mt-2">*</small></label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="Enter Email"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="mb-2">Password <small class="text-danger mt-2">*</small></label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Enter Password" required>
                            <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                id="togglePassword1"
                                style="position: absolute; top: 61%; right: 60px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                        </div>

                        <div class="mb-3">
                            <label for="password_confirm" class="mb-2">Confirm Password <small class="text-danger mt-2">*</small></label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                                placeholder="Enter Password" required>
                            <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                id="togglePassword2"
                                style="position: absolute; top: 77%; right: 60px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                        </div>
                        <button class="btn btn-primary mt-2">Register</button>
                    </form>
                </div>
                <div class="mt-4 text-center">
                    <p>Have an account? <a href="{{ route('login') }}">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword1 = document.getElementById('togglePassword1');
        const togglePassword2 = document.getElementById('togglePassword2');

        const passwordField1 = document.getElementById('password');
        const passwordField2 = document.getElementById('password_confirm');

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
    });
</script>
@endsection