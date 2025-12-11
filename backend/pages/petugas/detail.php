<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<!-- Content -->
<div class="row mt-4">
    <div class="col-10 mx-auto">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <!-- Header -->
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-person-badge-fill me-2 text-white"></i> Detail Data Petugas
                </h5>
                
            </div>

            <!-- Body -->
            <div class="card-body bg-secondary text-white">
                <?php include '../../actions/petugas/show.php'; ?>

                <form>
                    <div class="mb-3">
                        <label for="namaInput" class="form-label fw-semibold">Nama Petugas</label>
                        <input type="text" class="form-control bg-dark text-white border-0 rounded-3 shadow-sm"
                            id="namaInput" value="<?= htmlspecialchars($petugas->nama_petugas) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="usernameInput" class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control bg-dark text-white border-0 rounded-3 shadow-sm"
                            id="usernameInput" value="<?= htmlspecialchars($petugas->username) ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="passwordInput" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password"
                                class="form-control bg-dark text-white border-0 rounded-start-3 shadow-sm"
                                id="passwordInput" value="<?= htmlspecialchars($petugas->password) ?>" disabled>
                            <button class="btn btn-outline-danger border-0 rounded-end-3" type="button" id="togglePassword">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="levelInput" class="form-label fw-semibold">Level</label>
                        <select class="form-select bg-dark text-white border-0 rounded-3 shadow-sm" id="levelInput" disabled>
                            <option value="administrator" <?= $petugas->level == 'administrator' ? 'selected' : '' ?>>Administrator</option>
                            <option value="petugas" <?= $petugas->level == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="./index.php" class="btn btn-outline-light rounded-pill px-4 shadow-sm">
                            <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const togglePassword = document.querySelector("#togglePassword");
    const passwordInput = document.querySelector("#passwordInput");
    const toggleIcon = document.querySelector("#toggleIcon");

    togglePassword.addEventListener("click", function() {
        const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);

        // Ganti ikon
        toggleIcon.classList.toggle("bi-eye");
        toggleIcon.classList.toggle("bi-eye-slash");
    });
</script>

<style>
    html,
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }
</style>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>