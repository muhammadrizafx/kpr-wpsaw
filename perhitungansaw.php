
	<?php
	include "koneksi.php";

	$i=0;
	
$query = "SELECT * from tbl_alternatif";
	$hasil = mysql_query($query);
	while ($data = mysql_fetch_row($hasil)){
	$id[$i]= $data[0];
	$nama[$i]= $data[1];
	$c1[$i]= $data[2];
	$c2[$i]= $data[3];
	$c3[$i]= $data[4];
	$c4[$i]= $data[5];
	$c5[$i]= $data[6];
	$c6[$i]= $data[7];
	$pc1[$i]= pow($data[2],2);
	$pc2[$i]= pow($data[3],2);
	$pc3[$i]= pow($data[4],2);
	$pc4[$i]= pow($data[5],2);
	$pc5[$i]= pow($data[6],2);
	$pc6[$i]= pow($data[7],2);


	
	$i++;
	}
	
 
   
   	$w="delete from tbl_rangkingsaw";
	mysql_query($w)or die(mysql_error());
	
	
	$data=mysql_query("SELECT min(k1) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k1 = $d[0];
	$data=mysql_query("SELECT max(k2) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k2 = $d[0];
	$data=mysql_query("SELECT max(k3) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k3 = $d[0];
	$data=mysql_query("SELECT min(k4) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k4 = $d[0];
	$data=mysql_query("SELECT min(k5) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k5 = $d[0];
	$data=mysql_query("SELECT min(k6) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k6 = $d[0];
	
$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($data = mysql_fetch_array($result)) {   
 $nama = $data[1];
 $s1 = $data[2];
 $s2 = $data[3];
 $s3 = $data[4];
 $s4 = $data[5];
 $s5 = $data[6];
 $s6 = $data[7];

 
$c1= $k1/$s1;
$c2 =$s2/$k2;
$c3= $s3/$k3;
$c4= $k4/$s4;
$c5= $k5/$s5;
$c6= $k6/$s6;

 
$nilaiakhir= ($c1*0.16)+($c2*0.2)+($c3*0.16)+($c4*0.2)+($c5*0.12)+($c6*0.16);


	$tampil=mysql_query("SELECT * FROM tbl_rangkingsaw");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "P000".$kodeid;
	}else{
		$autoid="P0001";
	}
	
	mysql_query("INSERT INTO tbl_rangkingsaw VALUES('$autoid','$nama','$nilaiakhir')");

 }
	


//for($i=0; $i<count($nilaip1); $i++){
//$nilaia[$i]=$dm[$i]/($dp[$i]+$dm[$i]);
//mysql_query("INSERT INTO tbl_rankingsaw VALUES('$id[$i]','$nama[$i]','$nilaia[$i]')");
//};




