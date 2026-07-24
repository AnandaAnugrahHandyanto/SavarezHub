# Panduan Pengembangan Savarez Hub

Panduan ini ditujukan bagi *developer* yang ingin berkontribusi pada Savarez Hub atau mengembangkan *plugin*.

## 1. Lingkungan Pengembangan

### Prasyarat
-   Git
-   Docker dan Docker Compose (direkomendasikan untuk lingkungan lokal)
-   PHP 8.2+
-   Composer
-   Node.js (LTS) dan NPM/Yarn
-   MySQL/PostgreSQL Client
-   Go (untuk Savarez Agent)
-   Python (opsional, untuk *script* Agent atau AI)

### Penyiapan Lingkungan Lokal (Docker Compose)
Direkomendasikan menggunakan Docker Compose untuk konsistensi lingkungan.
1.  **Clone Repositori:**
    ```bash
    git clone https://github.com/savarez/savarez-hub.git
    cd savarez-hub
    ```
2.  **Buat File `.env`:**
    ```bash
    cp .env.example .env
    ```
    Sesuaikan variabel lingkungan di `.env` sesuai kebutuhan.
3.  **Bangun dan Jalankan Kontainer:**
    ```bash
    docker-compose up -d --build
    ```
4.  **Masuk ke Kontainer Backend:**
    ```bash
    docker-compose exec backend bash
    ```
5.  **Instal Dependensi Backend:**
    ```bash
    composer install
    php artisan key:generate
    php artisan migrate --seed
    ```
6.  **Instal Dependensi Frontend:** (Jika sudah ada)
    ```bash
    cd frontend # atau lokasi frontend
    npm install
    npm run dev # atau build
    ```
7.  **Akses Aplikasi:**
    Savarez Hub akan tersedia di `http://localhost:8000` (atau port yang dikonfigurasi).

### Penyiapan Savarez Agent Lokal
Untuk pengembangan Agent, ikuti panduan di direktori `agent/`.

## 2. Struktur Proyek
-   **`backend/`:** Kode sumber aplikasi utama Savarez Hub (Laravel).
-   **`frontend/`:** Kode sumber antarmuka pengguna (jika terpisah).
-   **`agent/`:** Kode sumber Savarez Agent (Go/Python).
-   **`docs/`:** Seluruh dokumentasi proyek.
-   **`database/`:** Migrasi dan *seeder* database.
-   **`scripts/`:** *Script* utilitas atau otomatisasi.
-   **`testing/`:** Unit dan *integration test*.

## 3. Konvensi Kode
-   **PHP (Laravel):** Ikuti PSR-1, PSR-12. Gunakan `php-cs-fixer`.
-   **JavaScript/TypeScript (Frontend):** Ikuti standar ESLint yang dikonfigurasi.
-   **Go (Agent):** Ikuti `go fmt` dan `golint`.
-   **Penamaan:** Gunakan *camelCase* untuk variabel, *PascalCase* untuk kelas, *snake_case* untuk nama *database* dan *migration*.

## 4. Proses Kontribusi
1.  *Fork* repositori `savarez/savarez-hub`.
2.  Buat *branch* fitur baru dari `main` (`git checkout -b feature/nama-fitur`).
3.  Lakukan perubahan dan komit secara atomik.
4.  Tulis *unit test* dan *integration test* yang relevan.
5.  Pastikan semua *test* lolos dan kode memenuhi standar kualitas.
6.  *Rebase* dengan *branch* `main` terbaru.
7.  Buat *pull request* ke repositori utama.

## 5. Testing
-   **Unit Tests:** Fokus pada pengujian komponen individual secara terisolasi.
-   **Integration Tests:** Menguji interaksi antara beberapa komponen.
-   **End-to-End Tests:** Menguji alur pengguna lengkap (untuk frontend).
-   Jalankan *test* dengan: `php artisan test` (backend), `go test ./...` (agent), `npm test` (frontend).

## 6. Dokumentasi
-   Setiap fitur baru harus didokumentasikan di `docs/FEATURES.md` dan `docs/DEVELOPMENT_GUIDE.md` jika ada perubahan pada alur pengembangan.
-   Perubahan *roadmap* di `docs/ROADMAP.md`.
-   Catatan perubahan di `docs/CHANGELOG.md`.

## 7. Bantuan
Jika menghadapi masalah atau memiliki pertanyaan, silakan buka *issue* di repositori GitHub atau diskusikan di saluran komunikasi tim.