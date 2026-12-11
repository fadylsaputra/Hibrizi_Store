<?php
require_once APP_ROOT . '/App/Config/DatabaseConfig.php';
require_once APP_ROOT . '/App/Models/ProductModel.php';
require_once APP_ROOT . '/App/Models/BannerModel.php';
require_once APP_ROOT . '/App/Models/OrderModel.php';
require_once APP_ROOT . '/App/Models/TestimonialModel.php';
require_once APP_ROOT . '/App/Models/WishlistModel.php';

class ViewController {

    public function beranda() {

        $search = isset($_GET['q']) && is_string($_GET['q'])
            ? trim($_GET['q'])
            : '';

        $allowedFilters = ['merek', 'kondisi', 'ram', 'memori_internal'];
        $filters = [];
        foreach ($allowedFilters as $field) {
            $value = $_GET[$field] ?? [];
            $filters[$field] = is_array($value)
                ? array_values(array_filter($value, 'is_string'))
                : [];
        }

        // Default aman: halaman tetap dirender walaupun database/fitur tambahan sedang bermasalah.
        $products = [];
        $filterOptions = [];
        $banners = [];
        $testimonials = [];
        $pageLoadError = false;

        try {
            $db = (new Database())->getConnection();
            $productModel = new Product($db);

            try {
                $products = $productModel->filterProducts($search, $filters);
            } catch (Throwable $exception) {
                $pageLoadError = true;
                error_log('[HIBRIZI][BERANDA][PRODUCTS] ' . $exception->getMessage());
            }

            try {
                $filterOptions = $productModel->getFilterOptions();
            } catch (Throwable $exception) {
                error_log('[HIBRIZI][BERANDA][FILTERS] ' . $exception->getMessage());
                $filterOptions = [];
            }

            try {
                $banners = (new Banner($db))->getActiveBanners();
            } catch (Throwable $exception) {
                error_log('[HIBRIZI][BERANDA][BANNERS] ' . $exception->getMessage());
                $banners = [];
            }

            try {
                $testimonials = (new Testimonial($db))->getActive();
            } catch (Throwable $exception) {
                error_log('[HIBRIZI][BERANDA][TESTIMONIALS] ' . $exception->getMessage());
                $testimonials = [];
            }
        } catch (Throwable $exception) {
            $pageLoadError = true;
            error_log('[HIBRIZI][BERANDA][DATABASE] ' . $exception->getMessage());
        }

        require_once APP_ROOT . '/App/Public/Views/beranda.php';
    }

    public function login() {
            require_once APP_ROOT . '/App/Public/Views/login.php';
        }

    public function register() {

            // Membuat token CSRF untuk form registrasi (diverifikasi di index.php)
        $_SESSION['register_token'] = bin2hex(random_bytes(32));

        require_once APP_ROOT . '/App/Public/Views/register.php';

    }

        // ===== Halaman publik tambahan =====

    public function category($kategori) {

        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);

        $kategori = $kategori === 'iphone' ? 'iphone' : 'android';
        $judul = $kategori === 'iphone' ? 'iPhone' : 'Android';

        // Filter berbeda sesuai kategori produk.
        $allowedFilters = $kategori === 'iphone'
            ? ['garansi', 'warna', 'kondisi', 'memori_internal']
            : ['ram', 'warna', 'kondisi', 'memori_internal'];
        $filters = [];
        foreach ($allowedFilters as $field) {
            $value = $_GET[$field] ?? [];
            $filters[$field] = is_array($value)
                ? array_values(array_filter($value, 'is_string'))
                : [];
        }

        $filterOptions = $productModel->getCategoryFilterOptions($kategori);
        $search = trim((string) ($_GET['q'] ?? ''));
        $products = $productModel->getFilteredByCategory($kategori, $filters, $search);

