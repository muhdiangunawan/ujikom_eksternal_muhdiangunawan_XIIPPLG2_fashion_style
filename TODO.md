# TODO: Tambahkan CRUD untuk Mengelola Data Pelanggan

## Tugas Utama
- Tambahkan fitur CRUD (Create, Read, Update, Delete) untuk mengelola data pelanggan di halaman admin.

## Langkah-langkah
- [ ] Tambahkan route resource untuk kelola-pelanggan di routes/web.php.
- [ ] Buat PelangganCrudController dengan metode CRUD (index, create, store, edit, update, destroy).
- [ ] Buat view admin untuk pelanggan: index, create, edit.
- [ ] Update view pelanggan/index.blade.php untuk menambahkan tombol edit dan delete.
- [ ] Test fungsionalitas CRUD.

## File yang Terpengaruh
- routes/web.php
- app/Http/Controllers/PelangganCrudController.php (baru)
- resources/views/pelanggan/admin/index.blade.php (baru)
- resources/views/pelanggan/admin/create.blade.php (baru)
- resources/views/pelanggan/admin/edit.blade.php (baru)
- resources/views/pelanggan/index.blade.php
