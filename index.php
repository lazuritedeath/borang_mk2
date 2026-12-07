<!-- -->
<?php
session_start();

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <title>Borang </title>
</head>
<body class="bg-secondary" style="margin-left: 20%; margin-right: 20%; margin-top:1%;">
    <div class="container-fluid">

    <!--header-->
        <div class="row bg-primary-subtle p-5 rounded-top text-center">
        </div>

        <div class="row border p-5 bg-light rounded-bottom border-secondary-emphasis">
            <div class="col mb-4">
                <h3>Borang Permohonan Penyertaan Warna Festa</h3>
            </div>

            <!--body-->
            <div>
                <form action="proses.php" method="POST">

                    <!--name-->
                    <div class="row">
                        <div class="col mb-4">
                            <label for="Input1" class="form-label">Nama penuh</label>
                            <input type="text" class="form-control" id="NamaPenuh" required></input>
                        </div>
                    </div>

                    <!--id card and email-->
                    <div class="row">
                        <div class="col-6 mb-4">
                            <label for="Input2" class="form-label">No. Kad Pengenalan</label>
                            <input type="text" class="form-control" id="NoKad" required></input>
                        </div>
                        <div class="col-6 mb-4">
                            <label for="Input1" class="form-label">Alamat E-mel</label>
                            <input type="email" class="form-control" id="Emel" required></input>
                        </div>
                    </div>

                    <!--category-->
                    <div class="row">
                        <div class="col mb-4">
                            <label for="Input1" class="form-label">Pilih Kategori</label>
                            <select class="form-select">
                                <option selected></option>
                                <option value="1">Pertandingan mewarna</option>
                                <option value="2">Aktiviti kraf tangan</option>
                                <option value="3">Aktiviti karaoke</option>
                            </select>   
                        </div>
                    </div>
                    <input type="submit" class="btn btn-primary text-light">
                </form>
            </div>

        </div>
    </div>
    
</body>
</html>