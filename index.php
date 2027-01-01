<?php
// Resolve every application include/upload from this file's directory.
if (!defined('APP_ROOT')) {
    define('APP_ROOT', __DIR__);
}

// Jam toko (WITA); koneksi database juga memakai +08:00 (lihat DatabaseConfig).
date_default_timezone_set('Asia/Makassar');

session_start();

require_once APP_ROOT . '/App/Controller/ViewController.php';
require_once APP_ROOT . '/App/Controller/AuthController.php';

$viewController = new ViewController();
$authController = new AuthController();

$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

// Route yang hanya boleh diakses admin (juga dipakai navbar untuk menyembunyikan pencarian)
define('HIBRIZI_ADMIN_ACTIONS', [
    'dashboard', 'convert-webp',
    'products-admin', 'create-product', 'store-product',
    'edit-product', 'update-product', 'delete-product',
    'delete-product-image', 'set-primary-product-image',
    'ram-options', 'add-ram-option', 'delete-ram-option',
    'banners', 'create-banner', 'store-banner',
    'edit-banner', 'update-banner', 'delete-banner',
    'orders-admin', 'update-order-status', 'order-notif', 'laporan-penjualan',
    'testimonials', 'store-testimonial', 'update-testimonial-status', 'delete-testimonial'
]);
$adminActions = HIBRIZI_ADMIN_ACTIONS;

if (in_array($action, $adminActions, true)) {

    if (!isset($_SESSION['user'])) {
        header('Location: index.php?action=login');
        exit;
    }

    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit("Akses ditolak. Halaman ini khusus admin.");
    }
}

