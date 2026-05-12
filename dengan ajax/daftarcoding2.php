<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.css">
    <script type="text/javascript" src="jquery-4.0.0.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $("#submit").click(function(){
                var nama = $("#nama").val();
                var phone = $("#phone").val();
                var email = $("#email").val();
                var ttl = $("#ttl").val();
                var pendidikan = $("#pendidikan").val();
                
                var kelamin_checked = document.querySelector('input[name="kelamin"]:checked');
                var kelamin = kelamin_checked ? kelamin_checked.value : "";

                var html = $("#html").is(":checked") ? 1 : 0;
                var css = $("#css").is(":checked") ? 1 : 0;
                var js = $("#js").is(":checked") ? 1 : 0;
                var php = $("#php").is(":checked") ? 1 : 0;

                $.ajax({
                    type: "POST",
                    url: "backendcoding.php",
                    data: {
                        nama: nama,
                        phone: phone,
                        email: email,
                        ttl: ttl,
                        kelamin: kelamin,
                        html: html,
                        css: css,
                        js: js,
                        php: php,
                        pendidikan: pendidikan
                    },
                    success: function(hasil) {
                        $('#hasil').html(hasil);
                    }
                });
            });
        });
    </script>
    <title>Pendaftaran Kursus</title>
</head>
<body class="container py-4">
    
        <table class="table table-borderless" style="max-width: 600px;">
            <tr>
                <td>Nama:</td>
                <td><input type="text" id="nama" name="nama" required placeholder="Nama Panggilan" class="form-control"></td>
            </tr>
             <tr>
                <td>Nomor Telepon:</td>
                <td><input type="text" id="phone" name="phone" required pattern="[0-9]{12}" class="form-control"></td>
            </tr>
             <tr>
                <td>Email:</td>
                <td><input type="email" id="email" name="email" required class="form-control"></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" id="password" name="password" required pattern="[0-9]{3} [A-Z a-z]{4}" class="form-control"></td>
            </tr>
             <tr>
                <td>Tanggal Lahir:</td>
                <td><input type="date" id="ttl" name="ttl" required class="form-control"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin:</td>
                <td>
                <input type="radio" id="cowok" name="kelamin" value="Laki-laki" class="form-check-input">
                <label for="cowok" class="form-check-label me-2">Laki-laki</label>
                <input type="radio" id="cewek" name="kelamin" value="Perempuan" class="form-check-input">
                <label for="cewek" class="form-check-label">Perempuan</label>
                </td>
            </tr>

            <tr>
                <td>Les yang ingin diikuti</td>
                <td>
                <input type="checkbox" id="html" name="html" value="html" class="form-check-input">
                <label for="html" class="form-check-label me-2"> HTML</label>
                <input type="checkbox" id="css" name="css" value="css" class="form-check-input">
                <label for="css" class="form-check-label me-2"> CSS</label>
                <input type="checkbox" id="js" name="javascript" value="javascript" class="form-check-input">
                <label for="js" class="form-check-label me-2"> JavaScript</label>
                <input type="checkbox" id="php" name="PHP" value="PHP" class="form-check-input">
                <label for="php" class="form-check-label"> PHP</label>
                </td>
            </tr>

            <tr>
                <td>Tingkat Pendidikan</td>
                <td>
                    <select name="pendidikan" id="pendidikan" class="form-select">
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Upload CV</td> <td><input type="file" class="form-control"></td>
            </tr>

            <tr>
                <td valign="top">Komentar dan Saran</td>
                <td><textarea id="komentar" name="komentar" rows="4" class="form-control"></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td><button type="button" id="submit" class="btn btn-success w-100">Kirim Pendaftaran</button></td>
            </tr>
        </table>

    <div id="hasil" class="mt-4"></div>

</body>
</html>