        // Template dipisah agar perubahan desain iPhone tidak memengaruhi Android.
        if ($kategori === 'iphone') {
            require APP_ROOT . '/App/Public/Views/iphone.php';
        } else {
            require APP_ROOT . '/App/Public/Views/android.php';
        }
    }

    public function detailProduk() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        try {
            $database = new Database();
            $db = $database->getConnection();
            $productModel = new Product($db);
            $product = $productModel->getProductById((int) $id);

            if (!$product) {
                http_response_code(404);
                exit("Produk tidak ditemukan.");
            }

            // Rekomendasi bukan syarat untuk membuka detail/pemesanan.
            // Gunakan kolom id agar tidak bergantung pada kolom created_at yang
            // mungkin tidak tersedia pada database lama di hosting.
            $recommendedProducts = [];
            try {
                $stmt = $db->prepare(
                    "SELECT * FROM products
                     WHERE id <> :id
                       AND (kategori = :kategori OR LOWER(merek) = LOWER(:merek))
                     ORDER BY id DESC LIMIT 4"
                );
                $stmt->execute([
                    ':id' => (int) $id,
                    ':kategori' => (string) ($product['kategori'] ?? ''),
                    ':merek' => (string) ($product['merek'] ?? '')
                ]);
                $recommendedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $recommendationError) {
                error_log('[HIBRIZI][DETAIL][RECOMMENDATIONS] ' . $recommendationError->getMessage());
            }

            require APP_ROOT . '/App/Public/Views/detailProduk.php';
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][DETAIL] ' . $exception->getMessage());
            http_response_code(500);
            echo 'Detail produk sedang mengalami kendala. Silakan coba kembali beberapa saat lagi.';
        }
    }

    public function productFeaturePage(string $feature): void {
        if ($feature !== 'wishlist') {
            http_response_code(404);
            exit('Halaman tidak ditemukan.');
        }

        // Wishlist milik akun, jadi wajib login.
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['redirect_after_login'] = 'index.php?action=wishlist';
            $_SESSION['login_notice'] = 'Silakan login atau daftar terlebih dahulu untuk melihat wishlist.';
            header('Location: index.php?action=login');
            exit;
        }

        $products = [];
        $pageLoadError = false;

        try {
            $db = (new Database())->getConnection();
            $products = (new Wishlist($db))->getProducts((int) $_SESSION['user']['id']);
        } catch (Throwable $exception) {
            $pageLoadError = true;
            error_log('[HIBRIZI][WISHLIST][PAGE] ' . $exception->getMessage());
        }

        $featureKey = $feature;
        $pageTitle = 'Wishlist Saya';
        require APP_ROOT . '/App/Public/Views/product-feature.php';
    }

    // AJAX: tambah/hapus produk dari wishlist akun yang sedang login.
    public function toggleWishlist(): void {

        header('Content-Type: application/json; charset=utf-8');

        // Belum login: tolak, dan simpan halaman asal agar kembali ke sana setelah login.
        if (!isset($_SESSION['user']['id'])) {
            $returnTo = (string) ($_POST['return_to'] ?? '');
            if (!preg_match('~^index\.php(\?[A-Za-z0-9_=&%.\-\[\]+]*)?$~', $returnTo)) {
                $returnTo = 'index.php?action=beranda';
            }
            $_SESSION['redirect_after_login'] = $returnTo;
            $_SESSION['login_notice'] = 'Silakan login atau daftar terlebih dahulu untuk menyimpan wishlist.';

            http_response_code(401);
            echo json_encode([
                'success' => false,
                'login_required' => true,
                'login_url' => 'index.php?action=login',
                'message' => 'Silakan login terlebih dahulu untuk menyimpan wishlist.'
            ]);
            return;
        }

        $token = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $expected = (string) ($_SESSION['wishlist_csrf'] ?? '');
        if ($token === '' || $expected === '' || !hash_equals($expected, $token)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid. Muat ulang halaman.']);
            return;
        }

        $productId = $_POST['product_id'] ?? '';
        if (!is_string($productId) || !ctype_digit($productId) || (int) $productId < 1) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID produk tidak valid.']);
            return;
        }

        try {
            $wishlist = new Wishlist((new Database())->getConnection());
            $userId = (int) $_SESSION['user']['id'];
            $active = $wishlist->toggle($userId, (int) $productId);

            if ($active === null) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan.']);
                return;
            }

            echo json_encode([
                'success' => true,
                'active' => $active,
                'ids' => $wishlist->getProductIds($userId),
                'message' => $active ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.'
            ]);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][WISHLIST][TOGGLE] ' . $exception->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Wishlist sedang bermasalah. Coba lagi nanti.']);
        }
    }

    // ===== Pemesanan =====

    // Wajib login. Jika belum, simpan tujuan lalu arahkan ke halaman login.
    private function requireLogin(string $returnTo) {

        if (!isset($_SESSION['user'])) {
            $_SESSION['redirect_after_login'] = $returnTo;
            header('Location: index.php?action=login');
            exit;
        }
    }

    private function getProductOrExit($id) {

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        $db = (new Database())->getConnection();
        $product = (new Product($db))->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        return [$db, $product];
    }

    public function orderForm() {

        $id = $_GET['id'] ?? null;

        $this->requireLogin('index.php?action=buat-pesanan&id=' . (int) $id);

        [, $product] = $this->getProductOrExit($id);

        if ((int) $product['stok'] <= 0) {
            exit("Maaf, stok produk ini sedang habis.");
        }

        $_SESSION['order_token'] = bin2hex(random_bytes(32));

        $error = $_SESSION['order_error'] ?? '';
        $old = $_SESSION['old_order'] ?? [
            'nama' => $_SESSION['user']['name'] ?? '',
            'alamat' => '',
            'no_hp' => ''
        ];
        unset($_SESSION['order_error'], $_SESSION['old_order']);

        require_once APP_ROOT . '/App/Public/Views/buatPesanan.php';
    }

    public function storeOrder() {

        $id = $_POST['product_id'] ?? null;
        $formUrl = 'index.php?action=buat-pesanan&id=' . (int) $id;

        $this->requireLogin($formUrl);

        // Verifikasi token CSRF
        $submitted = $_POST['order_token'] ?? '';
        $expected = $_SESSION['order_token'] ?? '';

        if (
            !is_string($submitted) || $submitted === '' ||
            !is_string($expected) || !hash_equals($expected, $submitted)
        ) {
            $_SESSION['order_error'] = 'Permintaan tidak valid. Silakan coba lagi.';
            header('Location: ' . $formUrl);
            exit;
        }
        unset($_SESSION['order_token']);

        [$db, $product] = $this->getProductOrExit($id);

        $nama = trim((string) ($_POST['nama'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));
        $noHp = preg_replace('/[\s\-]/', '', (string) ($_POST['no_hp'] ?? ''));

        $_SESSION['old_order'] = [
            'nama' => $nama,
            'alamat' => $alamat,
            'no_hp' => (string) ($_POST['no_hp'] ?? '')
        ];

        $error = '';

        if ((int) $product['stok'] <= 0) {
            $error = 'Maaf, stok produk ini sudah habis.';
        } elseif ($nama === '' || $alamat === '' || $noHp === '') {
            $error = 'Nama, alamat, dan nomor HP wajib diisi.';
        } elseif (mb_strlen($nama) < 3 || mb_strlen($nama) > 50) {
            $error = 'Nama harus terdiri dari 3-50 karakter.';
        } elseif (mb_strlen($alamat) < 10 || mb_strlen($alamat) > 500) {
            $error = 'Alamat terlalu pendek, tulis alamat selengkap mungkin (maks. 500 karakter).';
        } elseif (!preg_match('/^(\+62|62|0)8[1-9][0-9]{6,11}$/', $noHp)) {
            $error = 'Nomor HP tidak valid. Contoh: 081234567890.';
        }

        if ($error !== '') {
            $_SESSION['order_error'] = $error;
            header('Location: ' . $formUrl);
            exit;
        }

        $orderId = (new Order($db))->create([
            'user_id' => (int) $_SESSION['user']['id'],
            'product_id' => (int) $product['id'],
            'nama_penerima' => $nama,
            'alamat' => $alamat,
            'no_hp' => $noHp,
            'harga' => $product['harga']
        ]);

        if ($orderId <= 0) {
            $_SESSION['order_error'] = 'Maaf, produk baru saja dibeli pelanggan lain atau stok sudah habis.';
            header('Location: ' . $formUrl);
            exit;
        }

        unset($_SESSION['old_order']);

        header('Location: index.php?action=pesanan-sukses&id=' . $orderId);
        exit;
    }

    public function orderSuccess() {

        $id = $_GET['id'] ?? null;

        $this->requireLogin('index.php?action=beranda');

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID pesanan tidak valid.");
        }

        $db = (new Database())->getConnection();
        $order = (new Order($db))->findByIdForUser((int) $id, (int) $_SESSION['user']['id']);

        if (!$order) {
            http_response_code(404);
            exit("Pesanan tidak ditemukan.");
        }

        require_once APP_ROOT . '/App/Public/Views/pesananSukses.php';
    }

    // ===== Dashboard admin =====

    public function dashboard() {

        $database = new Database();
        $db = $database->getConnection();

        $productStats = (new Product($db))->getStats();
        $bannerStats = (new Banner($db))->getStats();

        require_once APP_ROOT . '/App/Public/Views/Admin/dashboard.php';
    }

    // Buat versi WebP untuk upload baru jika hosting menyediakan GD + WebP.
    // Gambar asli tetap disimpan agar kompatibel dengan browser lama dan nilai DB lama.
    private function createWebpVariant(string $sourcePath): void {

        if (!is_file($sourcePath) || !function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
            return;
        }

        $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
        if ($extension === 'webp') {
            return;
        }

        // Hindari pemakaian memori berlebihan di shared hosting.
        $fileSize = @filesize($sourcePath);
        $imageInfo = @getimagesize($sourcePath);
        if ($fileSize === false || $fileSize > 4 * 1024 * 1024 || !$imageInfo
            || ((int) $imageInfo[0] * (int) $imageInfo[1]) > 8000000) {
            error_log('[HIBRIZI][IMAGE] WebP otomatis dilewati untuk file besar: ' . basename($sourcePath));
            return;
        }

        $binary = @file_get_contents($sourcePath);
        if ($binary === false) {
            return;
        }

        $image = @imagecreatefromstring($binary);
        if ($image === false) {
            return;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $maxDimension = 1800;
        if (max($width, $height) > $maxDimension && function_exists('imagescale')) {
            $scale = $maxDimension / max($width, $height);
            $resized = @imagescale($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));
            if ($resized !== false) {
                imagedestroy($image);
                $image = $resized;
            }
        }

        if (function_exists('imagealphablending') && function_exists('imagesavealpha')) {
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $webpPath = dirname($sourcePath) . '/' . pathinfo($sourcePath, PATHINFO_FILENAME) . '.webp';
        @imagewebp($image, $webpPath, 82);
        imagedestroy($image);
    }

    // Menyimpan gambar upload dan mengembalikan nama file (atau exit jika gagal)
    private function uploadImage($field, $uploadDir) {

        if (
            !isset($_FILES[$field]) ||
            $_FILES[$field]['error'] !== UPLOAD_ERR_OK
        ) {
            exit("Gambar gagal diunggah.");
        }

        $tmpName = $_FILES[$field]['tmp_name'];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpName);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            exit("Format gambar harus JPG, PNG, atau WEBP.");
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file($tmpName, $uploadDir . $fileName)) {
            exit("Gagal menyimpan gambar.");
        }

        $this->createWebpVariant($uploadDir . $fileName);
        return $fileName;
    }

    // Mengubah input datetime-local menjadi format DATETIME MySQL
    private function toDatetime($value) {
        return !empty($value) ? str_replace('T', ' ', $value) . ':00' : null;
    }

    // Menghapus file lama dengan aman (basename mencegah path traversal)
    private function removeFile($dir, $fileName) {

        if (!$fileName) {
            return;
        }

        $path = $dir . basename($fileName);

        if (is_file($path)) {
            unlink($path);
        }

        // Hapus WebP pasangan agar file optimasi tidak menumpuk setelah foto diganti/dihapus.
        if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'webp') {
            $webpPath = dirname($path) . '/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
            if (is_file($webpPath)) {
                unlink($webpPath);
            }
        }
    }

    public function createProduct() {

require_once APP_ROOT . '/App/Public/Views/Admin/create.php';
    }

    public function products() {

        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);

        $products = $productModel->getAllProducts();

        require_once APP_ROOT . '/App/Public/Views/Admin/products.php';
    }

    public function storeProduct() {

    // 1. Membuat koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 2. Membuat objek Product
        $productModel = new Product($db);

        // Validasi kategori dan garansi di sisi server.
        $kategoriInput = $_POST['kategori'] ?? '';
        $garansiInput = $_POST['garansi'] ?? '';
        $garansiValid = ['iBox', 'Inter', 'Ex Inter', 'Distributor', 'Tidak Ada'];
        if (!in_array($kategoriInput, ['iPhone', 'Android'], true)) {
            http_response_code(400); exit('Kategori produk tidak valid.');
        }
        if ($kategoriInput === 'iPhone' && !in_array($garansiInput, $garansiValid, true)) {
            http_response_code(400); exit('Garansi wajib dipilih untuk produk iPhone.');
        }

        // 3. Memeriksa apakah foto berhasil dikirim
        if (
            !isset($_FILES['foto']) ||
            $_FILES['foto']['error'] !== UPLOAD_ERR_OK
        ) {
            die("Foto gagal diunggah.");
        }

        // 4. Memeriksa jenis file gambar
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['foto']['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mime])) {
            die("Format foto harus JPG, PNG, atau WEBP.");
        }

        // 5. Membuat nama file unik
        $foto = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

        // 6. Memindahkan foto ke folder Uploads
        $uploadDir = APP_ROOT . '/App/Public/Uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $uploadDir . $foto
        )) {
            die("Foto gagal disimpan.");
        }
        $this->createWebpVariant($uploadDir . $foto);

        // 7. Mengumpulkan data dari form
        $data = [
            'nama_produk' => $_POST['nama_produk'],
            'merek' => $_POST['merek'],
            'harga' => $_POST['harga'],
            'stok' => $_POST['stok'],
            'kondisi' => $_POST['kondisi'],
            'warna' => $_POST['warna'],
            'ram' => $_POST['ram'],
            'memori_internal' => $_POST['memori_internal'],
            'deskripsi' => $_POST['deskripsi'],
            'foto' => $foto,
            'kategori' => $_POST['kategori'] ?? '',
            // Kolom garansi pada skema database NOT NULL; Android disimpan sebagai 'Tidak Ada'.
            'garansi' => (($_POST['kategori'] ?? '') === 'iPhone') ? ($_POST['garansi'] ?? '') : 'Tidak Ada'
        ];

        // 8. Menyimpan produk ke database
        $result = $productModel->createProduct($data);

        if ($result) {
            header('Location: index.php?action=products-admin');
            exit;
        }

        die("Produk gagal disimpan.");
    }

