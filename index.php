<?php
session_start();
require __DIR__ . '/app/init.php';

$page = $_GET['page'] ?? 'login';

if ($page !== 'login' && !isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$errorLogin = '';
$errorMessage = '';
$validationErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $stmt = $db->getConnection()->prepare('SELECT * FROM users WHERE username = :username AND password = :password');
        $stmt->execute([
            'username' => $username,
            'password' => $password,
        ]);

        if ($stmt->fetch()) {
            $_SESSION['user'] = $username;
            header('Location: index.php?page=home');
            exit;
        }

        $errorLogin = 'Username atau password salah.';
    }

    if (isset($_POST['submit_artikel'])) {
        $judul = trim($_POST['judul'] ?? '');
        $penulis = trim($_POST['penulis'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $tanggal = trim($_POST['tanggal'] ?? '');
        $isi = trim($_POST['isi'] ?? '');
        $id = $_POST['id'] ?? null;

        if ($judul === '') {
            $validationErrors['judul'] = 'Judul wajib diisi.';
        } elseif (strlen($judul) < 5) {
            $validationErrors['judul'] = 'Judul minimal 5 karakter.';
        }

        if ($penulis === '') {
            $validationErrors['penulis'] = 'Penulis wajib diisi.';
        } elseif (preg_match('/\d/', $penulis)) {
            $validationErrors['penulis'] = 'Penulis tidak boleh mengandung angka.';
        }

        if ($kategori === '') {
            $validationErrors['kategori'] = 'Kategori wajib diisi.';
        }

        if ($tanggal === '') {
            $validationErrors['tanggal'] = 'Tanggal wajib diisi.';
        }

        if ($isi === '') {
            $validationErrors['isi'] = 'Isi artikel wajib diisi.';
        }

        if (empty($validationErrors)) {
            $data = [
                'judul' => $judul,
                'penulis' => $penulis,
                'kategori' => $kategori,
                'tanggal' => $tanggal,
                'isi' => $isi,
            ];

            if ($id) {
                $artikelModel->edit($id, $data);
                header('Location: index.php?page=artikel');
                exit;
            }

            $artikelModel->tambah($data);
            header('Location: index.php?page=artikel');
            exit;
        }
    }
}

if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

if ($page === 'hapus' && isset($_GET['id'])) {
    $artikelModel->hapus((int) $_GET['id']);
    header('Location: index.php?page=artikel');
    exit;
}

if ($page === 'login') {
    include __DIR__ . '/app/views/login.php';
    exit;
}

include __DIR__ . '/app/views/header.php';

switch ($page) {
    case 'home':
        include __DIR__ . '/app/views/home.php';
        break;
    case 'artikel':
        $search = trim($_GET['q'] ?? '');
        $articles = $artikelModel->tampil($search);
        include __DIR__ . '/app/views/artikel.php';
        break;
    case 'tambah':
        $article = ['id' => '', 'judul' => '', 'penulis' => '', 'kategori' => '', 'tanggal' => date('Y-m-d'), 'isi' => ''];
        include __DIR__ . '/app/views/form_artikel.php';
        break;
    case 'edit':
        $id = $_GET['id'] ?? null;
        $article = $artikelModel->ambilById((int) $id);
        if (!$article) {
            $errorMessage = 'Artikel tidak ditemukan.';
            echo '<div class="ui negative message"><p>' . htmlspecialchars($errorMessage) . '</p></div>';
        } else {
            include __DIR__ . '/app/views/form_artikel.php';
        }
        break;
    default:
        include __DIR__ . '/app/views/home.php';
        break;
}

include __DIR__ . '/app/views/footer.php';
