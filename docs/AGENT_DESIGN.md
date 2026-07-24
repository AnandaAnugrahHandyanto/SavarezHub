# Desain Savarez Agent

Dokumen ini menjelaskan desain Savarez Agent secara komprehensif, mencakup gambaran umum, tanggung jawab, siklus hidup, deteksi kapabilitas, komunikasi, keamanan, alur eksekusi perintah, mekanisme pembaruan, sistem plugin, dan potensi ekspansi di masa depan.

## 1. Overview

### Apa itu Savarez Agent

Savarez Agent adalah aplikasi ringan dan aman yang diinstal pada setiap server Linux target yang akan dikelola oleh Savarez Hub. Agent bertindak sebagai jembatan komunikasi dan lapisan eksekusi antara Savarez Hub (server kontrol) dan sistem operasi Linux yang mendasarinya.

### Mengapa Agent Diperlukan

Agent diperlukan untuk mengatasi tantangan dalam mengelola server Linux secara remote dan terpusat:
-   **Akses Aman:** Memberikan saluran komunikasi yang aman dan terautentikasi ke server target, bahkan di balik firewall atau NAT.
-   **Eksekusi Perintah Terstandardisasi:** Menyediakan API yang seragam untuk menjalankan perintah dan skrip, terlepas dari distribusi Linux yang digunakan.
-   **Pengumpulan Data:** Efisien dalam mengumpulkan metrik performa dan log sistem.
-   **Otomatisasi:** Memungkinkan Savarez Hub untuk mengotomatisasi tugas-tugas operasional tanpa memerlukan akses SSH langsung yang berpotensi rumit atau kurang aman bagi sistem yang sangat terisolasi.
-   **Abstraksi OS:** Mengabstraksi perbedaan antar distribusi Linux (misal: `apt` vs `yum`, `systemd` vs `sysvinit`).

### Peran Agent dalam Arsitektur Savarez Hub

Dalam arsitektur Savarez Hub, Savarez Agent adalah komponen krusial yang berada di Linux Server. Perannya adalah:
-   **Execution Layer:** Mengeksekusi perintah dan skrip yang dikirim dari Savarez Hub.
-   **Data Collection Layer:** Mengumpulkan data sistem (metrik, log, informasi hardware/software) dan mengirimkannya ke Savarez Hub.
-   **Communication Endpoint:** Menjadi titik akhir komunikasi yang aman bagi Savarez Hub untuk berinteraksi dengan server target.

### Prinsip Desain Agent

-   **Ringan (Lightweight):** Konsumsi sumber daya minimal (CPU, memori) agar tidak membebani server target.
-   **Aman (Secure):** Komunikasi terenkripsi, otentikasi kuat, dan batasan izin yang jelas.
-   **Tahan Banting (Resilient):** Mampu menangani kegagalan jaringan, putus koneksi, dan restart tanpa kehilangan data atau status.
-   **Fleksibel (Flexible):** Mendukung berbagai distribusi Linux, init system, dan manajer paket.
-   **Modular (Modular):** Dirancang untuk dapat diperluas melalui sistem plugin.
-   **Efisiensi (Efficient):** Optimal dalam penggunaan jaringan dan eksekusi tugas.

## 2. Responsibilities

Savarez Agent memiliki berbagai tanggung jawab untuk memastikan pengelolaan server yang efektif:

