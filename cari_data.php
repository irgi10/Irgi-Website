<table border="1" class="table">
    <tr>
        <th>npm</th>
        <th>nama</th>
        <th>tempat_lahir</th>
        <th>tgl_lahir</th>
        <th>alamat</th>
        <th>opsi</th>
    </tr>
    <?php
        include "koneksi.php";
        $key = $_GET['k'];

        $conn = open_connection();
        $key = mysqli_real_escape_string($conn, $key);

        //cari isi tabel berdasarkan text yang dikirim menggunakan AJAX
        $mysql_query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nama LIKE '%$key%'");

        while($data = mysqli_fetch_assoc($mysql_query))
        {
            echo "<tr>";
            echo "<td> $data[npm] </td>";
            echo "<td> $data[nama] </td>";
            echo "<td> $data[tempat_lahir] </td>"; // tempat_lahir
            echo "<td>" . date("d-m-Y", strtotime($data['tgl_lahir'])) . "</td>";
            echo "<td> $data[alamat] </td>";
            echo "<td> <a href='edit.php?npm=$data[npm]'> UBAH </a> | <a href='hapus.php?npm=$data[npm]'> HAPUS </a></td>";
            echo "</tr>";
        }
        $total_baris = mysqli_num_rows($mysql_query);

        echo "<tr><td colspan=6>Total $total_baris record</td></tr>";
        mysqli_close($conn);
    ?>