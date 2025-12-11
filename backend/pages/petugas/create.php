<?php
include '../../partials/header.php';
include '../../partials/sidebar.php';
include '../../partials/navbar.php';
?>

<div class="container-fluid pt-4 px-4">
      <div class="row">
            <div class="col-10 mx-auto">
                  <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                        style="background: rgba(30,30,30,0.95); backdrop-filter: blur(12px);">

                        <!-- Header -->
                        <div class="card-header border-0 text-white py-4 d-flex align-items-center"
                              style="background: linear-gradient(135deg, #3a3a3a 0%, #000000 100%);">
                              <h4 class="mb-0 fw-bold d-flex align-items-center">
                                    <i class="bi bi-person-plus-fill me-2 text-danger"></i> Tambah Data Petugas
                              </h4>
                        </div>

                        <!-- Body -->
                        <div class="card-body text-white p-4">
                              <form action="../../actions/petugas/store.php" method="POST">

                                    <!-- Nama -->
                                    <div class="mb-3">
                                          <label for="namaInput" class="form-label fw-semibold">Nama Petugas</label>
                                          <input type="text" name="nama_petugas" id="namaInput" required
                                                class="form-control modern-input"
                                                placeholder="Masukkan nama petugas">
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                          <label for="usernameInput" class="form-label fw-semibold">Email</label>
                                          <input type="email" name="username" id="usernameInput" required
                                                class="form-control modern-input"
                                                placeholder="Masukkan email">
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-3">
                                          <label for="passwordInput" class="form-label fw-semibold">Password</label>
                                          <div class="position-relative">
                                                <input type="password" name="password" id="passwordInput" required
                                                      class="form-control modern-input pe-5"
                                                      placeholder="Masukkan password">
                                                <i class="bi bi-eye-slash-fill toggle-password" id="togglePassword"></i>
                                          </div>
                                    </div>

                                    <!-- Level -->
                                    <div class="mb-3">
                                          <label for="levelInput" class="form-label fw-semibold">Level</label>
                                          <select name="level" id="levelInput" required class="form-select modern-input">
                                                <option value="">Pilih Role</option>
                                                <option value="administrator">Administrator</option>
                                                <option value="petugas">Petugas</option>
                                          </select>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="d-flex justify-content-end mt-4">
                                          <button type="submit" name="tombol"
                                                class="btn btn-gradient px-4 py-2 rounded-pill shadow-sm me-2 text-white">
                                                <i class="bi bi-save me-1"></i> Simpan
                                          </button>
                                          <a href="./index.php"
                                                class="btn btn-outline-light px-4 py-2 rounded-pill shadow-sm">
                                                <i class="bi bi-x-circle me-1"></i> Batal
                                          </a>
                                    </div>
                              </form>
                        </div>
                  </div>
            </div>
      </div>
</div>

<!-- Custom Style -->
<style>
      body {
            background: linear-gradient(135deg, #1c1c1c, #2e2e2e);
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f5f5f5;
      }

      .modern-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: #fff;
            padding: 10px 14px;
            transition: all 0.3s ease;
      }

      .modern-input:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ff4b2b;
            box-shadow: 0 0 8px rgba(255, 75, 43, 0.6);
            outline: none;
      }

      .modern-input::placeholder {
            color: rgba(255, 255, 255, 0.7) !important;
      }

      .toggle-password {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            font-size: 18px;
      }

      .toggle-password:hover {
            color: #fff;
      }

      .btn-gradient {
            background: linear-gradient(135deg, #ff4b2b, #ff1c1c);
            border: none;
            color: #fff;
            transition: all 0.3s ease;
      }

      .btn-gradient:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
      }
</style>

<script>
      const togglePassword = document.getElementById("togglePassword");
      const passwordInput = document.getElementById("passwordInput");

      togglePassword.addEventListener("click", function() {
            const type = passwordInput.type === "password" ? "text" : "password";
            passwordInput.type = type;
            this.classList.toggle("bi-eye-fill");
            this.classList.toggle("bi-eye-slash-fill");
      });
</script>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>