-   **Heartbeat:** Mengirim sinyal berkala ke Savarez Hub untuk menunjukkan bahwa Agent masih hidup dan aktif (`online`).
-   **Metrics Collection:** Mengumpulkan metrik performa sistem seperti penggunaan CPU, memori, disk I/O, lalu lintas jaringan, dan informasi proses yang sedang berjalan.
-   **Command Execution:** Menerima perintah atau skrip dari Savarez Hub dan mengeksekusinya di Linux Server, kemudian mengembalikan output (stdout, stderr) dan exit code.
-   **File Transfer:** Mendukung operasi pengunggahan dan pengunduhan file/direktori antara Savarez Hub dan Linux Server.
-   **Service Management:** Mengelola layanan sistem (start, stop, restart, enable, disable) melalui init system yang terdeteksi (systemd, SysVinit, OpenRC).
-   **System Information:** Mengumpulkan informasi detail tentang sistem operasi (distro, versi kernel), hardware (CPU, RAM, storage), konfigurasi jaringan, dan pengguna.
-   **Process Monitoring:** Memantau proses yang berjalan, termasuk informasi PID, penggunaan resource, dan status.
-   **Package Manager Integration:** Melakukan operasi manajemen paket (instal, update, hapus) menggunakan manajer paket yang sesuai (apt, yum, dnf, pacman).
-   **Log Collection:** Mengumpulkan log dari berbagai sumber (syslog, journald, log aplikasi kustom) dan mengirimkannya ke Savarez Hub untuk agregasi.
-   **Plugin Runtime:** Menyediakan lingkungan yang aman untuk menjalankan plugin yang memperluas fungsionalitas Agent.

## 3. Lifecycle

Siklus hidup Savarez Agent dapat digambarkan sebagai serangkaian tahapan:

```mermaid
graph TD
    A[Install] --> B[Registration];
    B --> C[Authentication];
    C --> D[Connected];
    D --> E[Heartbeat Loop];
    E --> F{Execute Command / Collect Data?};
    F -- Yes --> G[Execute Command / Send Data];
    G --> E;
    D --> H[Update];
    H --> I[Restart / Rollback];
    I --> D;
    D --> J[Shutdown];
```

### Install
-   **Deskripsi:** Proses awal menempatkan biner Savarez Agent di Linux Server target.
-   **Aksi:** Mengunduh biner Agent, menempatkannya di lokasi yang sesuai (`/usr/local/bin/savarez-agent`), dan membuat konfigurasi awal (`/etc/savarez-agent.yaml`).
-   **Prasyarat:** Akses `root` atau `sudo` untuk penempatan file dan pembuatan layanan sistem.

### Registration
-   **Deskripsi:** Agent melaporkan keberadaannya ke Savarez Hub untuk pertama kali.
-   **Aksi:** Agent mengirimkan identifikasi unik (misal: UUID yang dihasilkan sendiri atau `hardware_id`) ke Savarez Hub. Savarez Hub memproses pendaftaran ini dan memberikan Agent Token.
-   **Hasil:** Server target terdaftar di Savarez Hub, status awal `pending` atau `unauthenticated`.

### Authentication
-   **Deskripsi:** Agent menggunakan token yang diterima dari Hub untuk mengotentikasi setiap komunikasinya.
-   **Aksi:** Setelah registrasi, Agent menyimpan Agent Token secara aman. Setiap permintaan API ke Savarez Hub akan menyertakan token ini di header `Authorization`.
-   **Hasil:** Hub memvalidasi token, dan jika berhasil, Agent dianggap `connected` dan `authenticated`.

### Connected
-   **Deskripsi:** Agent berhasil terhubung dan terautentikasi dengan Savarez Hub, siap untuk menerima perintah dan mengirim data.
-   **Aksi:** Membangun atau mempertahankan koneksi komunikasi (misal: *long-polling* HTTP, WebSocket).

### Heartbeat
-   **Deskripsi:** Agent secara berkala mengirim sinyal `heartbeat` ke Savarez Hub.
-   **Aksi:** Mengirim permintaan HTTPS kecil ke endpoint `/api/agent/heartbeat` di Savarez Hub dengan Agent Token.
-   **Tujuan:** Memberi tahu Hub bahwa Agent masih aktif dan berfungsi. Digunakan untuk mendeteksi status `online/offline` server.

### Execute Command / Collect Data
-   **Deskripsi:** Proses utama Agent dalam menjalankan tugas.
-   **Aksi:**
    -   Agent menerima perintah dari Hub (via HTTPS request/response atau WebSocket stream).
    -   Agent mengeksekusi perintah di Linux Server.
    -   Agent mengumpulkan metrik dan log secara periodik atau berdasarkan pemicu.
    -   Agent mengirimkan hasil eksekusi, metrik, dan log kembali ke Hub.

