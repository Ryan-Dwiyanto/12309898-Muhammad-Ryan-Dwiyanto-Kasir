# CRUD Produk Implementation

## Steps:
- [x] 1. Create produks table migration (nama, harga decimal, stok int, gambar string)
- [x] 2. Create app/Models/Produk.php model
- [x] 3. Create app/Http/Controllers/ProdukController.php (CRUD + updateStok, file upload, Rp format)
- [x] 4. Update routes/web.php (resource + updateStok)
- [x] 5. Update produk views (dynamic data, forms @csrf/route, JS Rp format for harga, modal AJAX)
- [x] 6. Update dashboard.blade.php (dynamic count)
- [x] 7. Create database/seeders/ProdukSeeder.php
- [x] 8. Run php artisan migrate, db:seed --class=ProdukSeeder, storage:link
- [x] 9. Test CRUD
