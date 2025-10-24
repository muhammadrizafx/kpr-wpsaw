<?php
include "koneksi.php";
mysql_query("Delete from tbl_prediksi");
mysql_query("Delete from tbl_rangking");
mysql_query("Delete from tbl_rangkingsaw");
include "perhitungansaw.php";
$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($user_data = mysql_fetch_array($result)) {         
        $id=$user_data['no_id'];
		$nama=$user_data['nama'];
        $n1=$user_data['k1'];
        $n2=$user_data['k2'];    
		$n3=$user_data['k3'];
		$n4=$user_data['k4'];
		$n5=$user_data['k5'];
		$n6=$user_data['k6'];
     
		$hasil =(pow($n1,0.16))*(pow($n2,0.2))*(pow($n3,0.16))*(pow($n4,0.2))*(pow($n5,-0.12))*(pow($n6,-0.16));
	//	echo "$hasil";
	
	mysql_query("INSERT INTO tbl_prediksi VALUES('$id','$nama','$hasil')");

    }
$result = mysql_query("SELECT sum(nilai_rangking) FROM tbl_prediksi");
$data = mysql_fetch_array($result);
$pembagi= $data[0];

$result = mysql_query("SELECT count(*) from tbl_prediksi");
$data = mysql_fetch_array($result);
$jumlah= $data[0];


$sql=mysql_query("SELECT * FROM tbl_prediksi ");
	while ($r=mysql_fetch_array($sql)){
	
	$items[]= array(
			'no_id' => $r['no_id'],
			'nama_lokasi' => $r['nama_lokasi'],
			$kalkulasi = $r['nilai_rangking']/$pembagi,
			'hasil' => $kalkulasi
			
				
	);
		
		$sl = "insert into tbl_rangking values('$r[no_id]','$r[nama_lokasi]','$kalkulasi')";
		@mysql_query($sl);
	}
 echo "<h2>PERHITUNGAN WEIGHT PRODUCT</h2>";
	
$result = mysql_query("SELECT * FROM tbl_rangking order by nilai_rangking desc");
?>


    <table width='50%' border=1>
 
    <tr>
        <th>No ID</th><th>Nama</th> <th>Nilai</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data['no_id']."</td>";
        echo "<td align=center>".$user_data['nama_lokasi']."</td>";
        echo "<td align=center>".$user_data['nilai_rangking']."</td>";    
	
    }
    ?>
    </table>
<?php


$result = mysql_query("SELECT * FROM tbl_rangkingsaw order by nilai desc");
?>

<h2>PERHITUNGAN SAW</h2>


    <table width='50%' border=1>
 
    <tr>
        <th>No ID</th><th>Nama</th> <th>Nilai</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data['no_id']."</td>";
        echo "<td align=center>".$user_data['nama']."</td>";
        echo "<td align=center>".$user_data['nilai']."</td>";    
	echo "</tr>";
    }
    ?>
    </table>