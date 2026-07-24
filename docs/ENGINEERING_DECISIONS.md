# Keputusan Rekayasa Savarez Hub

Dokumen ini adalah referensi utama bagi semua developer Savarez Hub, menjelaskan filosofi proyek, prinsip-prinsip rekayasa inti, keputusan arsitektur kunci, aturan pengkodean, standar dokumentasi, konvensi penamaan, strategi versioning, hal-hal yang akan dihindari, dan arah teknis di masa depan. Tujuan dari dokumen ini adalah untuk memastikan konsistensi, kejelasan, dan pemahaman yang sama di seluruh tim pengembangan.

## 1. Project Philosophy

### Mengapa Savarez Hub Dibuat
Savarez Hub dibuat untuk mengisi celah dalam pengelolaan infrastruktur Linux yang terpusat dan *developer-friendly*. Banyak alat yang ada berfokus pada monitoring pasif atau terlalu spesifik untuk hosting web. Savarez Hub bertekad untuk menjadi pusat kontrol aktif yang memberdayakan developer dan tim DevOps untuk mengelola seluruh siklus hidup server Linux, project development, deployment, monitoring, backup, dokumentasi, dan otomatisasi dari satu dashboard yang terpadu. Tujuannya adalah untuk mengurangi *overhead* operasional dan memungkinkan inovasi yang lebih cepat.

### Apa yang Bukan Tujuan Proyek
Savarez Hub **bukan**:
- Sebuah panel web hosting seperti cPanel atau Plesk. Kami tidak akan menyediakan fitur spesifik yang berkaitan dengan manajemen hosting domain, email, atau fitur yang sangat berorientasi pada penyedia hosting.
- Sekadar alat monitoring pasif. Meskipun monitoring adalah bagian darinya, fokus utamanya adalah kontrol dan otomatisasi aktif.
- Solusi *cloud-agnostic* yang sepenuhnya abstrak. Meskipun mendukung berbagai distribusi Linux, kami tidak berencana untuk mengabstraksi sepenuhnya layanan *cloud provider* (misalnya, AWS EC2, GCP Compute Engine) di tingkat manajemen instance. Fokusnya adalah pada OS Linux itu sendiri.

## 2. Core Engineering Principles

Prinsip-prinsip ini memandu setiap keputusan desain dan implementasi dalam proyek Savarez Hub.

### Modular First
**Alasan:** Memastikan bahwa setiap komponen atau fitur memiliki tanggung jawab yang jelas dan terpisah. Ini memfasilitasi pengembangan paralel, *maintainability* yang lebih baik, *troubleshooting* yang lebih mudah, dan skalabilitas independen. Sistem akan mudah diperluas dan diintegrasikan dengan *plugin*.

### API First
**Alasan:** Semua fungsionalitas inti Savarez Hub (backend) harus diekspos melalui API yang terdefinisi dengan baik sebelum implementasi UI. Ini memastikan bahwa Hub dapat berinteraksi dengan berbagai klien (frontend web, CLI, tool pihak ketiga) dan mendukung ekosistem *plugin* yang kuat. API akan menjadi kontrak yang stabil.

### Agent First
**Alasan:** Interaksi dengan server Linux harus selalu melalui Savarez Agent. Ini memastikan lapisan keamanan dan abstraksi yang konsisten, terlepas dari distribusi atau konfigurasi server. Hub tidak akan pernah berinteraksi langsung dengan server Linux.

### Self Hosted
**Alasan:** Memberikan kendali penuh kepada pengguna atas data dan infrastruktur mereka. Ini juga memungkinkan fleksibilitas dalam *deployment* dan kustomisasi sesuai kebutuhan spesifik pengguna, serta menghindari *vendor lock-in* dari solusi SaaS.

### Cross Distribution
**Alasan:** Savarez Agent dan Hub harus dirancang untuk bekerja secara mulus di berbagai distribusi Linux (misal: Ubuntu, Debian, CentOS, Arch Linux). Ini dicapai melalui deteksi kapabilitas Agent dan penggunaan perintah atau API sistem yang umum, atau menyediakan logika fallback untuk perbedaan distribusi.

### Security by Default
**Alasan:** Keamanan harus dipertimbangkan sejak awal di setiap lapisan desain dan implementasi. Ini termasuk otentikasi yang kuat, otorisasi *least privilege*, komunikasi terenkripsi (TLS/HTTPS), validasi input yang ketat, dan *audit logging* yang komprehensif. Fitur keamanan tidak boleh menjadi *add-on*.

