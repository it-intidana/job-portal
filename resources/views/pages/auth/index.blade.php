@extends('layout.main.main')
@section('content')
<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-bottom-primary p-5">
                    <h1 class="h3">Login</h1>
                    <form action="{{ url('/login') }}" method="POST">
                    @csrf
                        <div class="mb-3">
                            <label for="" class="mb-2">Email <small class="text-danger mt-2">*</small></label>
                            <input type="text" name="email" id="email" class="form-control" placeholder="example@example.com">
                        </div> 
                        <div class="mb-3">
                            <label for="" class="mb-2">Password <small class="text-danger mt-2">*</small></label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter Password">
                            <img src="{{ asset('images/eye.png') }}" alt="Show Password" class="eye-icon"
                                id="togglePassword1"
                                style="position: absolute; top: 66%; right: 60px; cursor: pointer; transform: translateY(-50%); width: 25px;">
                        </div> 
                        <div class="justify-content-between d-flex">
                        <button class="btn btn-primary mt-2">Login</button>
                            <a href="{{url('/forgot-password')}}" class="mt-3">Forgot Password?</a>
                        </div>
                    </form>                    
                </div>
                <div class="mt-4 text-center">
                    <p>Do not have an account? <a  href="{{ route('register') }}">Register</a></p>
                </div>
            </div>
        </div>
        <div class="py-lg-5">&nbsp;</div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword1 = document.getElementById('togglePassword1');

        const passwordField1 = document.getElementById('password');        

        togglePassword1.addEventListener('click', function () {
            const isPassword = passwordField1.getAttribute('type') === 'password';
            passwordField1.setAttribute('type', isPassword ? 'text' : 'password');
            this.src = isPassword ? '{{ asset("images/eye-off.png") }}' : '{{ asset("images/eye.png") }}';
        });
    });
</script>
@endsection