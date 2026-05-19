        </div>
        <footer class="footer mt-4">
            <div class="container text-center">
                <span class="text-muted">UAS Pemrograman Web 2 - Sistem Manajemen Artikel Mahasiswa</span>
            </div>
        </footer>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function openDeleteModal(url) {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        document.getElementById('deleteConfirm').setAttribute('data-url', url);
        deleteModal.show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const deleteConfirm = document.getElementById('deleteConfirm');
        if (deleteConfirm) {
            deleteConfirm.addEventListener('click', function () {
                const url = this.getAttribute('data-url');
                if (url) {
                    window.location.href = url;
                }
            });
        }
    });
</script>
</body>
</html>