### Update
-   **Deskripsi:** Agent menerima instruksi untuk memperbarui diri ke versi yang lebih baru.
-   **Aksi:** Hub mengirimkan perintah `update` ke Agent. Agent mengunduh biner baru, memverifikasi integritas dan tanda tangan, lalu mengganti biner lama.

### Restart / Rollback
-   **Deskripsi:** Setelah pembaruan atau dalam kasus kegagalan, Agent dapat memulai ulang atau kembali ke versi sebelumnya.
-   **Aksi:** Biner Agent baru dieksekusi, atau biner versi sebelumnya dipulihkan jika pembaruan gagal.

### Shutdown
-   **Deskripsi:** Agent menghentikan operasinya.
-   **Aksi:** Agent menerima perintah `shutdown` dari Hub atau dihentikan secara manual di server. Agent mengirim sinyal `offline` terakhir ke Hub (jika memungkinkan).

## 4. Capability Detection

Savarez Agent dirancang untuk secara otomatis mendeteksi kapabilitas lingkungan Linux tempatnya beroperasi. Informasi ini penting agar Savarez Hub dapat memberikan perintah yang relevan dan efisien. Deteksi ini dilakukan tanpa perlu implementasi yang spesifik untuk setiap distro, melainkan dengan memeriksa keberadaan file, output perintah standar, atau API sistem.

### Deteksi Lingkungan:

-   **Distro Linux:**
    -   **Mekanisme:** Membaca file `/etc/os-release` atau `/etc/lsb-release`. Mengekstrak `ID`, `VERSION_ID`, `PRETTY_NAME`.
    -   **Contoh Output:** `Ubuntu 22.04 LTS`, `CentOS Stream 9`.
-   **Package Manager:**
    -   **Mekanisme:** Mengecek keberadaan biner manajer paket di `$PATH` (misal: `which apt`, `which yum`, `which dnf`, `which pacman`).
    -   **Contoh Output:** `apt` (Debian/Ubuntu), `yum` (CentOS/RHEL lama), `dnf` (Fedora/RHEL baru), `pacman` (Arch Linux).
-   **Init System:**
    -   **Mekanisme:** Mengecek keberadaan PID 1 (process ID 1) yang biasanya adalah init system. Memeriksa keberadaan biner `systemctl` untuk `systemd`, atau struktur direktori `etc/init.d` untuk SysVinit.
    -   **Contoh Output:** `systemd`, `sysvinit`, `OpenRC`.
-   **CPU:**
    -   **Mekanisme:** Membaca `/proc/cpuinfo` (model, jumlah core), atau menggunakan perintah seperti `lscpu`.
    -   **Contoh Output:** `Intel(R) Xeon(R) CPU E5-2673 v4 @ 2.30GHz`, `4 Cores`.
-   **RAM:**
    -   **Mekanisme:** Membaca `/proc/meminfo` (Total, Free, Available), atau menggunakan perintah `free -h`.
    -   **Contoh Output:** `16GB Total`.
-   **Storage:**
    -   **Mekanisme:** Menggunakan perintah `df -h` atau membaca `/proc/mounts` dan `/sys/block/*/size`.
    -   **Contoh Output:** `Filesystem /dev/sda1 Size 200G Used 50G Avail 150G Mount /`.
-   **Network:**
    -   **Mekanisme:** Menggunakan perintah `ip addr show` atau `ifconfig`, membaca `/sys/class/net/*/address` (MAC address), `/proc/net/dev` (trafik).
    -   **Contoh Output:** `IP: 192.168.1.10`, `Interface: eth0`.
-   **Virtualization:**
    -   **Mekanisme:** Membaca `/sys/hypervisor/uuid` atau `/proc/cpuinfo` untuk flag virtualisasi (misal: `vmx`, `svm`). Mengecek keberadaan `/dev/kvm`.
    -   **Contoh Output:** `KVM`, `VMware`, `Docker` (jika berjalan di container).
-   **Container (detect if running inside a container):**
    -   **Mekanisme:** Mengecek keberadaan file `.dockerenv`, atau cgroup (`/proc/self/cgroup`) yang menunjukkan lingkungan container.
    -   **Contoh Output:** `Docker Container`, `LXC`.
