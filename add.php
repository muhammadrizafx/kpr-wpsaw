<html>
<head>
	<title>Tambah</title>
</head>
 
<body>
	<a href="library.php">Go to Menu</a>
	<br/><br/>
 
	<form action="add.php" method="post" name="form1">
		<table width="25%" border="0">
			<tr> 
				<td>Nama </td>
				<td><input type="text" name="nama"></td>
			</tr>
			
			<tr> 
			<td>Luas Tanah</td>
				<td>
				<select name="luastanah">  
				 <option value="">Silahkan Pilih</option>  
				 <option value="1">> 24 m2</option>  
				 <option value="2">25 m2 - 36 m2	2</option>  
				 <option value="3">37 m2 - 45 m2	3</option>  
				 <option value="4">46 m2 - 54 m2</option>  
				 <option value="5">55 m2 - 60 m2	5</option>  
				 <option value="6">61 m2 - 70 m2	6</option>  
				 <option value="7">71 m2 - 120 m2	7</option>  
				 
				 
				 </select>  
				</td>
			</tr>
				<tr> 
			<td>Jenis Bangunan</td>
				<td>
				<select name="jenisbangunan">  
				 <option value="1">Tipe 21/24	1</option>  
				 <option value="2">Tipe 36</option>  
				 <option value="3">Tipe 45</option>  
				 <option value="4">Tipe 54</option>  
				 <option value="5">Tipe 60</option>  
				 <option value="6">Tipe 70</option>  
				 <option value="7">Tipe 120</option>  
				
				 </select>  
				</td>
			</tr>
			
		
			
		<tr>
			<td>Akses Jalan Raya</td>
				<td>
				<select name="aksesjalan">  
				 <option value="1">Tanah</option>  
				 <option value="2">Sertu</option>  
				 <option value="3">Paving Blok</option>  
				 <option value="4">Beton</option>  
				 <option value="5">Aspal</option>  
							 </select>  
				</td>
			</tr>
			
		
		
		<tr>
			<td>Jenis Sumber air</td>
				<td>
				<select name="jenisair">  
				 <option value="1">Sumur Gali</option>   
				 <option value="2">Sumur Bor</option>  
				 <option value="3">PDAM</option>  
			

				 </select>  
				</td>
			</tr>
			
		<tr>
			<td>akses Rumah Sakit</td>
				<td>
				<select name="aksesrumahsakit">  
				 <option value="5"> < sumur bor </option>  
				 <option value="4">1 - 2 km </option>  
				 <option value="3">2 - 4 km </option>  
				 <option value="2">4 - 8 km</option>  
				 <option value="1">> 8 km</option>  
			

				 </select>  
				</td>
			</tr>
				
			<tr>
			<td>Jarak Pusat Pasar</td>
				<td>
				<select name="jarakpusatpasar">  
				 <option value="1">> 4 km</option>  
				 <option value="2">2 - 4 km</option>  
				 <option value="3">1- 2 km</option>  
				 <option value="4">500 - 1 km</option>  
				 <option value="5">< 500 km</option>  
				

				 </select>  
				</td>
			</tr>
		
			
			<tr> 
				<td></td>
				<td><input type="submit" name="Submit" value="Add"></td>
			</tr>
		</table>
	</form>
	
	<?php
 
	// Check If form submitted, insert form data into users table.
	if(isset($_POST['Submit'])) {
		$luastanah = $_POST['luastanah'];
		$jenisbangunan = $_POST['jenisbangunan'];
		$aksesjalan = $_POST['aksesjalan'];
		$jenisair = $_POST['jenisair'];
		$aksesrumahsakit = $_POST['aksesrumahsakit'];
		$nama = $_POST['nama'];
		$jarakpusatpasar = $_POST['jarakpusatpasar'];

		
		
	include "koneksi.php";
				
	$tampil=mysql_query("SELECT * FROM tbl_alternatif");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "A".$kodeid;
	}else{
		$autoid="A1";
	}
	
	mysql_query("INSERT INTO tbl_alternatif VALUES('$autoid','$nama','$luastanah','$jenisbangunan','$aksesjalan','$jenisair','$aksesrumahsakit','$jarakpusatpasar')");
	
		include "koneksi.php";
		// Insert user data into table
	//	mysql_query("INSERT INTO tbl_lokasi VALUES('$autoid','$nama_lokasi','$jarak_lokasi','$jumlah_spot','$transportasi','$waktu','$biaya_lokasi','$tema')");
		
		// Show message when user added
		header("Location:library.php");
		//echo "User added successfully. <a href='library.php'>View Menu</a>";
	}
	?>
</body>
</html>