### Documentation Driven
**Alasan:** Dokumentasi adalah aset utama proyek. Setiap fitur, keputusan arsitektur, dan prinsip pengkodean harus didokumentasikan dengan jelas sebelum atau selama implementasi. Ini memastikan pengetahuan dibagikan secara efektif, mengurangi *onboarding time* untuk *developer* baru, dan memfasilitasi pemeliharaan jangka panjang.

### Scalability
**Alasan:** Arsitektur harus dirancang untuk dapat menangani pertumbuhan yang signifikan dari beberapa server hingga ribuan server. Ini memerlukan pertimbangan *horizontal scaling*, *message queues*, *caching*, dan potensi *database replication/sharding*.

### Simplicity over Complexity
**Alasan:** Pilih solusi yang paling sederhana dan paling mudah dipahami untuk menyelesaikan masalah, bahkan jika ada opsi yang secara teoretis lebih "canggih". Hindari *over-engineering* dan kompleksitas yang tidak perlu, karena ini meningkatkan biaya pengembangan, pemeliharaan, dan *debugging*.

## 3. Architecture Decisions

Keputusan-keputusan arsitektur ini membentuk fondasi teknis Savarez Hub.

### Hub + Agent Architecture
**Alasan:**
-   **Separasi Tanggung Jawab:** Memisahkan *control plane* (Savarez Hub) dari *data plane* (Savarez Agent) meningkatkan modularitas, keamanan, dan skalabilitas. Hub mengelola logika bisnis dan UI, sementara Agent mengeksekusi tugas di server target.
-   **Keamanan:** Agent dapat berjalan dengan hak akses terbatas di server target, meminimalkan permukaan serangan. Komunikasi terenkripsi hanya antara Hub dan Agent, bukan dari UI langsung ke setiap server.
-   **Abstraksi:** Agent mengabstraksi perbedaan OS Linux, memungkinkan Hub untuk mengirim perintah umum tanpa perlu tahu detail implementasi spesifik distro.
-   **Skalabilitas:** Hub dapat diskalakan secara independen dari Agent, dan Agent bersifat ringan, mengurangi beban pada server target.

### REST API
**Alasan:**
-   **Standardisasi:** REST adalah standar de facto untuk komunikasi *web service*, yang membuatnya mudah dipahami dan diintegrasikan oleh developer lain atau alat pihak ketiga.
-   **Fleksibilitas Klien:** Mendukung berbagai jenis klien (web frontend, mobile, CLI, script otomatisasi).
-   **Statelessness:** Sifat *stateless* memfasilitasi skalabilitas horizontal backend dengan mudah.
-   **Cacheability:** Respons API dapat di-*cache* untuk meningkatkan kinerja.

### WebSocket
**Alasan:**
-   **Real-time Communication:** Diperlukan untuk fungsionalitas yang membutuhkan *low-latency, two-way communication*, seperti terminal remote, *real-time monitoring*, dan *log streaming*.
-   **Efisiensi:** Mengurangi *overhead* HTTP *polling* yang berlebihan untuk data yang sering diperbarui.
-   **Interaktivitas:** Memungkinkan interaksi yang lebih dinamis antara Hub dan Agent, serta antara Frontend dan Hub.

### Monorepo
**Alasan:**
-   **Kohesi Kode:** Memudahkan berbagi kode dan *library* antara backend, frontend, dan Agent (jika memungkinkan, misal: definisi API, model data).
-   **Atomic Changes:** Perubahan yang melibatkan beberapa komponen (misal: perubahan API di backend yang memengaruhi frontend dan Agent) dapat dilakukan dalam satu *commit*, menyederhanakan *code review* dan *deployment*.
-   **Manajemen Versi Sederhana:** Semua komponen memiliki versi yang sama atau berdekatan, mengurangi masalah kompatibilitas.
-   **Alat Terpadu:** Memungkinkan penggunaan alat CI/CD, linting, dan *testing* yang terpadu untuk seluruh proyek.
-   **Catatan:** Pertimbangkan *multirepo* jika proyek tumbuh sangat besar atau tim yang berbeda bertanggung jawab atas komponen yang sepenuhnya terpisah dan jarang berinteraksi. Untuk awal, *monorepo* lebih efektif.

