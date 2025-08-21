<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - First Living</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="desain.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#fff; margin:0; padding:0; }
        header h1 { font-size:1.75rem; font-weight:700; color:#6B4E38; }
        .menu-btn { font-size:1.2rem; padding:6px 10px; }
        footer p { margin:0; }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card p-4 shadow-sm" style="max-width: 400px; width: 100%; background-color: #FFF;">
            <h2 class="card-title text-center mb-4" style="color: #6B4E38;">Sign In</h2>
            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "gagal") {
                    echo "<div class=\"alert alert-danger text-center\" role=\"alert\">Sign In gagal! username dan password salah!</div>";
                } else if ($_GET['pesan'] == "logout") {
                    echo "<div class=\"alert alert-success text-center\" role=\"alert\">Anda telah berhasil logout.</div>";
                } else if ($_GET['pesan'] == "belum_login") {
                    echo "<div class=\"alert alert-warning text-center\" role=\"alert\">Anda harus Sign In untuk mengakses halaman admin.</div>";
                } else if ($_GET['pesan'] == "registrasi_berhasil") {
                    echo "<div class=\"alert alert-success text-center\" role=\"alert\">Registrasi berhasil! Silakan Sign In.</div>";
                }
            }
            ?>
            <form action="login_proses.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <span class="input-group-text" id="togglePassword" style="cursor:pointer;">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="login" class="btn" style="background-color: #6B4E38; color: #FFF;">Sign In</button>
                </div>
                <p class="text-center mt-3">Belum punya akun? <a href="register.php" style="color: #6B4E38;">Sign Up di sini</a></p>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");
        togglePassword.addEventListener("click", function () {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.querySelector("i").classList.toggle("bi-eye");
            this.querySelector("i").classList.toggle("bi-eye-slash");
        });
    </script>
</body>
</html>