public function editProduct() {

        // 1. Mengambil ID dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        // 2. Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Product
        $productModel = new Product($db);

        // 4. Mengambil produk berdasarkan ID
        $product = $productModel->getProductById($id);

        // 5. Memeriksa apakah produk ditemukan
        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        // 6. Menampilkan halaman edit
        require_once APP_ROOT . '/App/Public/Views/Admin/edit.php';
    }

    public function updateProduct() {

        // 1. Mengambil ID produk dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        // 2. Membuat koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Product
        $productModel = new Product($db);

        // Validasi kategori dan garansi di sisi server.
        $kategoriInput = $_POST['kategori'] ?? '';
        $garansiInput = $_POST['garansi'] ?? '';
        $garansiValid = ['iBox', 'Inter', 'Ex Inter', 'Distributor', 'Tidak Ada'];
        if (!in_array($kategoriInput, ['iPhone', 'Android'], true)) {
            http_response_code(400); exit('Kategori produk tidak valid.');
        }
        if ($kategoriInput === 'iPhone' && !in_array($garansiInput, $garansiValid, true)) {
            http_response_code(400); exit('Garansi wajib dipilih untuk produk iPhone.');
        }

        // 4. Mengambil data produk lama
        $product = $productModel->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        // 5. Menentukan foto yang digunakan
        $foto = $product['foto'];

        // 6. Memeriksa apakah admin mengunggah foto baru
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                exit("Foto gagal diunggah.");
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['foto']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                exit("Format foto harus JPG, PNG, atau WEBP.");
            }

            $newFoto = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

            $uploadDir = APP_ROOT . '/App/Public/Uploads/';

            if (!move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                $uploadDir . $newFoto
            )) {
                exit("Foto gagal disimpan.");
            }
            $this->createWebpVariant($uploadDir . $newFoto);

            $foto = $newFoto;
        }

        // 7. Mengumpulkan data dari form
        $data = [
            'nama_produk' => $_POST['nama_produk'],
            'merek' => $_POST['merek'],
            'harga' => $_POST['harga'],
            'stok' => $_POST['stok'],
            'kondisi' => $_POST['kondisi'],
            'warna' => $_POST['warna'],
            'ram' => $_POST['ram'],
            'memori_internal' => $_POST['memori_internal'],
            'deskripsi' => $_POST['deskripsi'],
            'foto' => $foto,
            'kategori' => $_POST['kategori'] ?? '',
            // Kolom garansi pada skema database NOT NULL; Android disimpan sebagai 'Tidak Ada'.
            'garansi' => (($_POST['kategori'] ?? '') === 'iPhone') ? ($_POST['garansi'] ?? '') : 'Tidak Ada'
        ];

        // 8. Memperbarui database
        $result = $productModel->updateProduct($id, $data);

        if ($result) {
            header('Location: index.php?action=products-admin');
            exit;
        }

        exit("Produk gagal diperbarui.");
    }

    public function deleteProduct() {

        // 1. Mengambil ID dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        // 2. Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Product
        $productModel = new Product($db);

        // 4. Memeriksa apakah produk tersedia
        $product = $productModel->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        // 5. Menghapus produk dari database
        $result = $productModel->deleteProduct($id);

        if ($result) {
            // Hapus juga file foto dari folder Uploads
            $this->removeFile(APP_ROOT . '/App/Public/Uploads/', $product['foto']);
            header('Location: index.php?action=products-admin');
            exit;
        }

        exit("Produk gagal dihapus.");
    }

    public function banners() {

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);

        $banners = $bannerModel->getAllBanners();

        require_once APP_ROOT . '/App/Public/Views/Admin/banner/banner.php';
    }

    // Menampilkan seluruh pesanan di dashboard admin