### Plugin Architecture
**Alasan:**
-   **Ekstensibilitas:** Memungkinkan pihak ketiga atau pengguna untuk menambahkan fungsionalitas baru tanpa memodifikasi kode inti Hub atau Agent.
-   **Modularitas:** Memisahkan fitur opsional dari inti, menjaga inti tetap ramping dan stabil.
-   **Komunitas:** Mendorong kontribusi dan inovasi dari komunitas, menciptakan ekosistem di sekitar Savarez Hub.
-   **Fleksibilitas:** Memungkinkan pengguna untuk mengkustomisasi Hub sesuai kebutuhan spesifik mereka.

### Stateless Backend
**Alasan:**
-   **Skalabilitas Horizontal:** Backend dapat dengan mudah direplikasi di banyak server dan di belakang *load balancer* tanpa perlu sesi *sticky*.
-   **Resilience:** Kegagalan satu instance backend tidak akan memengaruhi sesi pengguna lain, karena state sesi disimpan di luar instance backend itu sendiri (misal: di Redis atau database).
-   **Penyederhanaan:** Mengurangi kompleksitas dalam manajemen sesi dan sinkronisasi antar instance.

### Agent Capability Detection
**Alasan:**
-   **Cross-Distribution Compatibility:** Memungkinkan Savarez Hub untuk secara cerdas beradaptasi dengan perbedaan lingkungan Linux (misal: menggunakan `apt` jika Ubuntu, `yum` jika CentOS).
-   **Informasi Lengkap:** Menyediakan informasi detail tentang server target (hardware, OS, lingkungan) kepada Hub untuk *monitoring* yang akurat dan keputusan operasional.
-   **Fleksibilitas Perintah:** Hub dapat membuat perintah yang optimal berdasarkan kapabilitas yang terdeteksi.

### Command Queue
**Alasan:**
-   **Ketahanan (Resilience):** Perintah tidak akan hilang jika Agent offline sementara atau Hub restart. Perintah akan dieksekusi saat Agent kembali online.
-   **Asynchronous Processing:** Hub tidak perlu menunggu Agent menyelesaikan perintah secara *real-time*, memungkinkan respons UI yang cepat dan pemrosesan latar belakang.
-   **Load Balancing:** Mendistribusikan beban eksekusi perintah ke banyak Agent tanpa membebani satu instance Hub.
-   **Audit Trail:** Menyediakan log status dan riwayat eksekusi perintah yang terpusat.

### Audit Logging
**Alasan:**
-   **Keamanan:** Mencatat semua aksi penting yang dilakukan oleh pengguna atau sistem untuk tujuan akuntabilitas dan investigasi keamanan.
-   **Troubleshooting:** Membantu dalam mendiagnosis masalah dengan menyediakan riwayat tindakan yang relevan.
-   **Kepatuhan:** Memenuhi persyaratan kepatuhan regulasi tertentu.
-   **Visibilitas Operasional:** Memberikan gambaran yang jelas tentang aktivitas di seluruh infrastruktur.

## 4. Coding Principles

Prinsip-prinsip pengkodean ini harus dipatuhi oleh semua developer untuk memastikan kualitas dan konsistensi kode.

### Single Responsibility Principle (SRP)
**Alasan:** Setiap kelas, modul, atau fungsi harus memiliki hanya satu alasan untuk berubah. Ini menghasilkan kode yang lebih mudah dipahami, diuji, dan dipelihara.

### Separation of Concerns (SoC)
**Alasan:** Memisahkan aplikasi menjadi bagian-bagian yang berbeda, masing-masing dengan tanggung jawab unik. Contoh: logika bisnis terpisah dari presentasi, akses data terpisah dari logika bisnis. Ini meningkatkan modularitas dan *maintainability*.

### No Business Logic in UI
**Alasan:** Logika bisnis harus berada di backend (Savarez Hub Core) atau di Agent. UI (Frontend) hanya bertanggung jawab untuk presentasi data dan menginisiasi aksi. Ini memastikan konsistensi logika, keamanan, dan pengujian yang lebih mudah.

### Dependency Injection (DI)
**Alasan:** Menggunakan *dependency injection* untuk mengelola dependensi antar komponen. Ini meningkatkan *testability*, modularitas, dan fleksibilitas kode dengan mengurangi *coupling* yang kuat.

