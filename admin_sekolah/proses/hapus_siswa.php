<?php 
	include_once("koneksi.php");
	include_once(__DIR__ . "/../../includes/audit_helper.php");
	session_start();


					$id        	   = $_GET['id'];
					$npsn					 = $_SESSION['npsn'];
					
         $sql =mysqli_query($conn,"DELETE from tb_siswa WHERE nipd='$id' and npsn='$npsn'");
								

if ($sql) {
	catat_log($conn, 'HAPUS', 'Data Siswa', 'Menghapus data siswa NIPD: ' . $id);
	echo "
	<script>
	  alert('Data Berhasil Dihapus');
	  window.location = '../data_siswa.php';
	</script>
	";
}

else{

	echo "
	<script>
	  alert('Data Gagal Dihapus Data Sedang Digunakan');
	  window.location = '../data_siswa.php';
	</script>
	";	
}							


      
         									
	
 ?>