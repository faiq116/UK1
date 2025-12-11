<?php
include '../../app.php';
include './show.php';

//hapus data
$qDelete = "DELETE FROM tb_petugas WHERE id_petugas = '$petugas->id_petugas'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

//cek apakah data berhasil dihapus atau tidak
if ($result) {
    echo "
        <script>
            alert('Data Berhasil Dihapus');
            window.location.href='../../pages/petugas/index.php';
        </script>    
    ";
} else {
    echo "
        <script>
            alert('Data Gagal Dihapus');
            window.location.href='../../pages/petugas/index.php';
        </script> 
    ";
}