-   **Desktop Environment:**
    -   **Mekanisme:** Mengecek variabel lingkungan seperti `$XDG_CURRENT_DESKTOP`, `$DESKTOP_SESSION`.
    -   **Contoh Output:** `GNOME`, `KDE`, `None` (untuk headless server).
-   **Architecture:**
    -   **Mekanisme:** Menggunakan perintah `uname -m` atau membaca `/proc/cpuinfo`.
    -   **Contoh Output:** `x86_64`, `aarch64`.
-   **Kernel:**
    -   **Mekanisme:** Menggunakan perintah `uname -rsv`.
    -   **Contoh Output:** `Linux 5.15.0-78-generic #85-Ubuntu SMP Thu Jul 20 12:47:48 UTC 2023`.

Informasi yang dikumpulkan ini dikirim ke Savarez Hub selama *heartbeat* atau saat permintaan informasi sistem.

## 5. Communication

Komunikasi antara Savarez Hub dan Savarez Agent dirancang untuk efisiensi, keamanan, dan ketahanan.

### Heartbeat
-   **Mekanisme:** Agent secara periodik (misal, setiap 10-30 detik) mengirimkan permintaan HTTPS POST kecil ke Savarez Hub.
-   **Data:** Identitas Agent, Agent Token, status dasar `online/offline`, dan ringkasan metrik penting (opsional).
-   **Tujuan:** Memastikan Hub mengetahui bahwa Agent masih aktif. Digunakan untuk mendeteksi *downtime*.

### Command
-   **Mekanisme:**
    -   **Hub to Agent (Push/Pull):** Hub mengirim perintah ke endpoint API Agent melalui HTTPS POST. Atau, Agent melakukan *long-polling* ke Hub untuk mengambil perintah baru jika Agent tidak dapat dijangkau secara langsung (misal, di belakang NAT).
    -   **WebSocket:** Untuk perintah interaktif atau yang membutuhkan respons *real-time* (misal, terminal remote).
-   **Data:** Payload perintah terstruktur (misal, JSON) yang berisi `command_id`, `type` (misal, `shell_exec`, `file_transfer`), `parameters`, `timeout`.
-   **Tujuan:** Mengirim instruksi dari Hub ke Agent untuk eksekusi tugas.

### Response
-   **Mekanisme:** Agent mengirimkan respons kembali ke Hub melalui HTTPS POST setelah perintah selesai dieksekusi.
-   **Data:** `command_id`, `status` (success/failed), `output` (stdout, stderr), `exit_code`, `duration`, `timestamp`.
-   **Tujuan:** Memberi tahu Hub hasil dari perintah yang dieksekusi.

### Streaming
-   **Mekanisme:** Menggunakan WebSocket untuk streaming data secara *real-time*.
-   **Kasus Penggunaan:**
    -   **Terminal Remote:** Mengalirkan input pengguna dari Frontend melalui Hub ke Agent (`stdin`) dan mengalirkan output (`stdout`, `stderr`) kembali secara *real-time*.
    -   **Log Streaming:** Mengalirkan log sistem atau aplikasi secara *real-time* dari Agent ke Hub dan kemudian ke Frontend.
    -   **Real-time Metrics:** Mengalirkan metrik performa tinggi dengan frekuensi lebih tinggi.
-   **Tujuan:** Mengurangi latensi dan meningkatkan responsivitas untuk interaksi dinamis.

### Retry
-   **Mekanisme:** Baik Hub maupun Agent akan mengimplementasikan mekanisme *retry* dengan *exponential backoff* untuk komunikasi yang gagal.
-   **Kasus Penggunaan:** Jika Agent gagal menjangkau Hub (jaringan terputus), atau Hub gagal menjangkau Agent.
-   **Tujuan:** Meningkatkan ketahanan terhadap gangguan jaringan sementara.

### Reconnect
-   **Mekanisme:** Setelah koneksi terputus (terutama WebSocket), Agent akan mencoba untuk *reconnect* ke Hub.
-   **Tujuan:** Mempertahankan sesi komunikasi dan mencegah hilangnya kendali.

