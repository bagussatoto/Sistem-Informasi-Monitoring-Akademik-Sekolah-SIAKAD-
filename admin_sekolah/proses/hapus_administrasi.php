<?php 
	include_once("koneksi.php");
	include_once(__DIR__ . "/../../includes/audit_helper.php");
	session_start();



					$id        	   = $_GET['id'];
					
					
         $sql =mysqli_query($conn,"DELETE from tb_pembayaran WHERE id_pembayaran='$id'")or die(mysqli_error());
								

if ($sql) {
	catat_log($conn, 'HAPUS', 'Keuangan & SPP', 'Menghapus transaksi pembayaran ID: ' . $id);
	echo "
	<script>
	  alert('Data Berhasil Dihapus');
	  window.location = '../data_administrasi.php';
	</script>
	";
}

elseif(!$sql){

	echo "
	<script>
	  alert('Data Gagal Dihapus');
	  window.location = '../data_administrasi.php';
	</script>
	";	
}							


      
         									
	
 ?>