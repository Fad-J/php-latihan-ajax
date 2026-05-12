<?php
if(isset($_POST['nama'])){
    echo "<h3>Profil Pendaftar:</h3>";
    $nama = $_POST['nama'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $ttl = $_POST['ttl'];
    $kelamin = !empty($_POST['kelamin']) ? $_POST['kelamin'] : "Belum dipilih";
    $pendidikan = $_POST['pendidikan'];

    $a = -1;
    $les = array();
    
    if (isset($_POST['html']) && $_POST['html'] == 1){
        array_push($les, "HTML");
        $a = $a + 1;
    }

    if (isset($_POST['css']) && $_POST['css'] == 1){
        array_push($les, "CSS");
        $a = $a + 1;
    }

    if (isset($_POST['js']) && $_POST['js'] == 1){
        array_push($les, "JavaScript");
        $a = $a + 1;
    }

    if (isset($_POST['php']) && $_POST['php'] == 1){
        array_push($les, "PHP");
        $a = $a + 1;
    }

    if($pendidikan == "Beginner"){
        $biayakursus = ($a + 1) * 500000;
    }
    else if($pendidikan == "Intermediate"){
        $biayakursus = ($a + 1) * 1000000;
    }
    else {
        $biayakursus = ($a + 1) * 1500000;
    }

    echo "
    <table class='table table-striped table-bordered' style='max-width: 600px;'>
        <tr><td><b>Nama Pendaftar</b></td><td>: $nama</td></tr>
        <tr><td><b>Nomor Telepon</b></td><td>: $phone</td></tr>
        <tr><td><b>Email</b></td><td>: $email</td></tr>
        <tr><td><b>Tanggal Lahir</b></td><td>: $ttl</td></tr>
        <tr><td><b>Jenis Kelamin</b></td><td>: $kelamin</td></tr>
        <tr><td><b>Kursus yang Diikuti</b></td><td>: ";

        if(!empty($les)){
            echo implode(", ", $les);
        } else {
            echo "-";
        }

    echo " </td></tr>
        <tr><td><b>Level yang diambil</b></td><td>: $pendidikan</td></tr>
        <tr><td><b>Biaya Kursus</b></td><td>: Rp " . number_format($biayakursus, 0, ',', '.') . "</td></tr>
    </table>";
}
?>