### Compression
-   **Mekanisme:** Komunikasi dapat menggunakan kompresi (misal, GZIP) untuk payload data yang besar (metrik, log, transfer file).
-   **Tujuan:** Mengurangi penggunaan *bandwidth* jaringan, terutama pada skala besar.

### Versioning
-   **Mekanisme:** API komunikasi antara Hub dan Agent akan di-*versioning* (misal, `/api/v1/agent/...`).
-   **Tujuan:** Memungkinkan evolusi API tanpa merusak kompatibilitas dengan Agent versi lama yang mungkin masih berjalan di server.

## 6. Security

Keamanan adalah prioritas utama dalam desain Savarez Agent, mengingat ia beroperasi di server target yang sensitif.

### 1. Agent Token
-   **Fungsi:** Sebagai identitas dan kredensial otentikasi unik Agent ke Savarez Hub.
-   **Generasi:** Dihasilkan oleh Savarez Hub saat registrasi server baru.
-   **Penyimpanan:** Disimpan secara aman di server target oleh Agent (misal, di file konfigurasi yang izinnya sangat terbatas atau di *keyring* sistem).
-   **Penggunaan:** Setiap permintaan dari Agent ke Hub harus menyertakan token ini (misal, di header `Authorization`).
-   **Revocation:** Hub dapat me-*revoke* token Agent kapan saja, segera memutuskan koneksi Agent tersebut.
-   **Format:** Dapat berupa JWT (JSON Web Token) yang ditandatangani oleh Hub, atau *random string* panjang.

### 2. TLS (Transport Layer Security)
-   **Fungsi:** Mengenkripsi semua komunikasi antara Savarez Hub dan Savarez Agent.
-   **Implementasi:** Menggunakan HTTPS untuk RESTful API dan WSS (WebSocket Secure) untuk koneksi WebSocket.
-   **Tujuan:** Mencegah *eavesdropping* (penyadapan), *tampering* (modifikasi data), dan *man-in-the-middle attacks*.
-   **Sertifikat:** Hub dan Agent akan memvalidasi sertifikat TLS satu sama lain untuk memastikan koneksi ke entitas yang benar.

### 3. Certificate Pinning (Opsional)
-   **Fungsi:** Jika diterapkan, Agent hanya akan mempercayai sertifikat TLS yang sudah ditentukan sebelumnya (atau CA yang menerbitkannya) dari Savarez Hub.
-   **Tujuan:** Menambah lapisan keamanan dengan mencegah *Man-in-the-Middle* bahkan jika CA disusupi.
-   **Pertimbangan:** Dapat menambah kompleksitas manajemen sertifikat.

### 4. Signature Verification (untuk Perintah/Update)
-   **Fungsi:** Hub dapat menandatangani perintah yang dikirim ke Agent, dan Agent memverifikasi tanda tangan ini. Demikian pula untuk biner Agent yang diperbarui.
-   **Mekanisme:** Menggunakan *public-key cryptography*. Hub menandatangani perintah dengan *private key*nya, Agent memverifikasi dengan *public key* Hub.
-   **Tujuan:** Memastikan bahwa perintah atau *update* berasal dari Savarez Hub yang sah dan tidak dimodifikasi dalam perjalanan.

### 5. Permission Model (Least Privilege)
-   **Fungsi:** Savarez Agent harus dijalankan dengan hak akses seminimal mungkin yang diperlukan.
-   **Implementasi:** Idealnya, Agent berjalan sebagai pengguna non-root khusus (misal: `savarez-agent`) dengan izin terbatas. Namun, beberapa operasi (manajemen layanan, manajemen paket) memerlukan `sudo` atau `root`.
-   **Sudoers Konfigurasi:** Jika Agent memerlukan `sudo`, konfigurasi `sudoers` yang sangat spesifik akan dibuat untuk Agent, hanya mengizinkan perintah tertentu tanpa kata sandi.
-   **Sandbox (Opsional):** Jika memungkinkan, perintah yang dieksekusi Agent dapat dijalankan di lingkungan *sandbox* (misal, `chroot`, *namespaces*, *cgroups*) untuk isolasi tambahan.

