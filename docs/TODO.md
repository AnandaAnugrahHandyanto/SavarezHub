# TODO Savarez Hub

Daftar tugas ini menguraikan pekerjaan yang perlu dilakukan untuk proyek Savarez Hub. Ini adalah daftar dinamis yang akan diperbarui seiring berjalannya proyek.

## Umum
-   [ ] Tentukan *framework* JavaScript untuk *frontend*.
-   [ ] Pilih bahasa pemrograman dan *framework* untuk Savarez Agent (Go atau Python).
-   [ ] Tentukan strategi *database* akhir (MySQL atau PostgreSQL, ORM).
-   [ ] Setup repositori Git di GitHub/GitLab.
-   [ ] Konfigurasi CI/CD awal.

## Dokumentasi
-   [ ] Lengkapi detail di semua file `.md` yang ada.
-   [ ] Buat *mockup* desain awal di direktori `design/`.
-   [ ] Buat panduan instalasi lengkap untuk Savarez Hub dan Agent.
-   [ ] Tulis *API Reference* untuk REST API (backend dan agent).

## Fase 1: Foundation
-   [ ] Implementasi autentikasi dan otorisasi dasar di backend (Laravel).
-   [ ] Buat Savarez Agent minimal dengan *heartbeat* dan kemampuan eksekusi perintah dasar.
-   [ ] Tentukan protokol komunikasi yang aman antara Hub dan Agent.
-   [ ] Implementasi sistem pengelolaan sesi di backend.

## Fase 2: Core Hub
-   [ ] Buat modul manajemen server di backend.
-   [ ] Bangun *frontend* dasar untuk daftar server dan detail.
-   [ ] Implementasi endpoint API untuk manajemen server dan eksekusi perintah.
-   [ ] Kembangkan modul manajemen pengguna (CRUD user, peran).

## Fase 3: Monitoring
-   [ ] Desain skema *database* untuk metrik *monitoring*.
-   [ ] Implementasi koleksi metrik di Savarez Agent (CPU, Memori, Disk, Jaringan).
-   [ ] Bangun visualisasi metrik di *frontend*.
-   [ ] Kembangkan sistem peringatan dasar.

## Riset
-   [ ] Riset lebih lanjut tentang teknologi *real-time communication* (WebSockets) untuk *monitoring*.
-   [ ] Evaluasi solusi *containerization* (Docker, Kubernetes) untuk *deployment*.
-   [ ] Eksplorasi solusi *log aggregation* (Elasticsearch, Loki).
-   [ ] Pelajari *best practices* untuk membangun sistem *plugin* yang aman dan fleksibel.
-   [ ] Riset integrasi LLM untuk fitur AI Assistant.

Prioritas akan ditentukan dalam diskusi selanjutnya. Setiap item yang diselesaikan harus ditandai dengan `[x]`.