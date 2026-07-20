<?php
session_start();
include "koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY id_barang DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Stock</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-logo">
            TB CAPSTONE
        </div>

        <ul class="menu">

            <li>
                <a href="home.php">🏠 Dashboard</a>
            </li>

            <li>
                <a href="stock.php">📦 Data Stock</a>
            </li>

            <li>
                <a href="tambah_barang.php">➕ Tambah Barang</a>
            </li>

            <li>
                <a href="logout.php">🚪 Logout</a>
            </li>

        </ul>

    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <div class="dashboard-header">

            <div>

                <h1>Data Stock Barang</h1>

                <p>Kelola data barang</p>

            </div>

        </div>

        <div class="dashboard-table">

            <h2>Daftar Barang</h2>

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data)){
                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $row['nama_barang']; ?></td>

                        <td><?= $row['kategori']; ?></td>

                        <td><?= $row['jumlah']; ?></td>

                        <td><?= $row['satuan']; ?></td>

                        <td><?= $row['tanggal_input']; ?></td>

                        <td>

                            <a href="edit_barang.php?id=<?= $row['id_barang']; ?>">Edit</a>

                            |

                            <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
                                onclick="return confirm('Yakin ingin menghapus data ini?');">
                                Hapus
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

</div>

</body>

</html>