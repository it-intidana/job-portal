@extends('layout.dashboard.main_dashboard')
@section('content')
<div class="container-fluid">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit User</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('user.update', $user->mu_id) }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="" class="mb-2">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" value="{{ $user->mu_name ?? '' }}"
                                    rqeuired>
                            </div>
                            <div class="mb-3">
                                <label for="" class="mb-2">Email</label>
                                <input type="text" name="email" id="email" class="form-control"
                                    placeholder="Enter Email" value="{{ $user->mu_email ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="mb-2">Password</label>
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter Password">
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword1"
                                    style="position: absolute; top: 19%; right: 30px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="mb-2">Confirm Password</label>
                                <input type="password" name="password_confirm" id="password_confirm"
                                    class="form-control" placeholder="Enter Confirm Password">
                                <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                    id="togglePassword2"
                                    style="position: absolute; top: 51%; right: 30px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                                <small class="text-danger mt-2">* Notes :</small><small class="mt-2"> <br>1. Password
                                    minimal 8 karakter<br>
                                    2. Password harus mengandung huruf besar, huruf kecil, dan spesial karakter. <br>
                                    Contoh: BPRintidana123!</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 text-end">
                        <button type="submit" class="btn btn-outline-primary mt-2 mr-1">Submit</button>
                        <a href="{{route('user.list')}}" class="btn btn-outline-secondary mt-2">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('script')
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
@endsection