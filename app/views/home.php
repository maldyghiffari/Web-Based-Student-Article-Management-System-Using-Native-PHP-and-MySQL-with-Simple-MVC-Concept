<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Dashboard</h5>
            </div>
            <div class="card-body">
                <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>. Sistem Manajemen Artikel Mahasiswa siap digunakan.</p>
                <ul>
                    <li>Tambahkan artikel baru melalui menu <strong>Tambah Artikel</strong>.</li>
                    <li>Lihat, edit, atau hapus artikel di halaman <strong>Data Artikel</strong>.</li>
                    <li>Semua operasi menggunakan sesi login dan konsep OOP sederhana.</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4 border-primary">
            <div class="card-header bg-white">
                <h5 class="mb-0">Informasi Nilai</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Login & Session</strong>: 15%</p>
                <p class="mb-2"><strong>Database & Koneksi</strong>: 15%</p>
                <p class="mb-2"><strong>CRUD Berjalan</strong>: 35%</p>
                <p class="mb-2"><strong>MVC & Routing</strong>: 10%</p>
                <p class="mb-2"><strong>Tampilan</strong>: 10%</p>
            </div>
        </div>
    </div>
</div>
