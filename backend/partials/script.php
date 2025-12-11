<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
</div>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../template.admin/lib/chart/chart.min.js"></script>
<script src="../../template.admin/lib/easing/easing.min.js"></script>
<script src="../../template.admin/lib/waypoints/waypoints.min.js"></script>
<script src="../../template.admin/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="../../template.admin/lib/tempusdominus/js/moment.min.js"></script>
<script src="../../template.admin/lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="../../template.admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<script>
    // Fungsi format rupiah
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    const hargaInput = document.getElementById('harga_awalInput');
    const hargaHidden = document.getElementById('harga_awalHidden');

    hargaInput.addEventListener('input', function() {
        // Ambil angka mentah (hapus semua kecuali digit)
        let value = this.value.replace(/\D/g, '');
        if (value) {
            // Set ke hidden input (supaya ke DB angkanya bersih)
            hargaHidden.value = value;

            // Tampilkan ke user dalam format Rupiah
            this.value = formatRupiah(value);
        } else {
            hargaHidden.value = '';
            this.value = '';
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx1 = document.getElementById('barangChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
            datasets: [{
                label: 'Barang Masuk',
                data: [5, 7, 3, 10, 8, 6], // dummy data
                backgroundColor: '#ff512f'
            }]
        }
    });

    const ctx2 = document.getElementById('penawaranChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"],
            datasets: [{
                label: 'Jumlah Penawaran',
                data: [12, 19, 8, 15, 22, 30], // dummy data
                borderColor: '#dd2476',
                fill: false
            }]
        }
    });
</script>

<!-- Template Javascript -->
<script src="../../template.admin/js/main.js"></script>
</body>

</html>