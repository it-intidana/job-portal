@extends('layout.main.main')
@section('content')
    <section class="section-5">
        <div class="container my-5">
            <div class="py-lg-2">&nbsp;</div>
            <div class="row d-flex justify-content-center">
                <div class="col-md-5">
                    <div class="ex-page-content text-center">
                        <h5 style="color: rgb(0 64 157)">PLEASE VERIFY YOUR EMAIL ADDRESS</h5>
                        <img src="{{asset('images/email.png')}}" alt="logo-email" style="height: 200px; width: auto">
                    </div>
                    <div class="card shadow border-bottom-primary p-5">
                        <h5>Enter the code from your email</h5>
                        <form action="{{ url('/verify-user-email') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="" class="mb-2">Verification Code<span class="text-danger"> <small
                                            class="text-danger mt-2">*</small></span></label>
                                <input type="number" name="verification_code" id="verification_code" class="form-control"
                                    placeholder="Enter Code">
                            </div>
                            <div class="justify-content-between d-flex">
                                <button class="btn btn-primary mt-2">Verify</button>
                            </div>
                        </form>
                    </div>
                    <div class="mt-4 text-center">
                        <p>
                            Didn't receive a code?
                            <button id="resend-btn" class="btn btn-link" onclick="resendCode()" disabled>
                                Resend Code (<span id="countdown">01:00</span>)
                            </button>
                        </p>
                    </div>
                </div>
            </div>
            <div class="py-lg-5">&nbsp;</div>
        </div>
    </section>
    <div id="loading-overlay">
        <div class="loading-spinner"></div>
    </div>
    <script>
        let countdownTimer;
        let isCountdownActive = false;

        function startCountdown(duration) {
            let timeLeft = duration;
            const countdownElement = document.getElementById('countdown');
            const resendButton = document.getElementById('resend-btn');

            resendButton.disabled = true;
            isCountdownActive = true;

            countdownTimer = setInterval(() => {
                let minutes = Math.floor(timeLeft / 60);
                let seconds = timeLeft % 60;
                countdownElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

                if (timeLeft <= 0) {
                    clearInterval(countdownTimer);
                    resendButton.disabled = false;
                    countdownElement.textContent = 'Resend';
                    isCountdownActive = false;
                }
                timeLeft--;
            }, 1000);
        }

        function resendCode() {
            if (isCountdownActive) return;

            $("#loading-overlay").css("display", "flex");

            fetch("{{ url('/resend-verify-email') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
            })
                .then(response => response.json())
                .then(data => {
                    $("#loading-overlay").hide();

                    if (data.message) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Kode verifikasi telah dikirim!',
                            text: 'Periksa inbox atau spam email anda',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });
                        startCountdown(60);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: data.error,
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'Tutup'
                        });
                    }
                })
                .catch(error => {
                    $("#loading-overlay").hide();

                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan!',
                        text: 'Gagal mengirim kode verifikasi. Silakan coba lagi.',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                });
        }

        startCountdown(60);
    </script>
@endsection