### Configuration over Hardcode
**Alasan:** Semua nilai yang dapat berubah (misal: kredensial API, URL layanan eksternal, batas waktu, fitur yang bisa diaktifkan/dinonaktifkan) harus dikonfigurasi, bukan di-*hardcode*. Ini memungkinkan *deployment* yang fleksibel di berbagai lingkungan tanpa perubahan kode.

### Clean Architecture / Hexagonal Architecture
**Alasan:** Mengadopsi prinsip-prinsip arsitektur bersih untuk menjaga domain inti aplikasi (logika bisnis) terisolasi dari detail implementasi (UI, database, framework). Ini membuat aplikasi lebih mudah diuji, diubah, dan tahan terhadap perubahan teknologi eksternal.

### SOLID Principles
**Alasan:** Mengikuti prinsip-prinsip SOLID (Single Responsibility, Open/Closed, Liskov Substitution, Interface Segregation, Dependency Inversion) dalam desain objek dan kelas untuk menghasilkan kode yang fleksibel, *maintainable*, dan *extensible*.

### Don't Repeat Yourself (DRY)
**Alasan:** Setiap bagian informasi atau logika harus memiliki satu, *authoritative representation* dalam sistem. Duplikasi kode menyebabkan *bug*, inkonsistensi, dan kesulitan pemeliharaan.

### Keep It Simple, Stupid (KISS)
**Alasan:** Desain dan implementasi harus dijaga sesederhana mungkin. Hindari kompleksitas yang tidak perlu, yang dapat menyebabkan *bug* dan sulit dipahami.

## 5. Documentation Rules

Dokumentasi adalah bagian integral dari proyek Savarez Hub.

### Kapan Dokumentasi Harus Diperbarui
-   **Sebelum/Selama Implementasi Fitur Baru:** `FEATURES.md`, `SYSTEM_DESIGN.md`, `AGENT_DESIGN.md` harus diperbarui.
-   **Setelah Keputusan Arsitektur Baru:** `ENGINEERING_DECISIONS.md` harus diperbarui.
-   **Setiap Perubahan API:** Dokumentasi API (internal/eksternal) harus segera diperbarui.
-   **Perbaikan Bug Signifikan:** `CHANGELOG.md` dan *troubleshooting guide* (jika ada) mungkin perlu diperbarui.
-   **Perubahan Lingkungan Pengembangan:** `DEVELOPMENT_GUIDE.md` harus diperbarui.
-   **Rilis Versi Baru:** `CHANGELOG.md` dan `ROADMAP.md` (untuk refleksi kemajuan) harus diperbarui.

### Bagaimana Formatnya
-   **Markdown:** Semua dokumentasi harus ditulis dalam format Markdown (.md) untuk kemudahan membaca dan pengelolaan versi.
-   **Struktur yang Jelas:** Gunakan heading, bullet points, dan blok kode untuk struktur yang jelas.
-   **Diagram:** Gunakan Mermaid untuk diagram arsitektur, alur data, atau diagram lain yang relevan.
-   **Singkat dan Jelas:** Tulis secara ringkas namun informatif. Hindari jargon yang tidak perlu.
-   **Tepat Secara Teknis:** Pastikan semua informasi teknis akurat dan mutakhir.
-   **Bahasa:** Bahasa Indonesia dengan terminologi teknis yang konsisten.

## 6. Naming Convention

Konvensi penamaan yang konsisten sangat penting untuk keterbacaan dan pemahaman kode.

-   **Folder:** `snake_case` (misal: `server_management`, `docs`, `config`).
-   **Module:** `PascalCase` untuk nama modul (misal: `ServerManagementModule`). `snake_case` untuk nama file modul.
-   **API Endpoints:** `kebab-case` untuk URL (misal: `/api/servers/{id}/metrics`). `snake_case` untuk parameter query atau body.
-   **Database:**
    -   **Tabel:** `snake_case` (plural) (misal: `servers`, `users`, `commands`).
    -   **Kolom:** `snake_case` (singular) (misal: `id`, `name`, `created_at`, `server_id`).
    -   **Kunci Asing:** `singular_table_name_id` (misal: `user_id`).
