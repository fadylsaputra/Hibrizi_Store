# Struktur CSS Hibrizi Store

File `style.css` sekarang menjadi file utama (importer). Jangan menghapus atau mengubah urutan `@import` tanpa menguji ulang tampilan karena urutannya mempertahankan cascade lama.

## CSS utama
- `01-base-navigation.css`: reset, gaya dasar, dan navbar dari stylesheet utama.
- `02-promo-banner.css`: banner promosi utama.
- `03-public-catalog.css`: header katalog dan kartu produk.
- `04-admin-dashboard.css`: dashboard admin.
- `05-category-pages.css`: halaman kategori iPhone dan Android.
- `06-admin-layout.css`: layout sidebar admin.
- `07-admin-management.css`: formulir dan manajemen data admin.
- `08-banner-slider.css`: komponen slider banner.
- `09-navbar-responsive.css`: aturan responsif navbar.
- `order.css`: gaya halaman pemesanan dan sukses.

## CSS khusus halaman
Folder `pages/` berisi CSS yang sebelumnya ditulis langsung di dalam tag `<style>` pada file PHP. File tersebut sekarang dipanggil di lokasi yang sama melalui tag `<link>`.

Aturan penting: pertahankan selector, nilai properti, media query, dan urutan pemuatan saat melakukan desain ulang. File CSS dipisahkan untuk memudahkan pemeliharaan, bukan untuk mengubah desain.
