@extends('layout.main.main')
@section('content')
<section class="section-5">
    <div class="container my-5">
        <div class="py-lg-2">&nbsp;</div>
        <div class="row d-flex justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-bottom-primary p-5">
                    <h1 class="h3">Forgot Password</h1>
                    <form id="forgot-password-form" action="{{ url('/forgot-user-password') }}" method="POST">
                    @csrf
                        <div class="mb-3">
                            <label for="" class="mb-2">Email <small class="text-danger mt-2">*</small></label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="example@example.com">
                        </div> 
                        <div class="justify-content-between d-flex">
                        <button class="btn btn-primary mt-2">Submit</button>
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
<div id="loading-overlay">
    <div class="loading-spinner"></div>
</div>
@endsection
@section('script')
<script>
$(document).ready(function () {
    $("#forgot-password-form").submit(function (event) {
        event.preventDefault();
        $("#loading-overlay").css("display", "flex");

        let formData = $(this).serialize();

        $.ajax({
            url: $(this).attr('action'),
            type: "POST",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]').val()
            },
            success: function (response) {
                $("#loading-overlay").hide();
                Swal.fire({
                    title: "Sukses!",
                    text: "Password baru telah dikirim ke email Anda",
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(() => {
                    location.reload();
                });
            },
            error: function (xhr) {
                $("#loading-overlay").hide();
                let errorMessage = "Terjadi kesalahan, silakan coba lagi!";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    title: "Gagal!",
                    text: errorMessage,
                    icon: "error",
                    confirmButtonText: "Coba Lagi"
                });
            }
        });
    });
});
</script>
@endsection