-   **Agent Internal:** Tergantung pada bahasa implementasi Agent (Go: `camelCase` untuk fungsi/variabel ekspor, `snake_case` untuk paket).
-   **Plugin:** `kebab-case` untuk ID plugin (misal: `monitoring-prometheus`), `PascalCase` untuk nama plugin yang ditampilkan (misal: `Prometheus Monitoring`).
-   **Configuration Variables:** `UPPER_SNAKE_CASE` (misal: `APP_ENV`, `DB_CONNECTION`).
-   **Class/Struct/Enum:** `PascalCase` (misal: `Server`, `UserCommand`, `CommandStatus`).
-   **Function/Method/Variable:** `camelCase` (misal: `getServerDetails`, `executeCommand`).

## 7. Versioning Strategy

Strategi versioning memastikan kompatibilitas dan memudahkan pengelolaan rilis.

### Semantic Versioning (SemVer)
-   **Penerapan:** Savarez Hub (backend, frontend) dan Savarez Agent akan mengikuti Semantic Versioning (MAJOR.MINOR.PATCH).
    -   **MAJOR:** Perubahan API yang tidak kompatibel ke belakang (breaking changes), perubahan arsitektur besar.
    -   **MINOR:** Penambahan fitur baru yang kompatibel ke belakang, peningkatan fungsionalitas.
    -   **PATCH:** Perbaikan bug yang kompatibel ke belakang, perbaikan keamanan kecil.
-   **Tujuan:** Memberikan ekspektasi yang jelas kepada pengguna dan developer tentang dampak pembaruan.

### Agent Compatibility
-   **Backward Compatibility:** Savarez Hub harus kompatibel dengan Agent versi lama dalam batas `MINOR` tertentu (misal: Hub v1.5 harus dapat bekerja dengan Agent v1.0, v1.1, dst., tetapi mungkin tidak dengan v2.0).
-   **Forward Compatibility:** Agent yang lebih baru harus dapat berkomunikasi dengan Hub versi lama dalam batas `MINOR` tertentu, meskipun mungkin dengan fitur terbatas.
-   **Manajemen Versi:** Savarez Hub akan melacak versi Savarez Agent yang terinstal di setiap server dan akan memberi tahu pengguna jika ada Agent yang perlu diperbarui atau tidak lagi kompatibel.

### Protocol Compatibility
-   **API Versioning:** REST API (Hub-Frontend dan Hub-Agent) akan di-*versioning* (misal: `/api/v1`, `/api/v2`).
-   **Deprecation Policy:** Ketika versi API baru diperkenalkan, versi lama akan di-*deprecate* tetapi didukung untuk jangka waktu tertentu sebelum dihapus sepenuhnya.

### Database Migration
-   **Versioning:** Migrasi database akan di-*versioning* secara teratur (misal: Laravel Migrations).
-   **Otomatisasi:** Proses *deployment* akan menyertakan eksekusi migrasi database secara otomatis.
-   **Rollback:** Migrasi harus dapat di-*rollback* (atau memiliki skema pemulihan yang jelas) jika terjadi masalah.

### Plugin Compatibility
-   Plugin akan mendeklarasikan kompatibilitasnya dengan versi Savarez Hub dan Agent tertentu.
-   Hub dan Agent akan memverifikasi kompatibilitas plugin sebelum memuatnya.

## 8. What We Will Avoid

Ini adalah daftar hal-hal yang secara sadar akan kami hindari dalam pengembangan Savarez Hub untuk mempertahankan prinsip-prinsip inti kami.

### Vendor Lock-In
**Alasan:** Hindari dependensi yang kuat pada *cloud provider* atau layanan pihak ketiga yang spesifik, terutama jika ada alternatif *open-source* atau standar terbuka. Tujuan *self-hosted* akan tercapai jika sistem dapat di-*deploy* di berbagai infrastruktur.

### Hardcoded Configuration
**Alasan:** Seperti yang disebutkan dalam prinsip `Configuration over Hardcode`, segala sesuatu yang bersifat konfigurasi harus diekstraksi. Hardcoding nilai menyebabkan kesulitan dalam *deployment*, *testing*, dan kustomisasi.

### Direct SSH Dependency
**Alasan:** Savarez Hub tidak akan pernah berkomunikasi langsung dengan server Linux melalui SSH. Semua interaksi harus melalui Savarez Agent. Ini meningkatkan keamanan, standardisasi, dan fleksibilitas.