### 6. Audit Logging
-   **Fungsi:** Semua aksi penting yang dilakukan oleh Agent di server target akan dicatat secara lokal.
-   **Data:** Perintah yang diterima, hasil eksekusi, upaya otentikasi, kesalahan.
-   **Tujuan:** Untuk *troubleshooting* dan investigasi keamanan di server target. Log ini juga akan dikirim ke Savarez Hub.

## 7. Command Execution

Alur eksekusi perintah adalah inti dari interaksi Savarez Hub dengan server target.

```mermaid
sequenceDiagram
    participant H as Savarez Hub Backend API
    participant Q as Command Queue (e.g., Redis)
    participant A as Savarez Agent
    participant S as Linux Server

    H->>Q: Enqueue Command (Command ID, Type, Params, Timeout)
    A->>H: Poll/Receive Command (Command ID)
    H-->>A: Command Payload
    A->>A: Validate & Sanitize Command
    A->>S: Execute (e.g., run `ls -l` as `savarez-agent` user)
    S-->>A: Command Output (stdout, stderr, exit code)
    A->>A: Process Output (parse, format)
    A->>H: Send Command Result (Command ID, Status, Output)
    H->>Q: Update Command Status
    H->>H: Notify Frontend / Log Result
```

**Penjelasan Alur Command:**

1.  **Hub Enqueue Command:** Savarez Hub Backend API menerima permintaan dari Frontend (atau internal) untuk menjalankan perintah di server target. Perintah ini segera diantrekan ke **Command Queue** (misal, Redis) dengan metadata seperti `command_id` unik, jenis perintah (`shell_exec`, `file_transfer`), parameter, dan *timeout*.
2.  **Agent Poll/Receive Command:** Savarez Agent secara periodik melakukan *polling* ke Hub untuk perintah baru, atau Hub mendorong perintah ke Agent melalui koneksi yang aktif (misal, WebSocket). Hub kemudian mengirimkan *payload* perintah ke Agent.
3.  **Agent Validasi & Sanitasi:** Sebelum eksekusi, Agent melakukan validasi dan sanitasi pada perintah untuk mencegah *command injection* atau eksploitasi lainnya. Ini termasuk memeriksa apakah perintah diizinkan untuk dieksekusi oleh Agent dan memvalidasi argumen.
4.  **Agent Eksekusi:** Agent mengeksekusi perintah di **Linux Server**. Ini biasanya dilakukan dengan memanggil `subprocess` API dari bahasa pemrograman Agent. Idealnya, perintah dijalankan dengan hak akses pengguna `savarez-agent` yang memiliki izin terbatas, atau dengan `sudo` untuk perintah yang memerlukan hak istimewa (dengan `sudoers` yang dikonfigurasi secara ketat).
5.  **Server Output:** Linux Server menjalankan perintah dan mengembalikan output (stdout, stderr) beserta kode keluar (exit code) ke Agent.
6.  **Agent Process Output:** Agent memproses output ini, mungkin mem-parsing atau memformatnya agar konsisten.
7.  **Agent Send Result:** Agent mengirimkan hasil eksekusi (termasuk `command_id`, status sukses/gagal, output, dan exit code) kembali ke Savarez Hub Backend API.
8.  **Hub Update Command Status:** Hub menerima hasil dari Agent dan memperbarui status perintah di **Command Queue** (menandainya sebagai selesai, gagal, dll.).
9.  **Hub Notify/Log:** Hub mencatat hasil perintah di log audit dan memberi tahu Frontend tentang status atau output perintah.

## 8. Update Mechanism

Mekanisme pembaruan Savarez Agent dirancang untuk keandalan dan keamanan, meminimalkan *downtime* dan memastikan integritas.

### 1. Instruksi Pembaruan dari Hub
-   Savarez Hub akan menyediakan antarmuka untuk memicu pembaruan Agent di server tertentu atau grup server.
-   Ketika pembaruan dipicu, Hub akan mengirim perintah khusus `agent_update` ke Agent target.

