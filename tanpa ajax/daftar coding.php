<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus Coding</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.css" rel="stylesheet">
</head>
<body class="container py-4">

    <form method="post" action="">
        <table class="table table-borderless" style="max-width: 600px;">
            <tr>
                <td>Nama:</td>
                <td><input type="text" id="nama" name="nama" required placeholder="Nama Panggilan" class="form-control"></td>
            </tr>
            <tr>
                <td>Nomor Telepon:</td>
                <td><input type="text" id="phone" name="phone" required pattern="[0-9]{12}" class="form-control" placeholder="Contoh: 081234567890"></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" id="email" name="email" required class="form-control"></td>
            </tr>
            <tr> 
                <td>Password:</td>
                <td><input type="password" id="password" name="password" required pattern="[0-9]{3} [A-Z a-z]{4}" class="form-control" placeholder="Contioh: 123 ABCD"></td>
            </tr>
            <tr>
                <td>Tanggal Lahir:</td>
                <td><input type="date" id="ttl" name="ttl" required class="form-control"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin:</td>
                <td>
                    <input type="radio" id="cowok" name="kelamin" value="Laki-laki" class="form-check-input" required>
                    <label for="cowok" class="form-check-label me-3">Laki-laki</label>
                    <input type="radio" id="cewek" name="kelamin" value="Perempuan" class="form-check-input">
                    <label for="cewek" class="form-check-label">Perempuan</label>
                </td>
            </tr>

            <tr>
                <td>Les yang ingin diikuti:</td>
                <td>
                    <input type="checkbox" id="html" name="html" value="html" class="form-check-input">
                    <label for="html" class="form-check-label me-2"> HTML</label>
                    
                    <input type="checkbox" id="css" name="css" value="css" class="form-check-input">
                    <label for="css" class="form-check-label me-2"> CSS</label>
                    
                    <input type="checkbox" id="js" name="js" value="javascript" class="form-check-input">
                    <label for="js" class="form-check-label me-2"> JavaScript</label>
                    
                    <input type="checkbox" id="PHP" name="PHP" value="PHP" class="form-check-input">
                    <label for="PHP" class="form-check-label"> PHP</label>
                </td>
            </tr>

            <tr>
                <td>Tingkat Pendidikan:</td>
                <td>
                    <select name="pendidikan" id="pendidikan" class="form-select">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Upload CV:</td> 
                <td><input type="file" class="form-control"></td>
            </tr>

            <tr>
                <td valign="top">Komentar dan Saran:</td>
                <td><textarea id="komentar" name="komentar" rows="4" class="form-control"></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="kirim" value="Kirim Pendaftaran" class="btn btn-success w-100"></td>
            </tr>
        </table>
    </form>

    <div id="hasil" class="mt-5">
        <?php
        if(isset($_POST['kirim'])){
            echo "<h3>Profil Pendaftar:</h3>";
            $nama = $_POST['nama'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $ttl = $_POST['ttl'];
            $kelamin = isset($_POST['kelamin']) ? $_POST['kelamin'] : "Belum dipilih";
            $pendidikan = $_POST['pendidikan'];

            $a = -1;
            $les = array();
            
            if (isset($_POST['html'])){
                array_push($les, "HTML");
                $a++;
            }

            if (isset($_POST['css'])){
                array_push($les, "CSS");
                $a++;
            }

            if (isset($_POST['js'])){
                array_push($les, "JavaScript");
                $a++;
            }

            if (isset($_POST['PHP'])){
                array_push($les, "PHP");
                $a++;
            }

            if($pendidikan == "Beginner"){
                $biayakursus = ($a + 1) * 500000;
            } else if($pendidikan == "Intermediate"){
                $biayakursus = ($a + 1) * 1000000;
            } else {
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
    </div>

</body>
</html>
