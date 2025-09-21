<!DOCTYPE html>
<html>
<head>
    <title>Menampilkamn data dari database</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script>
        function cariData(str) {
            if(str.length == 0) {
                document.getElementById("result").innerHTML = "";

            } else {
                var xmlhttp = new XMLHttpRequest();
                if (window.XMLHttpRequest) { // Firefox, Chrome, Safari, IE7+, Opera, dll
                    xmlhttp = new XMLHttpRequest();
                } else if (window.ActiveXObject) { // IE5/6
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                } else {
                    alert("Browser tidak mendukung AJAX!");
                }
                
                //Saat ada response dari server
                xmlhttp.onreadystatechange = function() {
                    if(xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                        // Memasukkan hasil yang di kembalikan dari server ke dalam <div id="result"></div>
                        document.getElementById("result").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "cari_data.php?k=" + str, true); // Alamat server yang dituju
                xmlhttp.send(); // Mengirim request ke server
            }
        }
    </script>
</head>
<body>
    <div class="judul">
        <h1>Membuat CRUD dengan PHP dan MySQL<h1>
        <h2>Menampilkan data dari database</h2>
    </div>
    <br/>
    <?php
        if(isset($_GET['pesan']))
        {
            $pesan = $_GET['pesan'];
            if($pesan == "input")
            {
                echo "Data berhasil dimasukan";
            }elseif($pesan == "update")
            {
                echo "Data berhasil diubah!";
            }elseif($pesan == "hapus")
            {
                echo "Data berhasil dihapus!!";
            }
        }
    ?>
    <br/>
    <a class="tombol" href="form_biodata.php">+ Tambah Data</a><br/>
    
    Cari Mahasiswa <input type="text" id="txtSearch" onkeyup="cariData(this.value)"/>
    
    <h3>Data Mahasiswa</h3>

    <div id="result"></div>
</body>
</html>