<?php
// Create database connection using config file
include_once("koneksi.php");
 
// Fetch all users data from database
$result = mysql_query("SELECT * FROM tbl_alternatif");
?>
 
<html>
<head>    
    <title>Homepage</title>
</head>
 
<body>

<a href="add.php">Add New</a><br/><br/>
 
    <table width='80%' border=0>
 
    <tr>
        <th>No ID</th>  <th>Nama</th> <th>Luas Tanah</th><th>Jenis Bangunan</th><th>Akses Jalan Raya</th><th>Jenis Sumber Air</th><th>Akses Rumah Sakit</th><th>Jarak Pusat Pasar</th>
    </tr>
    <?php  
    while($user_data = mysql_fetch_array($result)) {         
        
		echo "<tr>";
        echo "<td align=center>".$user_data['no_id']."</td>";
        echo "<td align=center>".$user_data['nama']."</td>";
        echo "<td align=center>".$user_data['k1']."</td>";    
		echo "<td align=center>".$user_data['k2']."</td>";
        echo "<td align=center>".$user_data['k3']."</td>"; 
        echo "<td align=center>".$user_data['k4']."</td>"; 
        echo "<td align=center>".$user_data['k5']."</td>"; 
        echo "<td align=center>".$user_data['k6']."</td>"; 

		 echo "<td align=center><a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
       // echo "<td align=center><a href='edit.php?id=$user_data[no_id]'>Edit</a> | <a href='delete.php?id=$user_data[no_id]'>Delete</a></td></tr>";        
    }
    ?>
    </table>
</body>
</html>