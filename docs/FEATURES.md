# Fitur-Fitur Savarez Hub (Konsep Awal)

Berikut adalah daftar konseptual fitur yang direncanakan untuk Savarez Hub, diorganisir berdasarkan modul terkait. Daftar ini akan berkembang seiring dengan fase pengembangan.

## 1. Server Management
-   **Menambahkan/Menghapus Server:** Integrasi mudah server baru dengan Savarez Agent.
-   **Daftar Server:** Tampilan terpusat dari semua server yang terdaftar.
-   **Detail Server:** Informasi OS, CPU, RAM, Disk, IP, Uptime.
-   **Operasi Dasar Server:** Reboot, Shutdown, Start, Stop (melalui Agent).
-   **Manajemen Proses:** Melihat dan mengelola proses yang berjalan (start/stop/restart).
-   **Manajemen Layanan:** Mengelola layanan sistem (systemd, init.d).
-   **Manajemen File:** Browser file dasar, upload/download file.
-   **Manajemen User Server:** Tambah/hapus user lokal di server target.

## 2. Monitoring
-   **Grafik Real-time:** Metrik CPU, Memori, Disk I/O, Network Usage.
-   **Grafik Historis:** Tren performa dari waktu ke waktu.
-   **Custom Metrics:** Kemampuan untuk menambahkan metrik kustom dari *script* atau aplikasi.
-   **Alerting Rules:** Menentukan ambang batas dan kondisi untuk memicu notifikasi.
-   **Downtime Monitoring:** Melacak waktu tidak aktif server.

## 3. Projects
-   **Project Lifecycle Management:** Buat, edit, hapus *project*.
-   **Environment Management:** Konfigurasi PHP versions, Node.js versions, Python interpreters per *project*.
-   **Dependencies Management:** Integrasi dengan Composer, NPM, Pip.
-   **Domain Management:** Mengelola domain yang terkait dengan *project*.
-   **SSH Key Management:** Mengelola kunci SSH untuk *deployment* dan akses server.

## 4. Deployment
-   **Git Integration:** *Pull* kode dari repositori Git (GitHub, GitLab, Bitbucket, Gitea).
-   **Deployment Hooks:** Menjalankan *script* sebelum/sesudah *deployment*.
-   **Zero-Downtime Deployment:** Strategi *deployment* untuk meminimalkan *downtime*.
-   **Deployment Rollback:** Kemampuan untuk mengembalikan ke versi *deployment* sebelumnya.
-   **Multi-Server Deployment:** *Deploy* ke beberapa server sekaligus.

## 5. Backups
-   **Scheduled Backups:** Mengatur jadwal *backup* otomatis (harian, mingguan, bulanan).
-   **Database Backups:** MySQL, PostgreSQL *dump* otomatis.
-   **File Backups:** *Backup* direktori atau file tertentu.
-   **Cloud Storage Integration:** Penyimpanan *backup* ke S3, Google Cloud Storage, Dropbox.
-   **Restore Functionality:** Kemampuan untuk mengembalikan *backup* dengan mudah.

## 6. Logs
-   **Centralized Log Viewer:** Melihat *log* dari semua server di satu tempat.
-   **Log Filtering & Search:** Filter berdasarkan level, *keyword*, tanggal.
-   **Log Aggregation:** Mengumpulkan *log* dari berbagai sumber (syslog, aplikasi).
-   **Real-time Log Streaming:** Melihat *log* secara *real-time*.

## 7. Automation
-   **Custom Script Execution:** Mengunggah dan menjalankan *script* (Bash, Python) di server.
-   **Scheduled Tasks (Cron-like):** Menjadwalkan *script* atau perintah.
-   **Event-Driven Automation:** Memicu *action* berdasarkan *event* sistem atau *monitoring*.
-   **Task Templates:** Menggunakan *template* untuk tugas-tugas umum.

## 8. Authentication & Authorization
-   **User Registration & Login:** Sistem akun pengguna lokal.
-   **Role-Based Access Control (RBAC):** Menentukan peran dan izin pengguna.
-   **2-Factor Authentication (2FA):** Meningkatkan keamanan akun.
-   **API Tokens:** Untuk integrasi programatik.

## 9. Plugin System
-   **Plugin Marketplace:** Menjelajahi dan menginstal *plugin*.
-   **Custom Plugin Development:** *SDK* untuk membuat *plugin* sendiri.
-   **Extensible UI & Backend:** *Plugin* dapat menambahkan *endpoint* API dan komponen UI.

## 10. AI Assistant
-   **Smart Alerts:** Analisis *pattern* untuk peringatan yang lebih cerdas dan prediktif.
-   **Root Cause Analysis:** Bantuan AI dalam mendiagnosis masalah server.
-   **Natural Language Commands:** Interaksi dengan Savarez Hub menggunakan bahasa alami.
-   **Script/Configuration Generation:** Membantu membuat *script* otomatisasi atau file konfigurasi.

Fitur-fitur ini akan dikembangkan secara iteratif sesuai dengan *roadmap* dan prioritas Master.