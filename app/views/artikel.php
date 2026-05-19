<div class="row mb-4">
    <div class="col-md-6">
        <div class="page-heading">
            <h4>Data Artikel</h4>
            <p class="text-muted">Kelola artikel yang sudah dibuat oleh admin.</p>
        </div>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="index.php?page=tambah" class="btn btn-success">+ Tambah Artikel</a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <p class="mb-0">Total Data: <?= count($articles) ?> artikel</p>
            </div>
            <div class="col-md-4">
                <form class="d-flex" method="get" action="index.php">
                    <input type="hidden" name="page" value="artikel">
                    <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Cari judul, penulis, kategori..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                    <button class="btn btn-primary btn-sm" type="submit">Cari</button>
                </form>
            </div>
        </div>
        <?php if (empty($articles)): ?>
            <div class="alert alert-info">Belum ada artikel. Silakan tambah artikel baru.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped align-middle table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $index => $article): ?>
                            <tr>
                                <th scope="row"><?= $index + 1 ?></th>
                                <td><?= htmlspecialchars($article['judul']) ?></td>
                                <td><?= htmlspecialchars($article['penulis']) ?></td>
                                <td><?= htmlspecialchars($article['kategori']) ?></td>
                                <td><?= htmlspecialchars($article['tanggal']) ?></td>
                                <td>
                                    <a href="index.php?page=edit&id=<?= $article['id'] ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="openDeleteModal('index.php?page=hapus&id=<?= $article['id'] ?>')">Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <div class="delete-icon mb-3">!</div>
                <p>Apakah Anda yakin ingin menghapus artikel ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="deleteConfirm" class="btn btn-danger">Ya, Hapus!</button>
            </div>
        </div>
    </div>
</div>
