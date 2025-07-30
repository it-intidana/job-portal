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
                                <label for="password" class="mb-2">Password <small
                                        class="text-danger mt-2">*</small></label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Enter Password" required>
                                    <span class="input-group-text bg-transparent" style="cursor: pointer;">
                                        <img src="{{ asset('images/eye.png') }}" alt="Show Password"
                                            class="eye-icon toggle-password" data-target="password" style="width: 20px;">
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirm" class="mb-2">Confirm Password <small
                                        class="text-danger mt-2">*</small></label>
                                <div class="input-group">
                                    <input type="password" name="password_confirm" id="password_confirm"
                                        class="form-control" placeholder="Confirm Password" required>
                                    <span class="input-group-text bg-transparent" style="cursor: pointer;">
                                        <img src="{{ asset('images/eye.png') }}" alt="Show Password"
                                            class="eye-icon toggle-password" data-target="password_confirm"
                                            style="width: 20px;">
                                    </span>
                                </div>
                            </div>
                            <small class="text-danger mt-2">* Notes :</small><small class="mt-2">
                                <br>1. Password minimal 8 karakter<br>
                                2. Password harus mengandung huruf besar, huruf kecil, dan spesial karakter. <br>
                                Contoh: Indonesia123!</small> <br>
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
            document.querySelectorAll('.toggle-password').forEach(function (icon) {
                icon.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    const passwordField = document.getElementById(targetId);
                    const isPassword = passwordField.type === 'password';

                    passwordField.type = isPassword ? 'text' : 'password';
                    this.src = isPassword ?
                        '{{ asset("images/eye-off.png") }}' :
                        '{{ asset("images/eye.png") }}';
                });
            });
        });
    </script>
@endsection