public function orders() {

    $database = new Database();
    $db = $database->getConnection();

    $orderModel = new Order($db);
    $orders = $orderModel->getAllOrders();

    $totalOrders = count($orders);

$waitingOrders = count(array_filter($orders, function ($order) {
    return $order['status'] === 'menunggu';
}));

$processingOrders = count(array_filter($orders, function ($order) {
    return $order['status'] === 'diproses';
}));

$completedOrders = count(array_filter($orders, function ($order) {
    return $order['status'] === 'selesai';
}));

    require_once APP_ROOT . '/App/Public/Views/Admin/order.php';
}

// Memperbarui status pesanan
public function updateOrderStatus() {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed');
    }

    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($id <= 0) {
        exit('ID pesanan tidak valid.');
    }

    $database = new Database();
    $db = $database->getConnection();

    $orderModel = new Order($db);

    if (!$orderModel->updateStatus($id, $status)) {
        exit('Status tidak dapat diperbarui. Stok produk mungkin sudah habis sehingga pesanan belum bisa dikonfirmasi.');
    }

    header('Location: index.php?action=orders-admin');
    exit;
}

public function createBanner() {

        require_once APP_ROOT . '/App/Public/Views/Admin/banner/createBanner.php';
    }

    public function editBanner() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID banner tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);
        $banner = $bannerModel->getBannerById($id);

        if (!$banner) {
            http_response_code(404);
            exit("Banner tidak ditemukan.");
        }

        require_once APP_ROOT . '/App/Public/Views/Admin/banner/editBanner.php';
    }

    public function updateBanner() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID banner tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);
        $banner = $bannerModel->getBannerById($id);

        if (!$banner) {
            http_response_code(404);
            exit("Banner tidak ditemukan.");
        }

        $uploadDir = APP_ROOT . '/App/Public/Uploads/Banner/';
        $gambar = $banner['gambar'];

        // Gambar baru bersifat opsional
        if (
            isset($_FILES['gambar']) &&
            $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $gambar = $this->uploadImage('gambar', $uploadDir);
        }

        $data = [
            'product_id' => $banner['product_id'],
            'jenis' => $_POST['jenis'],
            'judul' => $_POST['judul'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'gambar' => $gambar,
            'link' => !empty($_POST['link']) ? $_POST['link'] : null,
            'status' => $_POST['status'],
            'urutan' => $_POST['urutan'] ?? 0,
            'mulai_tampil' => $this->toDatetime($_POST['mulai_tampil'] ?? ''),
            'selesai_tampil' => $this->toDatetime($_POST['selesai_tampil'] ?? '')
        ];

        if ($bannerModel->updateBanner($id, $data)) {

            // Hapus gambar lama jika diganti
            if ($gambar !== $banner['gambar']) {
                $this->removeFile($uploadDir, $banner['gambar']);
            }

            header('Location: index.php?action=banners');
            exit;
        }

        exit("Banner gagal diperbarui.");
    }

    public function deleteBanner() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID banner tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);
        $banner = $bannerModel->getBannerById($id);

        if (!$banner) {
            http_response_code(404);
            exit("Banner tidak ditemukan.");
        }

        if ($bannerModel->deleteBanner($id)) {
            $this->removeFile(APP_ROOT . '/App/Public/Uploads/Banner/', $banner['gambar']);
            header('Location: index.php?action=banners');
            exit;
        }

        exit("Banner gagal dihapus.");
    }

