<html>
<head>
    <title>Add Teknisi</title>
</head>

<body>
    <a href="index_teknisi.php">Go to Home</a>
    <br/><br/>
<p>Belajar Pemrograman Web</p>
    <form action="add_teknisi.php" method="post" name="form1">
        <table width="25%" border="0">
            <tr> 
                <td>Nama</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr> 
                <td>no_hp</td>
                <td><input type="text" name="no_hp"></td>
            </tr>
            <tr> 
                <td>jenis_kelamin</td>
                <td><input type="text" name="jenis_kelamin"></td>
            </tr>
             <tr> 
                <td>alamat</td>
                <td><input type="text" name="alamat"></td>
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
        $nama= $_POST['nama'];
        $no_hp = $_POST['no_hp'];
        $jenis_kelamin= $_POST['jenis_kelamin'];
        $alamat = $_POST['alamat'];

        // include database connection file
        include_once("config.php");

        // Insert user data into table
        $result = mysqli_query($mysqli, "INSERT INTO teknisi(nama,no_hp,jenis_kelamin,alamat) VALUES('$nama','$no_hp','$jenis_kelamin','$alamat')");

        // Show message when user added
        echo "User added successfully. <a href='index_teknisi.php'>View Teknisi</a>";
    }
    ?>
</body>
</html>