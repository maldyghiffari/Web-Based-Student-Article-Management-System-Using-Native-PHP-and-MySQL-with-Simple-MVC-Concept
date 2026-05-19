<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><?= $article['id'] ? 'Edit Artikel' : 'Tambah Artikel' ?></h5>
    </div>
    <div class="card-body">
        <form method="post" action="index.php?page=<?= $article['id'] ? 'edit&id=' . $article['id'] : 'tambah' ?>">
            <?php if (!empty($validationErrors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($validationErrors as $field => $message): ?>
                            <li><?= htmlspecialchars($message) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <input type="hidden" name="id" value="<?= htmlspecialchars($article['id']) ?>">

            <div class="mb-3">
                <label class="form-label">Judul Artikel</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($article['judul']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Penulis</label>
                <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($article['penulis']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($article['kategori']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($article['tanggal']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Isi Artikel</label>
                <textarea name="isi" rows="6" class="form-control" required><?= htmlspecialchars($article['isi']) ?></textarea>
            </div>
            <button type="submit" name="submit_artikel" class="btn btn-primary">Simpan Artikel</button>
            <a href="index.php?page=artikel" class="btn btn-secondary ms-2">Kembali</a>
        </form>
    </div>
</div>
