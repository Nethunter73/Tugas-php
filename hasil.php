<?php include 'header.php'; ?>

    <section class="hasil-section">
        <h2>Hasil Data Mahasiswa</h2>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // Ambil data dari form
            $nama     = htmlspecialchars($_POST['nama']);
            $nim      = htmlspecialchars($_POST['nim']);
            $prodi    = htmlspecialchars($_POST['prodi']);
            $semester = htmlspecialchars($_POST['semester']);
            $email    = htmlspecialchars($_POST['email']);

            // Percabangan if...else berdasarkan semester
            if ($semester <= 2) {
                $pesan = "Anda masih berada di tahap awal perkuliahan. Semangat beradaptasi!";
            } elseif ($semester <= 6) {
                $pesan = "Anda berada di tengah masa studi. Terus jaga IPK dan aktif berorganisasi!";
            } else {
                $pesan = "Anda sudah memasuki tahap akhir perkuliahan. Semoga skripsi/tugas akhir lancar!";
            }
            ?>

            <table class="hasil-table">
                <tr>
                    <th>Nama</th>
                    <td><?php echo $nama; ?></td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td><?php echo $nim; ?></td>
                </tr>
                <tr>
                    <th>Program Studi</th>
                    <td><?php echo $prodi; ?></td>
                </tr>
                <tr>
                    <th>Semester</th>
                    <td><?php echo $semester; ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo $email; ?></td>
                </tr>
            </table>

            <div class="pesan-box">
                <p><?php echo $pesan; ?></p>
            </div>

            <a class="btn" href="form.php">Isi Form Lagi</a>

        <?php
        } else {
            // Jika halaman diakses langsung tanpa mengisi form
            echo "<p>Belum ada data yang dikirim. Silakan isi form terlebih dahulu.</p>";
            echo '<a class="btn" href="form.php">Ke Halaman Form</a>';
        }
        ?>
    </section>

<?php include 'footer.php'; ?>
