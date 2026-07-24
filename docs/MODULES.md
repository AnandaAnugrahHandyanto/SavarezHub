# Modul Fungsional Savarez Hub

Berikut adalah daftar modul fungsional yang akan membentuk Savarez Hub, tanpa detail implementasi pada tahap ini. Setiap modul mewakili area fungsionalitas yang berbeda dan akan dirancang agar dapat diintegrasikan satu sama lain.

## Modul Inti

1.  **Dashboard**
    *   **Fungsi:** Menyajikan gambaran umum dan ringkasan status dari seluruh sistem, server, dan *project*. Titik masuk utama bagi pengguna.
    *   **Komponen:** Widget, grafik ringkasan, notifikasi penting.

2.  **Server Management**
    *   **Fungsi:** Mengelola daftar server yang terdaftar, informasi detail setiap server, status *online/offline*, dan operasi dasar.
    *   **Komponen:** Daftar server, detail server (CPU, RAM, Disk, OS), *action* (hidupkan/matikan/restart/eksekusi perintah).

3.  **Monitoring**
    *   **Fungsi:** Mengumpulkan, menyimpan, dan menampilkan metrik performa *real-time* dan historis dari server.
    *   **Komponen:** Grafik metrik (CPU, Memori, Jaringan, Disk I/O), *event logs*, *alerting rules*.

4.  **Projects**
    *   **Fungsi:** Mengelola definisi *project* pengembangan, lingkungan, *dependencies*, dan *deployment target*.
    *   **Komponen:** Daftar *project*, detail *project*, *environment variables*, *script* terkait *project*.

5.  **Deployment**
    *   **Fungsi:** Mengotomatisasi proses *deployment* aplikasi ke satu atau beberapa server.
    *   **Komponen:** Definisi *deployment pipeline*, integrasi Git, *deployment history*, *rollback*.

6.  **Backups**
    *   **Fungsi:** Mengelola strategi *backup* data server dan *database*, serta proses *recovery*.
    *   **Komponen:** Konfigurasi jadwal *backup*, daftar *backup* tersedia, *restore points*.

7.  **Logs**
    *   **Fungsi:** Mengumpulkan, memfilter, mencari, dan menampilkan *log* dari berbagai sumber di server.
    *   **Komponen:** Log viewer terpusat, filter log, *pattern matching*, *log rotation*.

8.  **Documentation**
    *   **Fungsi:** Menyediakan sistem *wiki* atau basis pengetahuan internal untuk mendokumentasikan server, *project*, dan prosedur operasional.
    *   **Komponen:** Editor Markdown, manajemen halaman, pencarian, *versioning* dokumentasi.

9.  **Notifications**
    *   **Fungsi:** Mengelola dan mengirimkan notifikasi (email, Telegram, Slack, dll.) berdasarkan *event* atau *alert*.
    *   **Komponen:** Konfigurasi notifikasi, *notification history*.

10. **Authentication**
    *   **Fungsi:** Mengelola proses *login*, *logout*, dan identitas pengguna.
    *   **Komponen:** Form *login*, manajemen sesi, *password reset*, 2FA (opsional).

11. **Users**
    *   **Fungsi:** Mengelola pengguna Savarez Hub, peran (RBAC), dan hak akses mereka terhadap server dan *project*.
    *   **Komponen:** Daftar pengguna, manajemen peran, penugasan izin.

12. **Plugins**
    *   **Fungsi:** Menyediakan mekanisme untuk memperluas fungsionalitas Savarez Hub melalui *plugin* pihak ketiga atau kustom.
    *   **Komponen:** Manajemen *plugin* (instal/hapus/aktifkan/nonaktifkan), *plugin marketplace* (jangka panjang).

13. **Settings**
    *   **Fungsi:** Mengelola konfigurasi global Savarez Hub, seperti *proxy*, *email settings*, *branding*, dan pengaturan keamanan.
    *   **Komponen:** General settings, security settings, integrations.

## Savarez Agent

1.  **Savarez Agent (Standalone)**
    *   **Fungsi:** Aplikasi ringan yang diinstal pada setiap server Linux target untuk berkomunikasi dengan Savarez Hub dan mengeksekusi perintah.
    *   **Komponen:** Komunikasi API, *command executor*, *metric collector*, *heartbeat*, *log shipper*.

Daftar modul ini akan menjadi panduan untuk pengembangan fitur dan pembagian tanggung jawab dalam arsitektur Savarez Hub.