### Platform Specific Logic (di luar Agent)
**Alasan:** Logika yang sangat spesifik untuk satu distribusi Linux atau sistem init tertentu harus dikapsulasi di dalam Savarez Agent, bukan di Hub. Hub harus bekerja dengan abstraksi yang disediakan oleh Agent.

### Monolithic Modules
**Alasan:** Hindari pembuatan modul besar yang memiliki banyak tanggung jawab dan saling terkait erat. Ini akan menyebabkan kesulitan dalam pemeliharaan, *testing*, dan skalabilitas. Ikuti prinsip `Modular First` dan `SRP`.

### Hidden APIs / Undocumented Features
**Alasan:** Semua API dan fitur yang diekspos secara eksternal (termasuk untuk plugin) harus didokumentasikan dengan jelas. Fitur yang tidak terdokumentasi menjadi *liability* dan menghambat kolaborasi.

### Premature Optimization
**Alasan:** Hindari mengoptimalkan kinerja kode atau arsitektur sebelum ada bukti nyata (melalui *profiling* atau *load testing*) bahwa ada masalah kinerja. Optimasi prematur seringkali memperkenalkan kompleksitas yang tidak perlu.

## 9. Future Engineering Direction

Arah teknis Savarez Hub untuk 3-5 tahun ke depan akan berfokus pada peningkatan ekosistem, kecerdasan operasional, dan skalabilitas tingkat lanjut.

### 1. Ekosistem yang Kuat
-   **Pengembangan Plugin:** Investasi dalam SDK plugin yang matang untuk Hub dan Agent, *marketplace* plugin, dan dokumentasi yang komprehensif untuk mendorong kontribusi pihak ketiga.
-   **Integrasi Pihak Ketiga:** Memperluas integrasi dengan alat DevOps populer (misal: CI/CD, manajemen *monitoring*, *log aggregation*, manajemen konfigurasi) melalui API dan plugin.

### 2. Kecerdasan Operasional (AI/ML Driven)
-   **Asisten AI:** Mengembangkan asisten AI terintegrasi (seperti Savarez) di dalam Hub untuk membantu *troubleshooting*, optimasi, dan otomatisasi berbasis bahasa alami.
-   **Analisis Prediktif:** Pemanfaatan *machine learning* untuk menganalisis metrik dan log, memprediksi potensi masalah (misal: kegagalan hardware, *resource exhaustion*), dan memberikan peringatan proaktif.
-   **Otomasi Adaptif:** Sistem otomatisasi yang dapat belajar dan beradaptasi dengan pola operasional, mengoptimalkan eksekusi tugas berdasarkan kondisi server.

### 3. Skalabilitas & Ketahanan Tingkat Lanjut
-   **Microservices (jika diperlukan):** Memecah Backend API menjadi *microservices* yang lebih kecil dan mandiri untuk domain tertentu, memungkinkan skalabilitas independen dan tim yang lebih fokus. Keputusan ini akan didasarkan pada kebutuhan nyata, bukan hanya tren.
-   **Event-Driven Architecture:** Lebih banyak mengadopsi pola *event-driven* dengan *message queue* terdistribusi untuk komunikasi antar komponen yang lebih tangguh dan *scalable*.
-   **Multi-Tenancy:** Mengembangkan dukungan *multi-tenancy* yang kuat untuk melayani beberapa organisasi atau tim secara terisolasi dalam satu instance Hub.
-   **High Availability:** Menerapkan strategi *high availability* untuk komponen Hub (backend, database) untuk memastikan *uptime* maksimal.

### 4. Developer Experience (DX)
-   **CLI Tools:** Menyediakan *command-line interface* (CLI) yang kaya untuk berinteraksi dengan Savarez Hub, memungkinkan otomatisasi dari sisi *developer*.
-   **API Client SDKs:** Menyediakan *SDK* untuk bahasa pemrograman populer (Python, Go, JS) untuk mempermudah developer mengintegrasikan Savarez Hub ke dalam alur kerja mereka.
-   **Visualisasi & Dashboard Kustom:** Meningkatkan kemampuan visualisasi data dan kustomisasi dashboard agar pengguna dapat membuat tampilan yang relevan dengan kebutuhan mereka.

Dengan visi ini, Savarez Hub akan terus berkembang menjadi platform yang tidak hanya mengelola server, tetapi juga menjadi pusat inovasi dan efisiensi operasional bagi Master.