### 2. Proses Pembaruan Agent
-   **Verifikasi Perintah:** Agent menerima perintah `agent_update` dan memverifikasi tanda tangan perintah dari Hub.
-   **Unduh Biner Baru:** Agent mengunduh biner Agent versi terbaru dari Savarez Hub (atau dari URL yang dikonfigurasi di Hub). Proses unduh harus menggunakan HTTPS dan memverifikasi sertifikat.
-   **Verifikasi Integritas & Tanda Tangan:** Setelah diunduh, Agent akan memverifikasi *checksum* (misal: SHA256) biner baru terhadap nilai yang disediakan oleh Hub. Lebih lanjut, Agent harus memverifikasi tanda tangan digital biner baru menggunakan *public key* yang diketahui dari Savarez Project. Ini mencegah eksekusi biner yang rusak atau berbahaya.
-   **Penggantian Biner:**
    -   Biner baru disimpan di lokasi sementara.
    -   Biner Agent yang sedang berjalan dipindahkan ke lokasi *backup* (untuk kemungkinan *rollback*).
    -   Biner baru dipindahkan ke lokasi biner utama.
-   **Restart Layanan:** Agent memicu restart layanannya sendiri melalui init system (misal: `systemctl restart savarez-agent`).
-   **Pelaporan Status:** Sepanjang proses, Agent akan melaporkan status kemajuan pembaruan ke Hub (misal: `downloading`, `verifying`, `restarting`, `success`, `failed`).

### 3. Rollback Mechanism
-   **Otomatis:** Jika Agent gagal memulai setelah pembaruan, init system (misal: systemd) dapat dikonfigurasi untuk secara otomatis mengembalikan ke biner *backup* (versi sebelumnya) dan mencoba memulai ulang.
-   **Manual/Dari Hub:** Savarez Hub dapat mengirim perintah `agent_rollback` untuk mengembalikan Agent ke versi *backup* terakhir jika ditemukan masalah pasca-pembaruan.

### 4. Version Compatibility
-   API komunikasi antara Hub dan Agent akan di-*versioning*.
-   Savarez Hub akan mengetahui versi Agent yang terinstal di setiap server dan akan mengirim perintah yang kompatibel.
-   Pembaruan Agent dapat diatur untuk memaksa Agent mencapai versi minimum tertentu sebelum Hub mengizinkan operasi penuh.

## 9. Plugin System

Savarez Agent akan mendukung sistem plugin yang memungkinkan fungsionalitasnya diperluas tanpa memodifikasi biner inti Agent. Ini meningkatkan fleksibilitas dan adaptasi terhadap kebutuhan spesifik.

### 1. Arsitektur Plugin
-   **Lokasi Plugin:** Plugin akan disimpan di direktori khusus pada server target (misal: `/etc/savarez-agent/plugins/`).
-   **Format Plugin:** Plugin dapat berupa skrip (Python, Bash) atau biner kompilasi (misal: Golang `shared library` atau biner eksekusi).
-   **Plugin Manifest:** Setiap plugin memiliki file *manifest* (misal: `plugin.yaml` atau `plugin.json`) yang mendeskripsikan plugin (nama, versi, dependensi, entry point, izin yang dibutuhkan).
-   **Isolasi:** Plugin akan berjalan di lingkungan terisolasi sejauh mungkin (misal: sebagai proses terpisah dengan cgroups atau pengguna khusus) untuk keamanan dan stabilitas.

### 2. Agent Plugin Host
-   **Discovery:** Agent akan secara otomatis memindai direktori plugin untuk menemukan plugin yang tersedia dan membaca manifest mereka.
-   **Loading:** Agent akan memuat plugin yang aktif saat startup.
-   **Extension Points (Hooks):** Agent akan menyediakan *hook* atau *event bus* yang dapat di-*subscribe* oleh plugin. Contoh:
    -   `on_command_received`: Plugin dapat memproses atau memodifikasi perintah yang masuk.
    -   `on_metric_collected`: Plugin dapat menambahkan metrik kustom atau memproses metrik yang ada.
    -   `on_log_entry`: Plugin dapat memproses log sebelum dikirim ke Hub.
    -   `on_heartbeat`: Plugin dapat menambahkan data ke payload *heartbeat*.