switch ($action) {

    case 'convert-webp':
        $viewController->convertOldImages();
        break;

// Public routes

    case 'index':
    case 'beranda':

       $viewController->beranda();
        break;

    case 'iphone':
    case 'android':
        $viewController->category($action);
        break;

    case 'detail-produk':
        $viewController->detailProduk();
        break;

    case 'contact':
    case 'kontak':
        $viewController->contact();
        break;

    case 'keranjang':
        $viewController->productFeaturePage('keranjang');
        break;

    case 'keranjang-toggle':
        if ($method === 'POST') {
            $viewController->toggleKeranjang();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;


    // Pemesanan (wajib login, dicek di controller)
    case 'buat-pesanan':
        if ($method === 'GET') {
            $viewController->orderForm();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'simpan-pesanan':
        if ($method === 'POST') {
            $viewController->storeOrder();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'pesanan-sukses':
        $viewController->orderSuccess();
        break;

    // Gambar bukti pembayaran (admin atau pemilik pesanan; dicek di controller)
    case 'bukti-pembayaran':
        $viewController->paymentProof();
        break;

    // Profil pelanggan (wajib login, dicek di controller)
    case 'profil':
        if ($method === 'GET') {
            $viewController->profile();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'update-profil':
        if ($method === 'POST') {
            $viewController->updateProfile();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'simpan-alamat':
        if ($method === 'POST') {
            $viewController->saveAddress();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'pesanan-detail':
        if ($method === 'GET') {
            $viewController->orderDetail();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

// User authentication routes
    case 'login':
        if ($method === 'GET') {
            $viewController->login();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'logout':

        if ($method === 'GET') {

            // Menghapus data pengguna dari session
            unset($_SESSION['user']);

            // Mengarahkan pengguna ke halaman login
            header('Location: index.php?action=login');
            exit;

        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

    break;

case 'authenticate':
        if ($method === 'POST') {

            $result = $authController->login();

// Jika login berhasil, simpan data user ke session
            if ($result['success']) {
            session_regenerate_id(true);
            $_SESSION['user'] = $result['user'];

            // Jika sebelumnya diarahkan dari halaman pemesanan, kembali ke sana
            if (!empty($_SESSION['redirect_after_login'])) {
                $result['redirect'] = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
            }
        }

            header('Content-Type: application/json');

            echo json_encode($result);

        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
    break;

case 'register':

if ($method === 'GET') {
            $viewController->register();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
    break;

    case 'store-register':

        if ($method === 'POST') {

            // 1. Mengambil token dari form dan session
            $submittedToken = $_POST['register_token'] ?? '';
            $sessionToken = $_SESSION['register_token'] ?? '';

        // 2. Memeriksa kecocokan token
        if (
            !is_string($submittedToken) ||
            !is_string($sessionToken) ||
            $submittedToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['register_message'] = 'Permintaan tidak valid. Silakan coba lagi.';
            $_SESSION['register_success'] = false;

            header('Location: index.php?action=register');
            exit;
        }

            // 3. Menghapus token agar tidak digunakan kembali
            unset($_SESSION['register_token']);

            // 4. Proses registrasi
            $result = $authController->register();

            // 5. Menyimpan data lama jika registrasi gagal
            if ($result['success']) {
                unset($_SESSION['old_register']);
            } else {
                $_SESSION['old_register'] = [
                    'nama' => $_POST['nama'] ?? '',
                    'email' => $_POST['email'] ?? ''
                ];
            }

        // 6. Menyimpan pesan hasil registrasi
        $_SESSION['register_message'] = $result['message'];
        $_SESSION['register_success'] = $result['success'];

        // 7. Kembali ke halaman register
        header('Location: index.php?action=register');
        exit;

    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }

    break;

// Admin routes

    case 'dashboard':
        $viewController->dashboard();
        break;

    case 'products-admin':
        if ($method === 'GET') {
            $viewController->products();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'create-product':

        if ($method === 'GET') {
            $viewController->createProduct();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

    case 'store-product':

        if ($method === 'POST') {
            $viewController->storeProduct();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

    case 'edit-product':

        if ($method === 'GET') {
            $viewController->editProduct();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

    case 'update-product':
         if ($method === 'POST') {
             $viewController->updateProduct();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

case 'delete-product':

        if ($method === 'POST') {
            $viewController->deleteProduct();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

    case 'delete-product-image':
        if ($method === 'POST') {
            $viewController->deleteProductImage();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'set-primary-product-image':
        if ($method === 'POST') {
            $viewController->setPrimaryProductImage();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'ram-options':
        if ($method === 'GET') {
            $viewController->ramOptionsJson();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'add-ram-option':
        if ($method === 'POST') {
            $viewController->addRamOption();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'delete-ram-option':
        if ($method === 'POST') {
            $viewController->deleteRamOption();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

// Order Admin routes

case 'orders-admin':

    if ($method === 'GET') {
        $viewController->orders();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }

    break;

case 'update-order-status':

    if ($method === 'POST') {
        $viewController->updateOrderStatus();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }

    break;


case 'order-notif':

    if ($method === 'GET') {
        $viewController->orderNotification();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }

    break;

// Laporan penjualan
case 'laporan-penjualan':

    if ($method === 'GET') {
        $viewController->salesReport();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }

    break;

// Testimoni pelanggan
case 'testimonials':
    if ($method === 'GET') {
        $viewController->testimonials();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }
    break;

case 'store-testimonial':
    if ($method === 'POST') {
        $viewController->storeTestimonial();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }
    break;

case 'update-testimonial-status':
    if ($method === 'POST') {
        $viewController->updateTestimonialStatus();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }
    break;

case 'delete-testimonial':
    if ($method === 'POST') {
        $viewController->deleteTestimonial();
    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }
    break;

break;

        // banner Admin routes

    case 'banners':

        if ($method === 'GET') {
            $viewController->banners();
        }

        break;

    case 'create-banner':

        if ($method === 'GET') {
            $viewController->createBanner();
        }

        break;

    case 'store-banner':

        if ($method === 'POST') {
            $viewController->storeBanner();
        }

        break;

    case 'edit-banner':

        if ($method === 'GET') {
            $viewController->editBanner();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

    case 'update-banner':

        if ($method === 'POST') {
            $viewController->updateBanner();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

    case 'delete-banner':

        if ($method === 'POST') {
            $viewController->deleteBanner();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

        break;

default:
        http_response_code(404);
        echo "Endpoint tidak ditemukan.";
        break;
}