public function storeBanner() {

        // 1. Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 2. Membuat objek Banner
        $bannerModel = new Banner($db);

        // 3. Mengambil data form
        $data = [
            'product_id' => null,
            'jenis' => $_POST['jenis'],
            'judul' => $_POST['judul'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'gambar' => '',
            'link' => $_POST['link'] ?? null,
            'status' => $_POST['status'],
            'urutan' => $_POST['urutan'] ?? 0,
            'mulai_tampil' => !empty($_POST['mulai_tampil'])
                ? str_replace('T', ' ', $_POST['mulai_tampil']) . ':00'
                : null,
            'selesai_tampil' => !empty($_POST['selesai_tampil'])
                ? str_replace('T', ' ', $_POST['selesai_tampil']) . ':00'
                : null
        ];

        // 4. Upload gambar
        $fileName = $this->uploadImage('gambar', APP_ROOT . '/App/Public/Uploads/Banner/');

        $data['gambar'] = $fileName;

        // 7. Simpan ke database
        $result = $bannerModel->createBanner($data);

        if ($result) {
            header('Location: index.php?action=banners');
            exit;
        }

        exit("Banner gagal disimpan.");
    }


    // ===== Manajemen Testimoni Pelanggan =====
    public function testimonials() {
        $db = (new Database())->getConnection();
        $testimonials = (new Testimonial($db))->getAll();
        require_once APP_ROOT . '/App/Public/Views/Admin/testimonials.php';
    }

    public function storeTestimonial() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $nama = trim($_POST['nama_pelanggan'] ?? '');
        $ulasan = trim($_POST['ulasan'] ?? '');
        $status = ($_POST['status'] ?? 'Aktif') === 'Nonaktif' ? 'Nonaktif' : 'Aktif';

        if ($nama === '' || $ulasan === '') {
            exit('Nama pelanggan dan ulasan wajib diisi.');
        }

        $foto = $this->uploadImage('foto', APP_ROOT . '/App/Public/Uploads/Testimoni/');
        $db = (new Database())->getConnection();
        $saved = (new Testimonial($db))->create([
            'nama_pelanggan' => $nama,
            'ulasan' => $ulasan,
            'foto' => $foto,
            'status' => $status
        ]);

        if (!$saved) {
            $this->removeFile(APP_ROOT . '/App/Public/Uploads/Testimoni/', $foto);
            exit('Testimoni gagal disimpan.');
        }

        header('Location: index.php?action=testimonials&success=created');
        exit;
    }

    public function updateTestimonialStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = ($_POST['status'] ?? '') === 'Aktif' ? 'Aktif' : 'Nonaktif';
        if ($id <= 0) {
            http_response_code(400);
            exit('ID testimoni tidak valid.');
        }

        $db = (new Database())->getConnection();
        if (!(new Testimonial($db))->updateStatus($id, $status)) {
            exit('Status testimoni gagal diperbarui.');
        }
        header('Location: index.php?action=testimonials');
        exit;
    }

    public function deleteTestimonial() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            exit('ID testimoni tidak valid.');
        }

        $db = (new Database())->getConnection();
        $model = new Testimonial($db);
        $testimonial = $model->getById($id);
        if (!$testimonial) {
            http_response_code(404);
            exit('Testimoni tidak ditemukan.');
        }

        if ($model->delete($id)) {
            $this->removeFile(APP_ROOT . '/App/Public/Uploads/Testimoni/', $testimonial['foto']);
            header('Location: index.php?action=testimonials&success=deleted');
            exit;
        }
        exit('Testimoni gagal dihapus.');
    }

}