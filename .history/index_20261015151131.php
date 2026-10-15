<?php
include 'koneksi.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAW Laundry</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="/TubesPAW26/Assets/favicon/favicon.ico" type="image/x-icon">
    <!-- Bootstrap 5-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/807d51979a.js" crossorigin="anonymous"></script>
    <!-- Font Family -->
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
</head>

<body>
    <!-- Sidebar nav -->
    <!-- <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex">
                <button class="toggle-btn" type="button">
                    <i class="fa-solid fa-bars">
                    </i>
                </button>
                <div class="sidebar-logo">
                    <a href="#">PAW Laundry</a>
                </div>
            </div>
            <ul class="sidebar-nav">
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="fa-regular fa-user"></i>
                        <span>Notification</span>
                    </a>
                </li>
            </ul>
        </aside>
    </div> -->

    <main>
        <div class="judul-tabel">
            <div>
                <h1>Data Pelanggan</h1>
            </div>
            <button class="tombol-tambah btn btn-primary" type="button" data-bs-toggle="modal"
                data-bs-target="#myModal1">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Pelanggan</span>
            </button>

            <!-- Pop Up Tambah Pelanggan -->
            <div class="modal" id="myModal1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                Tambah Pelanggan
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form action="tambah.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" name="no_telp" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Catatan Khusus</label>
                                    <input type="text" name="catatan_khusus" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-primary">Tambahkan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tabel--wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Nomor Telepon</th>
                        <th>Alamat</th>
                        <th>Catatan Khusus</th>
                        <th class="kolom-aksi">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $data = mysqli_query($koneksi, "SELECT * FROM PELANGGAN");
                    while ($row = mysqli_fetch_array($data)) {
                    ?>
                    <tr>
                        <!-- nama | no_telp | alamat | catatan_khusus -->
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['no_telp']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td><?php echo $row['catatan_khusus']; ?></td>
                        <td class="aksi">

                            <!-- Tombol Edit -->
                            <button class="tombol-ikon tombol-edit" type="button" data-bs-toggle="modal"
                                data-bs-target="#myModal2">
                                <i class="fa-solid fa-pencil"></i>
                            </button>

                            <!-- Pop Up Tambah Pelanggan -->
                            <div class="modal" id="myModal1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                Tambah Pelanggan
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="tambah.php" method="POST">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama</label>
                                                    <input type="text" name="nama" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Nomor Telepon</label>
                                                    <input type="text" name="no_telp" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Alamat</label>
                                                    <input type="text" name="alamat" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Catatan Khusus</label>
                                                    <input type="text" name="catatan_khusus" class="form-control">
                                                </div>
                                                <button type="submit" class="btn btn-primary">Tambahkan</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Hapus -->
                            <a href="hapus.php?id=<?php echo $row['id']; ?>"
                                class="tombol-ikon tombol-hapus d-inline-flex align-items-center justify-content-center text-decoration-none "
                                onclick="return confirm('lu yakin mau apus data ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>

            </table>
        </div>

    </main>


    <!-- Bootstrap JS -->
    <script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>