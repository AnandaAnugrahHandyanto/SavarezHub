# Roadmap Savarez Hub

Roadmap ini menguraikan fase-fase pengembangan Savarez Hub. Setiap fase akan fokus pada kumpulan fitur inti dan tujuan tertentu untuk memastikan pengembangan yang terstruktur dan terukur.

## Fase 1: Foundation (Q3 - Q4 2026)
**Tujuan:** Membangun dasar arsitektur, struktur proyek, dan komponen inti yang memungkinkan pengembangan di masa depan.
-   Inisialisasi Proyek dan Struktur Direktori.
-   Penyiapan Repositori Git.
-   Dokumentasi Awal: README, VISION, PROJECT_OVERVIEW, ARCHITECTURE.
-   Desain Database Awal (Skema Konsep).
-   Desain REST API Awal (Spesifikasi Konsep).
-   **Backend Minimal:** Autentikasi dasar (pengguna lokal), pengelolaan sesi.
-   **Savarez Agent Minimal:** Instalasi dan *heartbeat* (agen hanya melaporkan keberadaan).
-   **Desain Sistem Komunikasi:** Hub <-> Agent (HTTP/S, WebSocket).

## Fase 2: Core Hub (Q1 - Q2 2027)
**Tujuan:** Mengembangkan fungsionalitas inti untuk interaksi dasar dengan server dan manajemen pengguna.
-   **Server Management:**
    -   Menambahkan/Menghapus Server.
    -   Melihat status dasar server (online/offline).
    -   Eksekusi perintah dasar di server melalui Savarez Agent (misal: `uptime`, `ls`).
-   **User Management:**
    -   Registrasi/Login pengguna.
    -   Manajemen profil pengguna.
    -   Peran dan Hak Akses (RBAC) dasar.
-   **REST API:** Endpoint untuk manajemen server dan autentikasi.
-   **Frontend:** Antarmuka dasar untuk navigasi, login, dan daftar server.

## Fase 3: Monitoring (Q3 - Q4 2027)
**Tujuan:** Mengimplementasikan kemampuan *monitoring* dasar untuk performa server dan *resource*.
-   **Real-time Monitoring:** CPU, Memori, Disk I/O, Network Usage (melalui Savarez Agent).
-   Visualisasi Data Monitoring di *dashboard* (grafik sederhana).
-   **Alerting System:** Notifikasi dasar untuk ambang batas *resource* yang terlampaui.
-   **Log Viewer:** Melihat *log* sistem dasar dari server.

## Fase 4: Deployment (Q1 - Q2 2028)
**Tujuan:** Menyediakan fitur untuk *deployment* aplikasi sederhana dan manajemen konfigurasi.
-   **Application Deployment:**
    -   Mendukung *deployment* berbasis Git (pull repository).
    -   Eksekusi *script deployment* kustom di server.
-   **Configuration Management:**
    -   Distribusi file konfigurasi ke server.
    -   Manajemen variabel lingkungan.
-   **Version Control Integration:** Integrasi dasar dengan Git.

## Fase 5: Projects (Q3 - Q4 2028)
**Tujuan:** Mengelola *project development* secara terpusat, termasuk lingkungan dan *dependencies*.
-   **Project Creation & Management:**
    -   Definisi *project* (nama, deskripsi, server terkait, repositori).
    -   Manajemen *environment* *project* (PHP versions, Node.js, Python).
-   **Task Automation:** Menjalankan *script* atau *command* yang telah ditentukan untuk *project* tertentu.

## Fase 6: Documentation (Q1 - Q2 2029)
**Tujuan:** Mengembangkan sistem dokumentasi internal yang terintegrasi.
-   **Wiki Internal:** Fitur *wiki* terintegrasi untuk mendokumentasikan *project*, server, dan prosedur operasional.
-   **Markdown Support:** Penulisan dokumentasi dengan Markdown.
-   **Search Functionality:** Pencarian cepat di seluruh dokumentasi.

## Fase 7: Automation (Q3 - Q4 2029)
**Tujuan:** Memperluas kemampuan otomatisasi dan *scheduling* tugas.
-   **Scheduled Tasks:** Menjadwalkan *script* atau *command* untuk dijalankan secara periodik (mirip Cron Job).
-   **Event-Driven Automation:** Memicu *action* berdasarkan *event* *monitoring* atau *log*.
-   **Custom Script Execution:** Mengelola dan menjalankan *script* kustom di *group* server.

## Fase 8: Plugin System (Q1 - Q2 2030)
**Tujuan:** Membangun arsitektur *plugin* yang kuat untuk memperluas fungsionalitas inti.
-   **Plugin API:** Mendefinisikan antarmuka dan *SDK* untuk pengembangan *plugin*.
-   **Plugin Management:** Instalasi, aktivasi, dan deaktivasi *plugin* dari *dashboard*.
-   Contoh *plugin* (misal: integrasi notifikasi pihak ketiga).

## Fase 9: AI Assistant (Q3 - Q4 2030 dan seterusnya)
**Tujuan:** Mengintegrasikan kemampuan AI untuk *insight* cerdas, otomatisasi prediktif, dan *natural language interaction*.
-   **Smart Alerting:** Analisis *pattern* *log* dan *metrik* untuk peringatan yang lebih cerdas.
-   **Root Cause Analysis Assistant:** Membantu mengidentifikasi akar masalah berdasarkan data *monitoring* dan *log*.
-   **Natural Language Interface:** Mengelola server dan *project* melalui perintah bahasa alami (misal: "restart web server di server-prod-01").
-   **Code Generation Assistant:** Membantu dalam membuat *script* otomatisasi atau konfigurasi.