<style type="text/css">
    .header{
        background-color: orange;
    }
</style>
<?php

include_once("config.php");


$result = mysqli_query($mysqli, "SELECT * FROM teknisi ORDER BY id DESC");
?>

<html>
<head>    
    <title>Sim Rs</title>
</head>

<body>
    <b>Data Teknisi Elektromedis</b><br>
<a href="add_teknisi.php">Tambah Teknisi</a><br/><br/>

    <table width='80%' border=1>

    <tr class="header">
         <th>No</th><th>Nama</th> <th>no_hp</th> <th>jenis_kelamin</th><th>alamat</th> <th>Aksi</th>
    </tr>
    <?php  
    $i=1;
    while($user_data = mysqli_fetch_array($result)) {         
        echo "<tr>";
        echo "<td>".$i."</td>";
        echo "<td>".$user_data['nama']."</td>";
        echo "<td>".$user_data['no_hp']."</td>";
        echo "<td>".$user_data['jenis_kelamin']."</td>";    
        echo "<td>".$user_data['alamat']."</td>";
        echo "<td><a href='edit.php?id=$user_data[id]'>Edit</a> | <a href='delete.php?id=$user_data[id]'>Delete</a></td></tr>"; 
        $i++;       
    }
    ?>
    </table>
</body>
</html>