-   **API Plugin:** Agent akan mengekspos API internal (misal: gRPC atau IPC) yang aman bagi plugin untuk berinteraksi dengan fungsionalitas inti Agent (misal: menjalankan perintah dengan izin tertentu, mengakses konfigurasi Agent).

### 3. Keamanan Plugin
-   **Verifikasi Tanda Tangan:** Plugin dapat ditandatangani secara digital, dan Agent hanya akan memuat plugin dengan tanda tangan yang valid (opsional).
-   **Izin (Permissions):** Plugin akan mendeklarasikan izin yang mereka butuhkan di manifest. Agent akan menegakkan izin ini (misal: plugin `X` hanya boleh membaca `/var/log`, tidak boleh menulis ke `/etc`).
-   **Resource Limits:** Menggunakan cgroups untuk membatasi CPU/memori yang dapat digunakan oleh plugin.

### 4. Manajemen Plugin dari Savarez Hub
-   Savarez Hub akan mengelola instalasi, aktivasi, dan penghapusan plugin di Agent.
-   Hub dapat mengirim biner atau skrip plugin ke Agent melalui mekanisme transfer file yang aman, diikuti dengan perintah untuk menginstal/mengaktifkan.

## 10. Future Expansion

Desain Savarez Agent memungkinkan penambahan kapabilitas di masa depan tanpa mengubah arsitektur inti secara drastis.

### 1. Smart Resource Management
-   **Fungsionalitas:** Agent dapat proaktif mengelola sumber daya (misal: mematikan proses yang memakan banyak RAM, membersihkan disk secara otomatis) berdasarkan kebijakan yang dikonfigurasi dari Hub.
-   **Arsitektur:** Menggunakan modul plugin untuk menambahkan logika *resource management* cerdas dan berinteraksi dengan API sistem.

### 2. Edge Computing / Local Automation
-   **Fungsionalitas:** Agent dapat menjalankan logika otomatisasi yang lebih kompleks secara lokal di server, bahkan jika koneksi ke Hub terputus (misal: menjalankan *script recovery* otomatis).
-   **Arsitektur:** Menambahkan *local rule engine* atau *workflow orchestrator* di dalam Agent atau sebagai plugin.

### 3. Container Management
-   **Fungsionalitas:** Mengelola container dan *image* Docker/Podman di server target (start, stop, restart container, pull image, membangun image).
-   **Arsitektur:** Menambahkan modul khusus atau plugin yang berinteraksi dengan Docker/Podman API lokal.

### 4. Advanced Network Configuration
-   **Fungsionalitas:** Mengelola konfigurasi jaringan yang lebih canggih (misal: firewall rules, routing tables, VPN client).
-   **Arsitektur:** Memperluas modul komunikasi dan eksekusi perintah untuk mendukung alat jaringan.

### 5. Binary Auditing / Security Scanning
-   **Fungsionalitas:** Agent dapat memindai biner yang terinstal di server untuk kerentanan atau mendeteksi *rootkit*.
-   **Arsitektur:** Mengintegrasikan alat *security scanning* (misal: Lynis, ClamAV) sebagai plugin atau modul.

### 6. File Change Monitoring
-   **Fungsionalitas:** Memantau perubahan pada file atau direktori penting di server (File Integrity Monitoring - FIM).
-   **Arsitektur:** Menggunakan mekanisme *event-driven* kernel (misal: `inotify` di Linux) sebagai bagian dari modul monitoring atau plugin.

### 7. Agent-to-Agent Communication (Mesh)
-   **Fungsionalitas:** Agent dapat berkomunikasi satu sama lain secara langsung untuk tugas-tugas terdistribusi (misal: sinkronisasi file, *peer discovery*).
-   **Arsitektur:** Memperkenalkan lapisan komunikasi antar-Agent (misal: gRPC mesh) yang diorkestrasi oleh Savarez Hub.
