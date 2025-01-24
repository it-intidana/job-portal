<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 30px; background-color: #f5f5f5;">
    <div style="max-width: 600px; margin: auto; background-color: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;">
        <div style="background-color: #007bff; padding: 20px; color: white; text-align: center; font-size: 20px;">
            Forgot Password Notification
        </div>

        <div style="text-align: center; margin-top: 20px;">
            <img src="https://bprintidana.co.id/wp-content/uploads/2021/12/logo-intidana-baru-1.png" alt="BPR Intidana Logo" style="width: 50%;">
        </div>

        <!-- Content -->
        <div style="padding-left: 20px; padding-right: 20px; padding-bottom: 20px;">
            <p>Halo, <strong>{{ $name }}</strong>,</p>
            <p>Kami telah mereset password akun Anda. Berikut adalah password baru Anda:</p>
            <div style="text-align: center; margin: 20px;">
                <span style="font-size: 20px; font-weight: bold; color: #007bff; background-color: #f1f1f1; padding: 10px; border-radius: 5px; display: inline-block;">
                    {{ $password }}
                </span>
            </div>
            <p>Silakan login menggunakan password baru ini. Jangan lupa untuk mengganti password setelah login.</p>
        </div>

        <!-- Footer -->
        <div style="background-color: #f8f9fa; padding: 10px; font-size: 12px; color: #777; text-align: center;">
            Jika Anda tidak meminta reset password, harap abaikan email ini.
        </div>
    </div>
</body>
</html>
