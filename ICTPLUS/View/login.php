<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <script src="../../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" href="../../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../css/loginadmin.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="../../img/logo.png" alt="" width="100">
        </div>
        <h2>CÔNG NGHỆ ĐIỆN TỬ ICTPLUS</h2>
        <form action="" method="post">
            <div class="mb-3">
                <label for="tk" class="form-label fw-bold">Tài khoản</label>
                <input type="text" class="form-control" id="tk" name="tk" placeholder="Nhập tài khoản" required>
            </div>
            <div class="mb-3">
                <label for="mk" class="form-label fw-bold">Mật khẩu</label>
                <div class="position-relative">
                    <input type="password" class="form-control pe-5" id="mk" name="mk" placeholder="Nhập mật khẩu" required>
                    <i class="far fa-eye position-absolute" id="eye-icon"
                        style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #6c757d;"></i>
                </div>
                <div class="forgot-password">
                    <a href="#">Quên mật khẩu</a>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Đăng nhập</button>
            <div class="signup">
                <p>Chưa có tài khoản - <a href="">Đăng ký ngay</a></p>
            </div>
        </form>
    </div>
    <script>
        const passwordInput = document.getElementById('mk');
        const eyeIcon = document.getElementById('eye-icon');

        eyeIcon.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>
</body>

</html>