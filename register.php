<!DOCTYPE html>  
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - First Living</title>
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
        <div class="card p-4 shadow-sm" style="max-width: 500px; width: 100%; background-color: #FFF;">
            <h2 class="card-title text-center mb-4" style="color: #6B4E38;">Sign Up</h2>
            
            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-warning text-center">
                    <?php
                        if ($_GET['pesan'] == "password_tidak_sama") {
                            echo "Password dan Konfirmasi Password tidak sama";
                        } elseif ($_GET['pesan'] == "username_sudah_ada") {
                            echo "Username sudah terdaftar";
                        } elseif ($_GET['pesan'] == "registrasi_gagal") {
                            echo "Registrasi gagal, coba lagi";
                        }
                    ?>
                </div>
            <?php endif; ?>

            <form action="register_proses.php" method="POST">
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <span class="input-group-text togglePassword" data-target="password" style="cursor:pointer;">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required>
                        <span class="input-group-text togglePassword" data-target="konfirmasi_password" style="cursor:pointer;">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="register" class="btn py-2" style="background-color: #6B4E38; color: #FFF;">Sign Up</button>
                    <a href="index.php" class="btn btn-outline-secondary py-2 d-flex justify-content-center align-items-center">Kembali ke Home</a>
                </div>
                <p class="text-center mt-3">Sudah punya akun? <a href="login.php" style="color: #6B4E38;">Sign In di sini</a></p>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.togglePassword').forEach(el => {
            el.addEventListener("click", function () {
                const target = document.querySelector("#" + this.getAttribute("data-target"));
                const type = target.getAttribute("type") === "password" ? "text" : "password";
                target.setAttribute("type", type);
                this.querySelector("i").classList.toggle("bi-eye");
                this.querySelector("i").classList.toggle("bi-eye-slash");
            });
        });
    </script>
</body>
</html>