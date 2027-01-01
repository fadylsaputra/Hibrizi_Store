<?php
require_once APP_ROOT . '/App/Models/ImageWebp.php';
require_once APP_ROOT . '/App/Config/DatabaseConfig.php';
require_once APP_ROOT . '/App/Models/ProductModel.php';
require_once APP_ROOT . '/App/Models/BannerModel.php';
require_once APP_ROOT . '/App/Models/OrderModel.php';
require_once APP_ROOT . '/App/Models/TestimonialModel.php';
require_once APP_ROOT . '/App/Models/KeranjangModel.php';
require_once APP_ROOT . '/App/Models/UsersModel.php';
require_once APP_ROOT . '/App/Models/AddressModel.php';
require_once APP_ROOT . '/App/Models/ReportModel.php';
require_once APP_ROOT . '/App/Config/SiteConfig.php';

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
                $productModel->attachImageCounts($products);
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
        $productModel->attachImageCounts($products);

        // Template dipisah agar perubahan desain iPhone tidak memengaruhi Android.
        if ($kategori === 'iphone') {
            require APP_ROOT . '/App/Public/Views/iphone.php';
        } else {
            require APP_ROOT . '/App/Public/Views/android.php';
        }
    }

    public function contact(): void {
        $contacts = hibrizi_contacts();
        $bankGroups = hibrizi_bank_accounts();
        require APP_ROOT . '/App/Public/Views/contact.php';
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

            $galleryImages = $productModel->getProductGallery($product);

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
                $productModel->attachImageCounts($recommendedProducts);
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
        if ($feature !== 'keranjang') {
            http_response_code(404);
            exit('Halaman tidak ditemukan.');
        }

        // Keranjang milik akun, jadi wajib login.
        if (!isset($_SESSION['user']['id'])) {
            $_SESSION['redirect_after_login'] = 'index.php?action=keranjang';
            $_SESSION['login_notice'] = 'Silakan login atau daftar terlebih dahulu untuk melihat keranjang.';
            header('Location: index.php?action=login');
            exit;
        }

        $products = [];
        $pageLoadError = false;

        try {
            $db = (new Database())->getConnection();
            $products = (new Keranjang($db))->getProducts((int) $_SESSION['user']['id']);
        } catch (Throwable $exception) {
            $pageLoadError = true;
            error_log('[HIBRIZI][KERANJANG][PAGE] ' . $exception->getMessage());
        }

        $featureKey = $feature;
        $pageTitle = 'Keranjang Saya';
        require APP_ROOT . '/App/Public/Views/product-feature.php';
    }

    // AJAX: tambah/hapus produk dari keranjang akun yang sedang login.
    public function toggleKeranjang(): void {

        header('Content-Type: application/json; charset=utf-8');

        // Belum login: tolak, dan simpan halaman asal agar kembali ke sana setelah login.
        if (!isset($_SESSION['user']['id'])) {
            $returnTo = (string) ($_POST['return_to'] ?? '');
            if (!preg_match('~^index\.php(\?[A-Za-z0-9_=&%.\-\[\]+]*)?$~', $returnTo)) {
                $returnTo = 'index.php?action=beranda';
            }
            $_SESSION['redirect_after_login'] = $returnTo;
            $_SESSION['login_notice'] = 'Silakan login atau daftar terlebih dahulu untuk menyimpan ke keranjang.';

            http_response_code(401);
            echo json_encode([
                'success' => false,
                'login_required' => true,
                'login_url' => 'index.php?action=login',
                'message' => 'Silakan login terlebih dahulu untuk menyimpan ke keranjang.'
            ]);
            return;
        }

        $token = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $expected = (string) ($_SESSION['keranjang_csrf'] ?? '');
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
            $keranjang = new Keranjang((new Database())->getConnection());
            $userId = (int) $_SESSION['user']['id'];
            $active = $keranjang->toggle($userId, (int) $productId);

            if ($active === null) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan.']);
                return;
            }

            echo json_encode([
                'success' => true,
                'active' => $active,
                'ids' => $keranjang->getProductIds($userId),
                'message' => $active ? 'Ditambahkan ke keranjang.' : 'Dihapus dari keranjang.'
            ]);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][KERANJANG][TOGGLE] ' . $exception->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Keranjang sedang bermasalah. Coba lagi nanti.']);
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

        [$db, $product] = $this->getProductOrExit($id);

        if ((int) $product['stok'] <= 0) {
            exit("Maaf, stok produk ini sedang habis.");
        }

        $_SESSION['order_token'] = bin2hex(random_bytes(32));

        $error = $_SESSION['order_error'] ?? '';

        // Isi otomatis dari alamat tersimpan di profil (jika sudah pernah diisi).
        $savedAddress = null;
        try {
            $savedAddress = (new UserAddress($db))->findByUser((int) $_SESSION['user']['id']);
        } catch (Throwable $exception) {
            error_log('[HIBRIZI][ORDER][ADDRESS] ' . $exception->getMessage());
        }

        // Rekening pembayaran mengikuti kategori produk (iPhone: BRI & Seabank, Android: terpisah).
        $bankAccounts = hibrizi_bank_accounts($product['kategori'] ?? 'Android');
        $defaultBankCode = $bankAccounts[0]['code'] ?? '';

        $prefill = [
            'nama' => $_SESSION['user']['name'] ?? '',
            'alamat' => '',
            'no_hp' => '',
            'metode' => 'COD',
            'bank_tujuan' => $defaultBankCode
        ];
        if ($savedAddress) {
            $prefill = [
                'nama' => UserAddress::fullName($savedAddress),
                'alamat' => UserAddress::formatFull($savedAddress),
                'no_hp' => $savedAddress['no_wa'],
                'metode' => 'COD',
                'bank_tujuan' => $defaultBankCode
            ];
        }

        // Data yang baru saja diketik (mis. setelah gagal validasi) lebih diutamakan.
        $old = ($_SESSION['old_order'] ?? []) + $prefill;
        if (!in_array($old['metode'] ?? '', Order::PAYMENT_METHODS, true)) {
            $old['metode'] = 'COD';
        }
        $allowedBankCodes = array_column($bankAccounts, 'code');
        if (!in_array($old['bank_tujuan'] ?? '', $allowedBankCodes, true)) {
            $old['bank_tujuan'] = $defaultBankCode;
        }
        $usingSavedAddress = $savedAddress !== null && !isset($_SESSION['old_order']);
        unset($_SESSION['order_error'], $_SESSION['old_order']);

        require_once APP_ROOT . '/App/Public/Views/buatPesanan.php';
    }

    public function storeOrder() {

        $id = $_POST['product_id'] ?? null;

        // Bila file melebihi batas post_max_size PHP, seluruh $_POST kosong.
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $_SESSION['order_error'] = 'Ukuran file bukti pembayaran terlalu besar. Maksimal 5 MB.';
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php?action=beranda'));
            exit;
        }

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
        $metode = (string) ($_POST['metode_pembayaran'] ?? '');
        $bankAccounts = hibrizi_bank_accounts($product['kategori'] ?? 'Android');
        $allowedBankCodes = array_column($bankAccounts, 'code');
        $bankTujuan = trim((string) ($_POST['bank_tujuan'] ?? ''));
        if ($bankTujuan === '' && count($allowedBankCodes) === 1) {
            $bankTujuan = $allowedBankCodes[0];
        }

        $_SESSION['old_order'] = [
            'nama' => $nama,
            'alamat' => $alamat,
            'no_hp' => (string) ($_POST['no_hp'] ?? ''),
            'metode' => in_array($metode, Order::PAYMENT_METHODS, true) ? $metode : 'COD',
            'bank_tujuan' => $bankTujuan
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
        } elseif (!in_array($metode, Order::PAYMENT_METHODS, true)) {
            $error = 'Pilih metode pembayaran terlebih dahulu.';
        } elseif ($metode === 'Transfer' && !in_array($bankTujuan, $allowedBankCodes, true)) {
            $error = 'Pilih bank tujuan transfer yang tersedia untuk kategori produk ini.';
        }

        // Transfer wajib melampirkan bukti pembayaran; COD tidak membutuhkannya.
        $proofFile = null;
        if ($error === '' && $metode === 'Transfer') {
            [$proofFile, $error] = $this->savePaymentProof($_FILES['bukti_pembayaran'] ?? null);
        }

        if ($error !== '') {
            $_SESSION['order_error'] = $error;
            header('Location: ' . $formUrl);
            exit;
        }

        try {
            $orderId = (new Order($db))->create([
                'user_id' => (int) $_SESSION['user']['id'],
                'product_id' => (int) $product['id'],
                'nama_penerima' => $nama,
                'alamat' => $alamat,
                'no_hp' => $noHp,
                'harga' => $product['harga'],
                'metode_pembayaran' => $metode,
                'bank_tujuan' => $metode === 'Transfer' ? $bankTujuan : null,
                'bukti_pembayaran' => $proofFile
            ]);
        } catch (Throwable $exception) {
            $this->removeFile(self::paymentProofDir(), $proofFile);
            throw $exception;
        }

        if ($orderId <= 0) {
            $this->removeFile(self::paymentProofDir(), $proofFile);
            $_SESSION['order_error'] = 'Maaf, produk baru saja dibeli pelanggan lain atau stok sudah habis.';
            header('Location: ' . $formUrl);
            exit;
        }

        unset($_SESSION['old_order']);

        header('Location: index.php?action=pesanan-sukses&id=' . $orderId);
        exit;
    }

    // Folder bukti pembayaran (di luar Uploads publik; diakses lewat action bukti-pembayaran).
    private static function paymentProofDir(): string {
        return APP_ROOT . '/App/Storage/payment_proofs/';
    }

    /**
     * Memvalidasi & menyimpan bukti pembayaran.
     * @return array [namaFile|null, pesanError]
     */
    private function savePaymentProof($file): array {

        $maxBytes = 5 * 1024 * 1024;

        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [null, 'Bukti pembayaran wajib dikirim untuk metode Transfer.'];
        }

        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            return [null, 'Ukuran bukti pembayaran terlalu besar. Maksimal 5 MB.'];
        }

        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return [null, 'Bukti pembayaran gagal diunggah. Silakan coba lagi.'];
        }

        if ((int) $file['size'] > $maxBytes) {
            return [null, 'Ukuran bukti pembayaran terlalu besar. Maksimal 5 MB.'];
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if (!isset($allowedTypes[$mimeType])) {
            return [null, 'Bukti pembayaran harus berupa gambar JPG, PNG, atau WEBP.'];
        }

        $dir = self::paymentProofDir();
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            error_log('[HIBRIZI][ORDER][PROOF] Gagal membuat folder ' . $dir);
            return [null, 'Bukti pembayaran gagal disimpan. Hubungi admin toko.'];
        }

        // Blokir akses langsung (Apache). Akses resmi lewat action bukti-pembayaran.
        $htaccess = $dir . '.htaccess';
        if (!is_file($htaccess)) {
            @file_put_contents($htaccess, "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
        }

        $fileName = ImageWebp::store($file['tmp_name'], $dir, 2400);

        if ($fileName === null) {
            error_log('[HIBRIZI][ORDER][PROOF] Gagal memindahkan file ke ' . $dir);
            return [null, 'Bukti pembayaran gagal disimpan. Hubungi admin toko.'];
        }

        return [$fileName, ''];
    }

    // Menampilkan gambar bukti pembayaran: hanya admin atau pemilik pesanan.
    public function paymentProof() {

        $id = $_GET['id'] ?? null;

        if (!isset($_SESSION['user'])) {
            http_response_code(403);
            exit('Akses ditolak.');
        }

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit('ID pesanan tidak valid.');
        }

        $db = (new Database())->getConnection();
        $orderModel = new Order($db);
        $isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';

        $order = $isAdmin
            ? $orderModel->findById((int) $id)
            : $orderModel->findByIdForUser((int) $id, (int) $_SESSION['user']['id']);

        if (!$order || empty($order['bukti_pembayaran'])) {
            http_response_code(404);
            exit('Bukti pembayaran tidak ditemukan.');
        }

        $path = self::paymentProofDir() . basename($order['bukti_pembayaran']);

        if (!is_file($path)) {
            http_response_code(404);
            exit('File bukti pembayaran tidak ditemukan.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            http_response_code(404);
            exit('File tidak valid.');
        }

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        readfile($path);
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

    // ===== Profil pelanggan =====

    private function flash(string $type, string $message): void {
        $_SESSION['profile_flash'] = ['type' => $type, 'message' => $message];
    }

    private function profileCsrfToken(): string {
        if (empty($_SESSION['profile_csrf'])) {
            $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['profile_csrf'];
    }

    private function verifyProfileCsrf(string $redirectTo): void {
        $submitted = $_POST['csrf'] ?? '';
        $expected = $_SESSION['profile_csrf'] ?? '';

        if (!is_string($submitted) || $submitted === '' || !is_string($expected) || !hash_equals($expected, $submitted)) {
            $this->flash('error', 'Permintaan tidak valid. Silakan coba lagi.');
            header('Location: ' . $redirectTo);
            exit;
        }
    }

    // Pisahkan kolom `nama` menjadi nama depan dan belakang untuk ditampilkan.
    private function splitName(string $fullName): array {
        $parts = preg_split('/\s+/u', trim($fullName), 2);

        return [$parts[0] ?? '', $parts[1] ?? ''];
    }

    public function profile() {

        $this->requireLogin('index.php?action=profil');

        $tab = (string) ($_GET['tab'] ?? 'akun');
        if (!in_array($tab, ['akun', 'alamat', 'pesanan'], true)) {
            $tab = 'akun';
        }

        $userId = (int) $_SESSION['user']['id'];
        $db = (new Database())->getConnection();

        $account = (new User($db))->findById($userId);
        if (!$account) {
            unset($_SESSION['user']);
            header('Location: index.php?action=login');
            exit;
        }

        [$firstName, $lastName] = $this->splitName((string) $account['nama']);
        $address = (new UserAddress($db))->findByUser($userId);
        $orders = $tab === 'pesanan' ? (new Order($db))->getByUser($userId) : [];

        $flash = $_SESSION['profile_flash'] ?? null;
        unset($_SESSION['profile_flash']);
        $csrf = $this->profileCsrfToken();

        // Setelah alamat disimpan dari form pesanan, pelanggan dikembalikan ke form tersebut.
        $returnTo = (string) ($_GET['return'] ?? '');
        if (!preg_match('~^index\.php\?action=buat-pesanan&id=\d+$~', $returnTo)) {
            $returnTo = '';
        }

        $statusLabels = $this->orderStatusLabels();

        require_once APP_ROOT . '/App/Public/Views/profil.php';
    }

    public function updateProfile() {

        $this->requireLogin('index.php?action=profil');
        $back = 'index.php?action=profil&tab=akun';
        $this->verifyProfileCsrf($back);

        $first = trim((string) ($_POST['nama_depan'] ?? ''));
        $last = trim((string) ($_POST['nama_belakang'] ?? ''));
        $full = trim($first . ' ' . $last);

        if ($first === '') {
            $this->flash('error', 'Nama depan wajib diisi.');
        } elseif (mb_strlen($full) < 3 || mb_strlen($full) > 50) {
            $this->flash('error', 'Nama lengkap harus terdiri dari 3-50 karakter.');
        } elseif (!preg_match("/^[\p{L}\s'-]+$/u", $full)) {
            $this->flash('error', 'Nama hanya boleh berisi huruf dan spasi.');
        } else {
            $db = (new Database())->getConnection();
            if ((new User($db))->updateName((int) $_SESSION['user']['id'], $full)) {
                $_SESSION['user']['name'] = $full;
                $this->flash('success', 'Nama berhasil diperbarui.');
            } else {
                $this->flash('error', 'Nama gagal diperbarui. Coba lagi.');
            }
        }

        header('Location: ' . $back);
        exit;
    }

    public function saveAddress() {

        $this->requireLogin('index.php?action=profil&tab=alamat');
        $back = 'index.php?action=profil&tab=alamat';

        $returnTo = (string) ($_POST['return'] ?? '');
        if (preg_match('~^index\.php\?action=buat-pesanan&id=\d+$~', $returnTo)) {
            $back .= '&return=' . rawurlencode($returnTo);
        } else {
            $returnTo = '';
        }

        $this->verifyProfileCsrf($back);

        $fields = ['nama_depan', 'nama_belakang', 'alamat', 'kota', 'no_unit', 'kelurahan', 'kecamatan', 'kode_pos', 'provinsi', 'no_wa'];
        $data = [];
        foreach ($fields as $field) {
            $data[$field] = trim((string) ($_POST[$field] ?? ''));
        }
        $data['no_wa'] = preg_replace('/[\s\-]/', '', $data['no_wa']);
        $_SESSION['old_address'] = $data;

        $fullName = trim($data['nama_depan'] . ' ' . $data['nama_belakang']);
        $error = '';

        foreach (['nama_depan', 'alamat', 'kota', 'kelurahan', 'kecamatan', 'kode_pos', 'provinsi', 'no_wa'] as $required) {
            if ($data[$required] === '') {
                $error = 'Semua kolom bertanda * wajib diisi.';
                break;
            }
        }

        if ($error === '') {
            if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 50) {
                $error = 'Nama penerima harus terdiri dari 3-50 karakter.';
            } elseif (mb_strlen($data['alamat']) < 5 || mb_strlen($data['alamat']) > 255) {
                $error = 'Alamat terlalu pendek atau terlalu panjang (5-255 karakter).';
            } elseif (!preg_match('/^\d{5}$/', $data['kode_pos'])) {
                $error = 'Kode pos harus 5 digit angka.';
            } elseif (!preg_match('/^(\+62|62|0)8[1-9][0-9]{6,11}$/', $data['no_wa'])) {
                $error = 'Nomor WhatsApp tidak valid. Contoh: 081234567890.';
            } else {
                foreach (['nama_depan' => 50, 'nama_belakang' => 50, 'kota' => 100, 'no_unit' => 50, 'kelurahan' => 100, 'kecamatan' => 100, 'provinsi' => 100] as $field => $max) {
                    if (mb_strlen($data[$field]) > $max) {
                        $error = 'Ada kolom yang terlalu panjang. Mohon dipersingkat.';
                        break;
                    }
                }
            }
        }

        if ($error !== '') {
            $this->flash('error', $error);
            header('Location: ' . $back);
            exit;
        }

        $db = (new Database())->getConnection();
        if ((new UserAddress($db))->save((int) $_SESSION['user']['id'], $data)) {
            unset($_SESSION['old_address']);

            if ($returnTo !== '') {
                header('Location: ' . $returnTo);
                exit;
            }

            $this->flash('success', 'Alamat berhasil disimpan. Data ini akan terisi otomatis saat Anda memesan.');
        } else {
            $this->flash('error', 'Alamat gagal disimpan. Coba lagi.');
        }

        header('Location: ' . $back);
        exit;
    }

    private function orderStatusLabels(): array {
        return [
            'menunggu' => 'Menunggu konfirmasi',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan'
        ];
    }

    public function orderDetail() {

        $id = $_GET['id'] ?? null;

        $this->requireLogin('index.php?action=profil&tab=pesanan');

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit('ID pesanan tidak valid.');
        }

        $db = (new Database())->getConnection();
        $order = (new Order($db))->findByIdForUser((int) $id, (int) $_SESSION['user']['id']);

        if (!$order) {
            http_response_code(404);
            exit('Pesanan tidak ditemukan.');
        }

        $statusLabels = $this->orderStatusLabels();

        require_once APP_ROOT . '/App/Public/Views/pesananDetail.php';
    }

    // ===== Laporan penjualan (admin) =====

    public function salesReport() {

        $category = (string) ($_GET['kategori'] ?? 'semua');
        $period = (string) ($_GET['periode'] ?? '1-hari');
        $view = ($_GET['laporan'] ?? 'penjualan') === 'keuntungan' ? 'keuntungan' : 'penjualan';

        $report = null;
        $reportError = false;

        try {
            $db = (new Database())->getConnection();
            $report = (new SalesReport($db))->build($category, $period, [
                'tanggal' => (string) ($_GET['tanggal'] ?? ''),
                'bulan' => $_GET['bulan'] ?? null,
                'tahun' => $_GET['tahun'] ?? null
            ]);
        } catch (Throwable $exception) {
            $reportError = true;
            error_log('[HIBRIZI][REPORT] ' . $exception->getMessage());
        }

        $activeCategory = $report['category'] ?? (isset(SalesReport::CATEGORIES[$category]) ? $category : 'semua');
        $activePeriod = $report['period'] ?? (isset(SalesReport::PERIODS[$period]) ? $period : '1-hari');

        require_once APP_ROOT . '/App/Public/Views/Admin/laporan.php';
    }

    // ===== Dashboard admin =====

    public function dashboard() {

        $database = new Database();
        $db = $database->getConnection();

        $productStats = (new Product($db))->getStats();
        $bannerStats = (new Banner($db))->getStats();

        require_once APP_ROOT . '/App/Public/Views/Admin/dashboard.php';
    }

    // Ubah JPG/PNG lama menjadi WebP, perbarui database, lalu hapus file aslinya.
    public function convertOldImages(): void {
        $db = (new Database())->getConnection();
        $uploads = APP_ROOT . '/App/Public/Uploads/';
        $targets = [
            [$uploads, [['products', 'foto'], ['product_images', 'foto']]],
            [$uploads . 'Banner/', [['banners', 'gambar']]],
            [$uploads . 'Testimoni/', [['testimonials', 'foto']]],
            [self::paymentProofDir(), [['orders', 'bukti_pembayaran']]],
        ];

        $run = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $this->verifyAdminCsrf();
        $done = $failed = $remaining = 0;

        foreach ($targets as [$dir, $columns]) {
            foreach (glob($dir . '*') ?: [] as $path) {
                if (!is_file($path) || !preg_match('/\.(jpe?g|png)$/i', $path)) {
                    continue;
                }
                // Maksimal 20 file per klik agar tidak kena batas waktu hosting.
                if (!$run || $done + $failed >= 20) {
                    $remaining++;
                    continue;
                }

                $old = basename($path);
                $new = pathinfo($old, PATHINFO_FILENAME) . '.webp';

                if (!is_file($dir . $new) && !ImageWebp::convert($path, $dir . $new, 2400)) {
                    $failed++;
                    continue;
                }

                // Jika update database gagal, exception menghentikan proses sebelum file asli dihapus.
                foreach ($columns as [$table, $column]) {
                    $db->prepare("UPDATE `$table` SET `$column` = ? WHERE `$column` = ?")->execute([$new, $old]);
                }
                unlink($path);
                $done++;
            }
        }

        // Setelah semua JPG/PNG selesai, samakan nama foto produk lama.
        if ($run && $remaining === 0) {
            foreach ($db->query('SELECT id FROM products')->fetchAll(PDO::FETCH_COLUMN) as $productId) {
                ImageWebp::renameProductPhotos($db, (int) $productId, $uploads);
            }
            $renamed = true;
        }

        $csrf = htmlspecialchars($this->adminCsrfToken(), ENT_QUOTES, 'UTF-8');
        echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
        echo '<h2>Konversi gambar lama ke WebP</h2>';
        echo "<p>Berhasil: $done. Gagal: $failed. Belum diproses: $remaining.</p>";
        if (!empty($renamed)) {
            echo '<p>Nama foto produk sudah disesuaikan.</p>';
        }
        echo '<form method="post" action="index.php?action=convert-webp">';
        echo '<input type="hidden" name="csrf" value="' . $csrf . '"><button>Proses</button></form>';
        echo '<p><a href="index.php?action=dashboard">Kembali ke dashboard</a></p>';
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

        $fileName = ImageWebp::store($tmpName, $uploadDir);

        if ($fileName === null) {
            exit("Gagal mengubah gambar ke WebP. Coba gambar lain atau perkecil resolusinya.");
        }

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

    // Harga modal opsional: kosong = belum diisi (NULL), selain itu harus angka >= 0.
    private function parseCost($value): ?string {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (!is_numeric($value) || (float) $value < 0) {
            http_response_code(400);
            exit('Harga modal harus berupa angka 0 atau lebih.');
        }

        return (string) $value;
    }

    private function adminCsrfToken(): string {
        if (empty($_SESSION['admin_csrf'])) {
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['admin_csrf'];
    }

    private function verifyAdminCsrf(): bool {
        $submitted = (string) ($_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
        $expected = (string) ($_SESSION['admin_csrf'] ?? '');
        return $submitted !== '' && $expected !== '' && hash_equals($expected, $submitted);
    }

    /**
     * Mengunggah banyak gambar dari input file `name="field[]" multiple`.
     * @return array{files:string[],error:string}
     */
    private function uploadMultipleImages(string $field, string $uploadDir, int $maxFiles = 12): array {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field]['name'] ?? null)) {
            return ['files' => [], 'error' => ''];
        }

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        $maxBytes = 5 * 1024 * 1024;
        $names = $_FILES[$field]['name'];
        $tmps = $_FILES[$field]['tmp_name'];
        $errors = $_FILES[$field]['error'];
        $sizes = $_FILES[$field]['size'];

        $uploaded = [];
        $finfo = new finfo(FILEINFO_MIME_TYPE);

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $count = count($names);
        $validIndex = 0;
        for ($i = 0; $i < $count; $i++) {
            $err = (int) ($errors[$i] ?? UPLOAD_ERR_NO_FILE);
            if ($err === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (++$validIndex > $maxFiles) {
                foreach ($uploaded as $f) {
                    $this->removeFile($uploadDir, $f);
                }
                return ['files' => [], 'error' => "Maksimal {$maxFiles} foto tambahan per unggahan."];
            }
            if ($err !== UPLOAD_ERR_OK || !is_uploaded_file((string) ($tmps[$i] ?? ''))) {
                foreach ($uploaded as $f) {
                    $this->removeFile($uploadDir, $f);
                }
                return ['files' => [], 'error' => 'Salah satu foto tambahan gagal diunggah.'];
            }
            if ((int) ($sizes[$i] ?? 0) > $maxBytes) {
                foreach ($uploaded as $f) {
                    $this->removeFile($uploadDir, $f);
                }
                return ['files' => [], 'error' => 'Ukuran setiap foto maksimal 5 MB.'];
            }

            $mime = $finfo->file((string) $tmps[$i]);
            if (!isset($allowedTypes[$mime])) {
                foreach ($uploaded as $f) {
                    $this->removeFile($uploadDir, $f);
                }
                return ['files' => [], 'error' => 'Semua foto harus berformat JPG, PNG, atau WEBP.'];
            }

            $fileName = ImageWebp::store((string) $tmps[$i], $uploadDir);
            if ($fileName === null) {
                foreach ($uploaded as $f) {
                    $this->removeFile($uploadDir, $f);
                }
                return ['files' => [], 'error' => 'Gagal menyimpan salah satu foto produk.'];
            }
            $uploaded[] = $fileName;
        }

        return ['files' => $uploaded, 'error' => ''];
    }

    public function createProduct() {
        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        $ramOptions = $productModel->getRamOptions();
        $brandOptions = $productModel->getBrandOptions();
        $adminCsrf = $this->adminCsrfToken();

        require_once APP_ROOT . '/App/Public/Views/Admin/create.php';
    }

    public function products() {

        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);

        // Pencarian di navbar dipakai untuk mengecek stok produk.
        $searchQuery = trim((string) ($_GET['q'] ?? ''));
        $products = $productModel->searchAdminProducts($searchQuery);
        $productModel->attachImageCounts($products);
        $ramOptions = $productModel->getRamOptions();
        $ramUsage = $productModel->getRamUsageCounts();
        $adminCsrf = $this->adminCsrfToken();

        require_once APP_ROOT . '/App/Public/Views/Admin/products.php';
    }

    // Memeriksa input produk di server; menghentikan request bila tidak valid.
    private function validateProductSpecs(Product $productModel): array {
        $fail = static function (string $message): void {
            http_response_code(400);
            exit($message);
        };
        $post = static fn(string $key): string => is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';

        $kategori = $post('kategori');
        if (!in_array($kategori, ['iPhone', 'Android'], true)) {
            $fail('Kategori produk tidak valid.');
        }
        $iphone = $kategori === 'iPhone';

        $stok = $post('stok');
        if (!ctype_digit($stok)) {
            $fail('Stok harus angka 0 atau lebih.');
        }

        $garansi = 'Tidak Ada';
        $ram = $ramTambahan = $batteryHealth = null;

        if ($iphone) {
            $garansi = $post('garansi');
            if (!in_array($garansi, ['iBox', 'Inter', 'Ex Inter', 'Distributor', 'Tidak Ada'], true)) {
                $fail('Garansi wajib dipilih untuk produk iPhone.');
            }
            $bh = $post('battery_health');
            if ($bh !== '') {
                if (!ctype_digit($bh) || (int) $bh < 1 || (int) $bh > 100) {
                    $fail('Battery Health harus antara 1 sampai 100.');
                }
                $batteryHealth = (int) $bh;
            }
        } else {
            $options = $productModel->getRamOptions();
            $ram = $post('ram');
            if (!in_array($ram, $options, true)) {
                $fail('RAM utama wajib dipilih.');
            }
            $ramTambahan = $post('ram_tambahan');
            if ($ramTambahan === '') {
                $ramTambahan = null;
            } elseif (!in_array($ramTambahan, $options, true)) {
                $fail('Pilihan RAM tambahan tidak valid.');
            }
        }

        // iPhone selalu Apple; field merek hanya diisi untuk Android.
        $merek = $iphone ? 'Apple' : $post('merek');
        if ($merek === '__lain__') {
            $merek = $post('merek_baru');
            if (!preg_match('/^[\p{L}\p{N}][\p{L}\p{N} .&+\-]{0,49}$/u', $merek)) {
                $fail('Nama merek baru wajib diisi (maks. 50 karakter).');
            }
        } elseif (!in_array($merek, $productModel->getBrandOptions(), true)) {
            $fail('Merek wajib dipilih.');
        }

        return [
            'kategori' => $kategori, 'garansi' => $garansi, 'stok' => (int) $stok,
            'ram' => $ram, 'ram_tambahan' => $ramTambahan,
            'battery_health' => $batteryHealth, 'merek' => $merek,
        ];
    }

    public function storeProduct() {

    // 1. Membuat koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 2. Membuat objek Product
        $productModel = new Product($db);

        // Validasi kategori, garansi, RAM, battery health, stok, dan merek.
        $spec = $this->validateProductSpecs($productModel);

        // 3. Memeriksa apakah foto utama berhasil dikirim
        if (
            !isset($_FILES['foto']) ||
            $_FILES['foto']['error'] !== UPLOAD_ERR_OK
        ) {
            die("Foto utama gagal diunggah.");
        }

        // 4. Memeriksa jenis file gambar utama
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

        // 5. Konversi foto utama ke WebP lalu simpan ke folder Uploads
        $uploadDir = APP_ROOT . '/App/Public/Uploads/';
        $foto = ImageWebp::store($_FILES['foto']['tmp_name'], $uploadDir);

        if ($foto === null) {
            die("Foto gagal dikonversi ke WebP.");
        }

        // 6. Upload foto tambahan (depan, belakang, samping, dll.) jika ada
        $extraUpload = $this->uploadMultipleImages('foto_tambahan', $uploadDir);
        if ($extraUpload['error'] !== '') {
            $this->removeFile($uploadDir, $foto);
            http_response_code(400);
            exit($extraUpload['error']);
        }

        // 7. Mengumpulkan data dari form
        $data = [
            'nama_produk' => $_POST['nama_produk'],
            'merek' => $productModel->addBrandOption($spec['merek']),
            'harga' => $_POST['harga'],
            'harga_modal' => $this->parseCost($_POST['harga_modal'] ?? ''),
            'stok' => $spec['stok'],
            'kondisi' => $_POST['kondisi'],
            'warna' => $_POST['warna'],
            'ram' => $spec['ram'],
            'ram_tambahan' => $spec['ram_tambahan'],
            'battery_health' => $spec['battery_health'],
            'memori_internal' => $_POST['memori_internal'],
            'deskripsi' => $_POST['deskripsi'],
            'foto' => $foto,
            'kategori' => $spec['kategori'],
            // Kolom garansi pada skema database NOT NULL; Android disimpan sebagai 'Tidak Ada'.
            'garansi' => $spec['garansi']
        ];

        // 8. Menyimpan produk ke database
        $productId = $productModel->createProduct($data);

        if ($productId > 0) {
            // Simpan foto utama (urutan 0) dan semua foto tambahan ke galeri
            $productModel->addProductImage($productId, $foto, 0);
            foreach ($extraUpload['files'] as $index => $extraFoto) {
                $productModel->addProductImage($productId, $extraFoto, $index + 1);
            }
            ImageWebp::renameProductPhotos($db, (int) $productId, $uploadDir);

            header('Location: index.php?action=products-admin');
            exit;
        }

        $this->removeFile($uploadDir, $foto);
        foreach ($extraUpload['files'] as $extraFoto) {
            $this->removeFile($uploadDir, $extraFoto);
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

        $productImages = $productModel->getProductImages((int) $id);
        $ramOptions = $productModel->getRamOptions();
        $brandOptions = $productModel->getBrandOptions();
        $adminCsrf = $this->adminCsrfToken();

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

        // Validasi kategori, garansi, RAM, battery health, stok, dan merek.
        $spec = $this->validateProductSpecs($productModel);

        // 4. Mengambil data produk lama
        $product = $productModel->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        $uploadDir = APP_ROOT . '/App/Public/Uploads/';
        $foto = $product['foto'];
        $replacedPrimary = false;

        // 5. Pastikan foto lama sudah tercatat di galeri jika admin menambah foto baru
        $existingImages = $productModel->getProductImages((int) $id);
        $hasPrimaryInGallery = false;
        foreach ($existingImages as $imgRow) {
            if (basename((string) $imgRow['foto']) === basename((string) $product['foto'])) {
                $hasPrimaryInGallery = true;
                break;
            }
        }
        if (!$hasPrimaryInGallery && !empty($product['foto'])) {
            $productModel->addProductImage((int) $id, (string) $product['foto'], 0);
        }

        // 6. Memeriksa apakah admin mengganti foto utama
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

            $newFoto = ImageWebp::store($_FILES['foto']['tmp_name'], $uploadDir);

            if ($newFoto === null) {
                exit("Foto gagal dikonversi ke WebP.");
            }

            $foto = $newFoto;
            $replacedPrimary = true;
        }

        // 6b. Foto tambahan (opsional, bisa lebih dari 1)
        $extraUpload = $this->uploadMultipleImages('foto_tambahan', $uploadDir);
        if ($extraUpload['error'] !== '') {
            if ($replacedPrimary) {
                $this->removeFile($uploadDir, $foto);
            }
            http_response_code(400);
            exit($extraUpload['error']);
        }

        // 7. Mengumpulkan data dari form
        $data = [
            'nama_produk' => $_POST['nama_produk'],
            'merek' => $productModel->addBrandOption($spec['merek']),
            'harga' => $_POST['harga'],
            'harga_modal' => $this->parseCost($_POST['harga_modal'] ?? ''),
            'stok' => $spec['stok'],
            'kondisi' => $_POST['kondisi'],
            'warna' => $_POST['warna'],
            'ram' => $spec['ram'],
            'ram_tambahan' => $spec['ram_tambahan'],
            'battery_health' => $spec['battery_health'],
            'memori_internal' => $_POST['memori_internal'],
            'deskripsi' => $_POST['deskripsi'],
            'foto' => $foto,
            'kategori' => $spec['kategori'],
            // Kolom garansi pada skema database NOT NULL; Android disimpan sebagai 'Tidak Ada'.
            'garansi' => $spec['garansi']
        ];

        // 8. Memperbarui database
        $result = $productModel->updateProduct($id, $data);

        if ($result) {
            if ($replacedPrimary) {
                $productModel->addProductImage((int) $id, $foto, 0);
                $productModel->setPrimaryProductPhoto((int) $id, $foto);
            }
            foreach ($extraUpload['files'] as $extraFoto) {
                $productModel->addProductImage((int) $id, $extraFoto);
            }
            ImageWebp::renameProductPhotos($db, (int) $id, $uploadDir);

            header('Location: index.php?action=products-admin');
            exit;
        }

        if ($replacedPrimary) {
            $this->removeFile($uploadDir, $foto);
        }
        foreach ($extraUpload['files'] as $extraFoto) {
            $this->removeFile($uploadDir, $extraFoto);
        }
        exit("Produk gagal diperbarui.");
    }

    public function deleteProductImage(): void {
        if (!$this->verifyAdminCsrf()) {
            http_response_code(403);
            exit('Permintaan tidak valid. Muat ulang halaman.');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $imageId = (int) ($_POST['image_id'] ?? 0);
        if ($productId <= 0 || $imageId <= 0) {
            http_response_code(400);
            exit('Parameter foto tidak valid.');
        }

        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        $product = $productModel->getProductById($productId);
        $image = $productModel->getProductImageById($imageId, $productId);

        if (!$product || !$image) {
            http_response_code(404);
            exit('Foto produk tidak ditemukan.');
        }

        $allImages = $productModel->getProductImages($productId);
        if (count($allImages) <= 1) {
            header('Location: index.php?action=edit-product&id=' . $productId . '&img_err=last');
            exit;
        }

        $wasPrimary = basename((string) $product['foto']) === basename((string) $image['foto']);
        if ($productModel->deleteProductImage($imageId, $productId)) {
            $this->removeFile(APP_ROOT . '/App/Public/Uploads/', $image['foto']);
            if ($wasPrimary) {
                $remaining = $productModel->getProductImages($productId);
                if (!empty($remaining[0]['foto'])) {
                    $productModel->setPrimaryProductPhoto($productId, (string) $remaining[0]['foto']);
                }
            }
        }

        header('Location: index.php?action=edit-product&id=' . $productId . '&img_ok=deleted');
        exit;
    }

    public function setPrimaryProductImage(): void {
        if (!$this->verifyAdminCsrf()) {
            http_response_code(403);
            exit('Permintaan tidak valid. Muat ulang halaman.');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $imageId = (int) ($_POST['image_id'] ?? 0);
        if ($productId <= 0 || $imageId <= 0) {
            http_response_code(400);
            exit('Parameter foto tidak valid.');
        }

        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        $image = $productModel->getProductImageById($imageId, $productId);

        if (!$image) {
            http_response_code(404);
            exit('Foto produk tidak ditemukan.');
        }

        $productModel->setPrimaryProductPhoto($productId, (string) $image['foto']);
        header('Location: index.php?action=edit-product&id=' . $productId . '&img_ok=primary');
        exit;
    }

    // ===== Manajemen opsi RAM ENUM dinamis (JSON, khusus admin) =====

    public function ramOptionsJson(): void {
        header('Content-Type: application/json; charset=utf-8');
        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        echo json_encode([
            'success' => true,
            'options' => $productModel->getRamOptions(),
            'usage' => $productModel->getRamUsageCounts()
        ]);
    }

    public function addRamOption(): void {
        header('Content-Type: application/json; charset=utf-8');
        if (!$this->verifyAdminCsrf()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid. Muat ulang halaman.']);
            return;
        }

        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        $result = $productModel->addRamOption((string) ($_POST['ram'] ?? ''));
        $result['usage'] = $productModel->getRamUsageCounts();
        http_response_code($result['success'] ? 200 : 400);
        echo json_encode($result);
    }

    public function deleteRamOption(): void {
        header('Content-Type: application/json; charset=utf-8');
        if (!$this->verifyAdminCsrf()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid. Muat ulang halaman.']);
            return;
        }

        $db = (new Database())->getConnection();
        $productModel = new Product($db);
        $result = $productModel->deleteRamOption((string) ($_POST['ram'] ?? ''));
        $result['usage'] = $productModel->getRamUsageCounts();
        http_response_code($result['success'] ? 200 : 400);
        echo json_encode($result);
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

        $galleryFiles = $productModel->getProductGallery($product);

        // 5. Menghapus produk dari database
        $result = $productModel->deleteProduct($id);

        if ($result) {
            // Hapus juga seluruh file foto galeri dari folder Uploads
            $uploadDir = APP_ROOT . '/App/Public/Uploads/';
            foreach ($galleryFiles as $file) {
                $this->removeFile($uploadDir, $file);
            }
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

    $statusCount = array_fill_keys(['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'], 0);
    foreach ($orders as $order) {
        if (isset($statusCount[$order['status']])) {
            $statusCount[$order['status']]++;
        }
    }

    $waitingOrders = $statusCount['menunggu'];
    $processingOrders = $statusCount['diproses'];
    $completedOrders = $statusCount['selesai'];

    // Filter cepat berdasarkan status (pesanan menunggu selalu diurutkan paling atas).
    $statusFilter = (string) ($_GET['status'] ?? '');
    if (!isset($statusCount[$statusFilter])) {
        $statusFilter = '';
    }
    if ($statusFilter !== '') {
        $orders = array_values(array_filter($orders, function ($order) use ($statusFilter) {
            return $order['status'] === $statusFilter;
        }));
    }

    require_once APP_ROOT . '/App/Public/Views/Admin/order.php';
}

// Notifikasi pesanan baru (JSON) untuk badge di menu admin.
public function orderNotification() {

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    try {
        $db = (new Database())->getConnection();
        echo json_encode((new Order($db))->getWaitingSummary());
    } catch (Throwable $exception) {
        error_log('[HIBRIZI][NOTIF] ' . $exception->getMessage());
        http_response_code(500);
        echo json_encode(['waiting' => 0, 'latest_id' => 0, 'error' => true]);
    }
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