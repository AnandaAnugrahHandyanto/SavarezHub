# Standar Protokol Komunikasi Savarez Hub

Dokumen ini menjelaskan standar protokol komunikasi resmi antara Savarez Hub dan Savarez Agent, serta antar komponen sistem lainnya. Tujuan utamanya adalah untuk memastikan interaksi yang aman, efisien, dan dapat diskalakan.

## 1. Overview

### Tujuan Communication Protocol
Protokol komunikasi ini dirancang untuk menetapkan aturan dan format yang konsisten untuk semua pertukaran data dalam ekosistem Savarez Hub. Tujuannya adalah untuk:
-   **Memastikan Keamanan:** Melindungi data sensitif dan integritas sistem dari akses tidak sah atau modifikasi.
-   **Meningkatkan Efisiensi:** Mengoptimalkan penggunaan bandwidth dan mengurangi latensi untuk respons yang cepat.
-   **Mendukung Skalabilitas:** Memungkinkan penanganan jumlah server dan permintaan yang besar secara efektif.
-   **Memfasilitasi Ekstensibilitas:** Memudahkan penambahan fitur baru dan integrasi pihak ketiga.
-   **Mencapai Interoperabilitas:** Memastikan komponen yang berbeda dapat berkomunikasi dengan benar, terlepas dari bahasa atau platform implementasinya.

### Mengapa Protokol Penting
Protokol yang jelas sangat penting karena Savarez Hub adalah sistem terdistribusi yang melibatkan banyak komponen yang saling berinteraksi. Tanpa protokol yang terstandardisasi, akan sulit untuk memastikan konsistensi, keamanan, dan pemeliharaan jangka panjang. Ini adalah kontrak antara komponen-komponen.

### Target Desain Protokol
-   **Reliable:** Pesan harus terkirim dengan jaminan (atau dengan mekanisme *retry* yang jelas).
-   **Secure:** Semua komunikasi harus dienkripsi dan diautentikasi.
-   **Performant:** Latensi rendah dan throughput tinggi untuk data *real-time*.
-   **Resilient:** Mampu menangani kegagalan jaringan dan komponen.
-   **Extensible:** Mudah diperluas untuk fitur masa depan dan *plugin*.
-   **Observable:** Mudah untuk memantau, melacak, dan *debug* alur komunikasi.

## 2. Communication Layers

Komunikasi dalam Savarez Hub terjadi melalui beberapa lapisan, masing-masing dengan tanggung jawab spesifik.

```mermaid
graph TD
    B[Browser - UI Rendition] --> F(Frontend - Client Logic);
    F --> A(Backend API - Business Logic);
    A --> D(Database - Data Persistence);
    A -- Agent-Hub Protocol --> G(Savarez Agent - Execution Layer);
    G --> L(Linux System - OS Interaction);

    subgraph Savarez Hub Platform
        F
        A
        D
    end

    subgraph Target Infrastructure
        G
        L
    end
```

### Browser
-   **Tanggung Jawab:** Merender antarmuka pengguna, menerima input pengguna, dan menampilkan data. Bertindak sebagai *user interface client*.
-   **Protokol:** HTTP/HTTPS untuk meminta aset frontend, kemudian HTTP/HTTPS (REST API) dan WebSocket untuk komunikasi data dengan Frontend.

### Frontend
-   **Tanggung Jawab:** Mengelola logika aplikasi sisi klien, berinteraksi dengan Backend API, dan menyajikan data ke Browser. Bertindak sebagai *gateway* antara Browser dan Backend API.
-   **Protokol:** HTTP/HTTPS (REST API) untuk permintaan/respons, WebSocket untuk *real-time* dengan Backend API.

### Backend API (Savarez Hub Core)
-   **Tanggung Jawab:** Lapisan logika bisnis utama. Memproses permintaan dari Frontend, berinteraksi dengan Database, mengelola autentikasi/otorisasi, mengantrekan perintah, dan mengorkestrasi interaksi dengan Savarez Agent.
-   **Protokol:** HTTP/HTTPS (REST API) dari Frontend, Internal Queue (misal: Redis) untuk perintah, HTTPS (REST API) dan WebSocket ke/dari Savarez Agent.

### Database
-   **Tanggung Jawab:** Penyimpanan data persisten untuk semua informasi Savarez Hub (server, pengguna, metrik, log, konfigurasi).
-   **Protokol:** SQL (melalui ORM di Backend API).

### Savarez Agent
-   **Tanggung Jawab:** Mengeksekusi perintah di Linux System, mengumpulkan metrik dan log, serta berkomunikasi dengan Backend API. Bertindak sebagai lapisan eksekusi dan pengumpul data di server target.
-   **Protokol:** HTTPS (REST API) dan WebSocket ke/dari Backend API.

### Linux System
-   **Tanggung Jawab:** Menjalankan sistem operasi, aplikasi, dan layanan. Menyediakan antarmuka (API sistem, file sistem, perintah shell) untuk Savarez Agent.
-   **Protokol:** Internal OS APIs, *shell commands* (dieksekusi oleh Agent).

## 3. Transport Protocol

Savarez Hub memanfaatkan kombinasi protokol transportasi untuk berbagai kebutuhan komunikasi.

### HTTPS (HTTP Secure)
-   **Penggunaan:** Protokol dasar untuk semua komunikasi *request/response* antara Frontend, Backend API, dan Savarez Agent.
-   **Tujuan:** Menyediakan enkripsi TLS/SSL (Transport Layer Security) untuk kerahasiaan dan integritas data, serta otentikasi server.
-   **Spesifikasi:** Semua endpoint API akan diakses melalui HTTPS, menggunakan port standar 443 atau port khusus yang dikonfigurasi.

### REST API (Representational State Transfer)
-   **Penggunaan:** Digunakan oleh Frontend untuk berinteraksi dengan Backend API, dan oleh Backend API untuk mengirim perintah ke Savarez Agent serta menerima metrik/respons dari Agent.
-   **Tujuan:** Menyediakan antarmuka yang *stateless*, standar, dan mudah di-*cache* untuk CRUD (Create, Read, Update, Delete) resource.
-   **Format Data:** JSON (JavaScript Object Notation) sebagai format data utama untuk *request* dan *response*.
-   **Metode HTTP:** GET (ambil data), POST (buat resource/kirim perintah), PUT/PATCH (perbarui resource), DELETE (hapus resource).

### WebSocket (WSS)
-   **Penggunaan:** Untuk komunikasi *full-duplex*, *low-latency*, dan *real-time*.
-   **Kasus Penggunaan:**
    -   **Terminal Remote:** Streaming input/output shell secara interaktif.
    -   **Real-time Monitoring:** Mengalirkan metrik dan log dengan frekuensi tinggi.
    -   **Notifikasi:** Mengirim notifikasi *push* ke Frontend.
-   **Spesifikasi:** Koneksi WebSocket diinisiasi melalui *handshake* HTTP/S, kemudian beralih ke protokol WebSocket.

### Long Polling (Optional / Fallback)
-   **Penggunaan:** Sebagai mekanisme *fallback* atau opsi konfigurasi jika Agent tidak dapat dijangkau secara langsung oleh Hub (misal: di balik NAT atau firewall ketat).
-   **Tujuan:** Memungkinkan Hub untuk mengirim perintah ke Agent yang tidak memiliki alamat IP publik atau *port forwarding*.
-   **Mekanisme:** Agent secara periodik (dengan *timeout* yang panjang) membuat permintaan HTTP ke Hub, dan Hub menahan koneksi terbuka hingga ada perintah baru atau *timeout* tercapai. Agent kemudian memproses perintah dan memulai *polling* lagi.

### Streaming (via WebSocket)
-   **Penggunaan:** Untuk mengalirkan data berkelanjutan seperti *log tail*, *output* terminal, atau *real-time metrics*.
-   **Mekanisme:** Setelah koneksi WebSocket terjalin, data dikirim dalam bentuk frame WebSocket secara berurutan.

### Compression
-   **Penggunaan:** Untuk payload data yang besar (misal: transfer file, kumpulan metrik/log dalam jumlah besar).
-   **Mekanisme:** Menggunakan kompresi standar seperti GZIP pada lapisan HTTP/WebSocket. Frontend, Backend, dan Agent harus mendukung negosiasi dan dekompresi.
-   **Tujuan:** Mengurangi penggunaan *bandwidth* jaringan dan mempercepat transfer data.

### Connection Keep Alive
-   **Penggunaan:** Untuk koneksi HTTP/S agar tidak perlu membangun koneksi baru untuk setiap *request*.
-   **Tujuan:** Mengurangi *overhead* *handshake* TLS dan latensi untuk serangkaian *request* yang berurutan.
-   **Mekanisme:** Menggunakan header `Connection: keep-alive` pada HTTP/1.1 atau *multiplexing* pada HTTP/2.

## 4. Authentication Flow

Otentikasi adalah fondasi keamanan komunikasi.

### User Authentication (Frontend <-> Backend API)
-   **Proses:**
    1.  Pengguna memasukkan kredensial (username/password) di Frontend.
    2.  Frontend mengirim kredensial melalui HTTPS ke endpoint `/api/auth/login` di Backend API.
    3.  Backend API memverifikasi kredensial terhadap Database (password di-*hash* dengan kuat).
    4.  Jika berhasil, Backend API menghasilkan Session Token (misal: JWT atau token berbasis cookie aman).
    5.  Backend API mengirim Session Token kembali ke Frontend.
    6.  Frontend menyimpan Session Token (misal: di `localStorage` untuk JWT, atau di-*handle* otomatis oleh *browser* untuk cookie).
    7.  Untuk *request* selanjutnya, Frontend menyertakan Session Token di header `Authorization` (misal: `Bearer <token>`).
-   **Refresh Token (Opsional):** Untuk sesi yang lebih panjang tanpa memaksa login ulang, dapat digunakan *refresh token* yang disimpan dengan aman di Backend dan digunakan untuk mendapatkan *access token* baru.

### Agent Authentication (Agent <-> Backend API)
-   **Proses:**
    1.  Setelah *Registration* (lihat bagian 5), Agent menerima Agent Token dari Backend API.
    2.  Agent menyimpan Agent Token secara aman di server target.
    3.  Setiap *request* atau *heartbeat* dari Agent ke Backend API menyertakan Agent Token di header `Authorization`.
    4.  Backend API memvalidasi Agent Token. Jika valid, permintaan diproses.
-   **Agent Token:** Token ini unik untuk setiap Agent, dapat berupa JWT atau *string* acak yang panjang, dan dapat di-*revoke* oleh Hub.

### Handshake (Agent ke Hub)
-   **Proses:** Bagian dari proses *Authentication* dan *Connected*. Ketika Agent pertama kali mencoba terhubung atau setelah *reconnect*:
    1.  Agent mengirim permintaan `/api/agent/handshake` dengan Agent Token dan informasi dasar Agent (versi, OS).
    2.  Hub memverifikasi token, mencatat *last_seen*, dan mengonfirmasi status `online` Agent.
    3.  Hub dapat mengirimkan konfigurasi awal atau perintah yang tertunda ke Agent sebagai bagian dari respons *handshake*.

## 5. Agent Registration

Proses pendaftaran Savarez Agent ke Savarez Hub.

```mermaid
sequenceDiagram
    participant S as Savarez Agent (Unregistered)
    participant L as Linux Server
    participant H as Savarez Hub Backend API
    participant D as Database

    S->>L: Install Agent Binary & Config (e.g., manual install or script)
    L-->>S: Agent Installed
    S->>S: Generate Unique Agent Identity (e.g., UUID)
    S->>H: POST /api/agent/register (Agent Identity, Initial Info)
    H->>D: Store Pending Agent Registration
    H-->>S: Agent Registration Response (Agent ID, Registration Token)
    S->>S: Store Agent ID & Registration Token Securely
    S->>H: Initial /api/agent/handshake (Agent ID, Registration Token)
    H->>D: Validate Token, Finalize Agent Status (Connected, Online)
    H-->>S: Handshake Success (Agent Token for future use)
    S->>S: Store Final Agent Token
    S->>H: Start Heartbeat Loop
```

**Penjelasan Proses Registrasi:**
1.  **Install Agent:** Biner Savarez Agent diinstal secara manual atau otomatis di Linux Server. File konfigurasi awal dibuat.
2.  **Generate Identity:** Agent menghasilkan identitas unik lokal (misal: UUID atau ID berbasis hardware) yang akan digunakannya untuk pendaftaran.
3.  **Register ke Hub:** Agent mengirimkan permintaan HTTPS POST ke endpoint `/api/agent/register` di Savarez Hub Backend API, membawa identitas unik dan informasi awal server (misal: OS, arsitektur).
4.  **Receive Agent ID & Registration Token:** Hub menerima permintaan, mencatat informasi Agent, dan mengembalikan `Agent ID` unik yang dibuat oleh Hub, beserta *Registration Token* yang berumur pendek.
5.  **Receive Final Agent Token & Connected:** Agent menggunakan *Registration Token* untuk melakukan *handshake* awal. Hub memvalidasi token, mencatat Agent sebagai `connected` dan `online`, dan mengembalikan `Agent Token` jangka panjang yang akan digunakan Agent untuk semua komunikasi selanjutnya. Agent menyimpan token ini dengan aman.
6.  **Connected:** Agent sekarang sepenuhnya terdaftar, terautentikasi, dan siap beroperasi, memulai siklus *heartbeat*.

## 6. Heartbeat Protocol

Protokol *heartbeat* memastikan Savarez Hub selalu mengetahui status terkini dari Savarez Agent.

-   **Interval:** Agent mengirim *heartbeat* ke Hub secara berkala, interval yang direkomendasikan adalah 10-30 detik. Interval ini dapat dikonfigurasi dari Hub.
-   **Endpoint:** POST `/api/agent/heartbeat`.
-   **Payload:** JSON object yang berisi:
    -   `agent_id`: ID unik Agent.
    -   `agent_token`: Agent Token untuk otentikasi.
    -   `timestamp`: Waktu *heartbeat* dikirim (UTC).
    -   `status`: Status kesehatan Agent (`healthy`, `degraded`, `unresponsive`).
    -   `resource_usage` (opsional): Ringkasan penggunaan CPU, memori oleh Agent itu sendiri.
    -   `agent_version`: Versi Agent yang sedang berjalan.
    -   `last_seen_commands` (opsional): Array ID perintah terakhir yang berhasil diproses oleh Agent, membantu Hub dalam sinkronisasi antrian.
-   **Status:** Hub mencatat `last_seen_timestamp` untuk setiap Agent. Jika *heartbeat* tidak diterima dalam interval tertentu (misal: 2-3 kali interval normal), Hub akan menandai Agent sebagai `offline` atau `unresponsive`.
-   **Failure Detection:** Jika Agent mendeteksi kegagalan internal (misal: gagal mengakses resource, error pada plugin), ia akan menyertakan `status: degraded` dan detail error di payload *heartbeat*.
-   **Retry:** Agent akan mencoba kembali pengiriman *heartbeat* dengan *exponential backoff* jika gagal.
-   **Timeout:** Hub memiliki *timeout* yang dikonfigurasi untuk menerima *heartbeat* sebelum menandai Agent sebagai *offline*.

## 7. Metrics Protocol

Protokol ini mendefinisikan bagaimana metrik performa dikumpulkan dan dikirim oleh Agent ke Hub.

-   **Mekanisme:** Agent mengumpulkan metrik secara periodik (interval dapat dikonfigurasi) dan mengirimkannya ke Hub melalui HTTPS POST ke endpoint `/api/agent/metrics`.
-   **Payload (JSON Array of Metric Objects):**

    ```json
    [
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "cpu",
            "data": {
                "user": 15.2,
                "system": 5.1,
                "idle": 79.7,
                "iowait": 0.0,
                "load_average": [0.5, 0.3, 0.1] 
            }
        },
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "memory",
            "data": {
                "total_mb": 16384,
                "used_mb": 8192,
                "free_mb": 4096,
                "buffers_mb": 1024,
                "cached_mb": 3072
            }
        },
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "disk",
            "data": [
                {
                    "path": "/",
                    "total_gb": 200,
                    "used_gb": 50,
                    "free_gb": 150,
                    "usage_percent": 25.0,
                    "io_reads_ps": 120,
                    "io_writes_ps": 80
                },
                // ... more disk entries
            ]
        },
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "network",
            "data": [
                {
                    "interface": "eth0",
                    "bytes_sent_ps": 10240,
                    "bytes_recv_ps": 20480,
                    "packets_sent_ps": 100,
                    "packets_recv_ps": 200
                },
                // ... more network entries
            ]
        },
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "temperature",
            "data": {
                "cpu_celsius": 45.0,
                "disk_celsius": [
                    {"device": "sda", "temp": 38.0},
                    // ...
                ]
            }
        },
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "process_count",
            "data": {
                "total": 250,
                "running": 10,
                "sleeping": 200,
                "zombie": 0
            }
        },
        {
            "agent_id": "<agent_uuid>",
            "timestamp": "2024-07-26T10:00:00Z",
            "type": "service_status",
            "data": [
                {"name": "nginx", "status": "running"},
                {"name": "mysql", "status": "stopped"},
                // ...
            ]
        }
    ]
    ```

-   **Data Type Standardisasi:** Menggunakan tipe data standar (float untuk persentase, integer untuk byte/count, string untuk nama/status) untuk memudahkan parsing dan penyimpanan di Hub.
-   **Batching:** Agent dapat melakukan *batching* beberapa metrik *event* ke dalam satu permintaan HTTP untuk mengurangi *overhead* jaringan.

## 8. Command Protocol

Protokol perintah mengatur eksekusi tugas-tugas operasional di server target.

```mermaid
sequenceDiagram
    participant H as Savarez Hub Backend API
    participant Q as Command Queue (e.g., Redis)
    participant A as Savarez Agent
    participant S as Linux System

    H->>Q: Enqueue Command (command_id, type, params, timeout, signature)
    A->>H: Poll/Receive Command Request (Agent ID)
    H-->>A: Command Payload (command_id, type, params, timeout, signature)
    A->>A: Verify Command Signature
    A->>A: Validate & Sanitize Parameters
    A->>S: Execute Command (e.g., systemd restart nginx)
    S-->>A: Execution Result (stdout, stderr, exit_code)
    A->>A: Process & Format Result
    A->>H: POST /api/agent/commands/{command_id}/result (Result Payload)
    H->>Q: Update Command Status in Queue
    H->>H: Process Result, Notify Frontend
```

-   **Hub ke Queue:** Backend API menerima permintaan perintah, membuat `command_id` unik, dan mengantrekannya ke *Command Queue*. Payload perintah juga dapat ditandatangani oleh Hub untuk verifikasi integritas oleh Agent.
-   **Agent Poll/Receive:** Agent secara aktif *polling* ke Hub untuk perintah baru (GET `/api/agent/commands/pending`) atau menerima perintah melalui WebSocket.
-   **Command Payload (JSON):**
    ```json
    {
        "command_id": "uuid-command-123",
        "type": "shell_exec",
        "parameters": {
            "command": "sudo systemctl restart nginx",
            "user": "root",
            "timeout_seconds": 60,
            "env": {"PATH": "/usr/bin:/bin"}
        },
        "timestamp": "2024-07-26T10:05:00Z",
        "signature": "<digital_signature_of_payload>" 
    }
    ```
-   **Agent Validation & Execution:** Agent memverifikasi tanda tangan perintah (jika ada), memvalidasi parameter, dan menjalankan perintah di Linux System. Agent harus menggunakan prinsip *least privilege* (misal: menjalankan sebagai pengguna non-root kecuali jika `sudo` diperlukan).
-   **Result Payload (JSON):**
    ```json
    {
        "command_id": "uuid-command-123",
        "agent_id": "uuid-agent-456",
        "status": "success", // or "failed", "timeout"
        "exit_code": 0,
        "stdout": "Nginx restarted successfully.",
        "stderr": "",
        "duration_ms": 1200,
        "timestamp_completed": "2024-07-26T10:05:01.200Z"
    }
    ```
-   **Agent ke Hub:** Agent mengirimkan hasil perintah ke endpoint `/api/agent/commands/{command_id}/result` di Hub.

## 9. Terminal Protocol

Protokol terminal remote menyediakan akses shell interaktif secara *real-time*.

-   **Session:** Setiap sesi terminal remote adalah koneksi WebSocket *full-duplex* yang unik.
-   **Open:** Frontend meminta pembukaan sesi terminal melalui Backend API (POST `/api/servers/{id}/terminal/open`). Backend mengotorisasi dan menginstruksikan Agent untuk memulai proses shell, lalu menjembatani koneksi WebSocket dari Frontend ke Agent.
-   **Close:** Sesi ditutup oleh pengguna di Frontend atau karena *timeout* idle. Agent juga akan menghentikan proses shell di server.
-   **Resize:** Frontend mengirimkan dimensi terminal (kolom, baris) ke Agent melalui WebSocket agar proses shell di server dapat menyesuaikan diri.
-   **Streaming:**
    -   **Input (Frontend -> Hub -> Agent -> Shell):** Karakter *keyboard* yang diketik pengguna di Frontend dikirim sebagai pesan WebSocket ke Hub, lalu diteruskan ke *stdin* proses shell yang dijalankan oleh Agent.
    -   **Output (Shell -> Agent -> Hub -> Frontend):** Output (stdout, stderr) dari proses shell dialirkan sebagai pesan WebSocket dari Agent ke Hub, lalu ke Frontend untuk ditampilkan.
-   **Timeout:** Sesi terminal memiliki *timeout* idle yang dikonfigurasi. Jika tidak ada aktivitas selama periode ini, sesi akan otomatis ditutup.

## 10. File Transfer Protocol

Protokol transfer file memungkinkan pengunggahan dan pengunduhan file/direktori antara Savarez Hub dan server target.

-   **Upload (Hub -> Agent -> Server):**
    1.  Frontend menginisiasi *upload* ke Backend API (POST `/api/servers/{id}/files/upload`).
    2.  Backend menerima file, menyimpannya sementara, dan mengirim perintah `file_transfer` ke Agent, menyertakan URL untuk mengunduh file sementara dan *destination path*.
    3.  Agent mengunduh file dari Backend (HTTPS), memverifikasi *checksum*.
    4.  Agent menyimpan file di *destination path* di Linux Server dengan izin yang ditentukan.
-   **Download (Server -> Agent -> Hub -> Frontend):**
    1.  Frontend menginisiasi *download* dari Backend API (GET `/api/servers/{id}/files/download?path=/some/file`).
    2.  Backend mengirim perintah `get_file` ke Agent.
    3.  Agent membaca file di Linux Server, melakukan *checksum*.
    4.  Agent mengunggah file ke Backend API (HTTPS POST) atau menyediakan *presigned URL* jika file terlalu besar.
    5.  Backend meneruskan file ke Frontend.
-   **Checksum:** Setiap transfer file harus disertai dengan *checksum* (misal: SHA256) yang dihasilkan di sumber dan diverifikasi di tujuan untuk memastikan integritas data.
-   **Resume (Opsional):** Untuk file besar, protokol dapat mendukung kemampuan untuk melanjutkan transfer yang terputus.
-   **Compression:** Data file dapat dikompresi selama transfer untuk menghemat *bandwidth*.
-   **Permission:** Agent harus menerapkan izin file yang ditentukan selama *upload*.
-   **Overwrite Policy:** Untuk *upload*, harus ada kebijakan yang jelas tentang bagaimana menangani file yang sudah ada (overwrite, error, rename).

## 11. Plugin Communication

Komunikasi melibatkan plugin di sisi Hub dan Agent.

### Plugin di Savarez Hub (Backend API)
-   **Mekanisme:** Plugin berkomunikasi dengan Hub melalui API yang diekspos oleh Hub. Ini bisa berupa *hooks*, *event bus*, atau layanan internal.
-   **Contoh:** Plugin notifikasi dapat mendaftar untuk mendengarkan *event* `server.offline` dari Hub dan memicu pengiriman notifikasi ke platform pihak ketiga (misal: Slack API).
-   **API Plugin:** Hub menyediakan SDK (Software Development Kit) atau set interface yang memungkinkan plugin untuk mendaftar layanan, mendefinisikan endpoint API mereka sendiri, atau berinteraksi dengan layanan inti Hub (misal: database, antrian perintah).
-   **Lifecycle Plugin:** Hub bertanggung jawab untuk memuat, mengaktifkan/menonaktifkan, dan mengelola dependensi plugin.

### Plugin di Savarez Agent
-   **Mekanisme:** Plugin berkomunikasi dengan Agent melalui API internal yang diekspos oleh Agent, seringkali menggunakan mekanisme IPC (Inter-Process Communication) atau RPC (Remote Procedure Call) lokal (misal: gRPC lokal).
-   **Extension Points (Hooks):** Agent menyediakan *hook* yang dapat di-*subscribe* oleh plugin (misal: `on_metrics_collected`, `on_command_received`).
-   **Agent API untuk Plugin:** Agent mengekspos API untuk plugin agar dapat:
    -   Menjalankan perintah dengan izin Agent (terbatas).
    -   Mengakses konfigurasi Agent.
    -   Mengirim metrik atau log kustom ke Hub.
    -   Melaporkan status kesehatannya sendiri.
-   **Lifecycle Plugin:** Agent bertanggung jawab untuk memuat, menjalankan, memantau, dan menghentikan plugin.

## 12. Error Handling

Penanganan error yang robust sangat penting untuk keandalan sistem.

-   **Standard Error Code:** Semua API akan mengembalikan kode error standar (misal: kode status HTTP untuk REST API) dan payload JSON yang terstruktur dengan `error_code`, `message`, dan `details`.
-   **Retry Strategy:** Klien (Frontend, Backend, Agent) harus mengimplementasikan strategi *retry* dengan *exponential backoff* untuk *transient failures* (misal: *network timeout*, *service temporarily unavailable*).
-   **Reconnect:** Koneksi *long-lived* (WebSocket) harus memiliki mekanisme *reconnect* otomatis dengan *backoff*.
-   **Offline Mode (Agent):** Jika Agent tidak dapat terhubung ke Hub, ia harus dapat beroperasi dalam mode *offline* terbatas (misal: terus mengumpulkan metrik dan log secara lokal, mengantrekan perintah untuk dikirim saat koneksi pulih).
-   **Queue Recovery (Hub):** Jika Hub mengalami kegagalan, *Command Queue* harus dapat di-*persist* (misal: Redis persistensi) sehingga perintah tidak hilang dan dapat dilanjutkan saat Hub pulih.

## 13. Version Compatibility

Versioning memastikan bahwa komponen dapat berevolusi tanpa merusak seluruh sistem.

-   **Hub Version:** Mengikuti Semantic Versioning (MAJOR.MINOR.PATCH).
-   **Agent Version:** Mengikuti Semantic Versioning (MAJOR.MINOR.PATCH).
-   **Protocol Version:** API komunikasi akan di-*versioning* (misal: `/api/v1/`, `/api/v2/`). Perubahan pada MAJOR version protocol berarti *breaking changes*.
-   **Backward Compatibility:** Hub (versi baru) harus dapat berkomunikasi dengan Agent (versi lama) dalam batas `MINOR` tertentu, mungkin dengan fungsionalitas terbatas. Agent (versi baru) juga harus dapat berkomunikasi dengan Hub (versi lama) dalam batas `MINOR` tertentu.
-   **Deprecation Policy:** Ketika versi protocol/API baru diperkenalkan, versi lama akan di-*deprecate* dengan pengumuman jelas dan didukung untuk jangka waktu tertentu sebelum dihentikan sepenuhnya.

## 14. Security

Aspek keamanan yang diterapkan dalam komunikasi.

-   **TLS (Transport Layer Security):** Wajib untuk semua komunikasi HTTP/HTTPS/WebSocket. Menggunakan sertifikat TLS yang valid dan terpercaya.
-   **Certificate Pinning:** Untuk Agent, opsional untuk mem-*pin* sertifikat Hub atau *root CA* tertentu, menambah perlindungan terhadap *Man-in-the-Middle*.
-   **Token Rotation:** Agent Token dan Session Token pengguna harus memiliki masa berlaku dan mekanisme *rotation* yang teratur untuk mengurangi risiko kompromi.
-   **Replay Protection:** Melindungi terhadap serangan *replay* dengan menggunakan *nonce* (number used once) atau *timestamp* yang validasi dalam setiap *request* kritis, terutama untuk perintah Agent.
-   **Integrity Check:** Penggunaan *checksum* (misal: SHA256) atau tanda tangan digital untuk memverifikasi integritas payload data, terutama untuk perintah dan transfer file.
-   **Audit Log:** Semua upaya komunikasi, autentikasi, otorisasi, dan eksekusi perintah dicatat secara rinci di log audit Hub dan Agent.

## 15. Future Expansion

Protokol komunikasi dirancang untuk mengakomodasi teknologi dan pola komunikasi masa depan.

### gRPC (Google Remote Procedure Call)
-   **Fungsionalitas:** Untuk komunikasi performa tinggi antara Hub dan Agent, terutama jika adopsi *microservices* di Backend.
-   **Manfaat:** Menggunakan HTTP/2, *protocol buffers* untuk serialisasi data yang efisien, dan *strong typing*.

### QUIC
-   **Fungsionalitas:** Protokol transportasi berbasis UDP yang menyediakan fitur seperti *multiplexing*, *stream control*, dan *connection migration*.
-   **Manfaat:** Potensi peningkatan kinerja dan keandalan dibandingkan TCP/TLS tradisional, terutama di jaringan yang tidak stabil.

### Message Queue (Hub-to-Agent Event Bus)
-   **Fungsionalitas:** Menggunakan *message queue* terpusat (misal: Kafka, RabbitMQ) sebagai bus *event* antara Hub dan Agent.
-   **Manfaat:** Memungkinkan komunikasi *loosely coupled*, *event-driven*, dan skalabilitas yang lebih tinggi.

### Mesh Communication (Agent-to-Agent)
-   **Fungsionalitas:** Memungkinkan Agent untuk berkomunikasi langsung satu sama lain untuk tugas-tugas terdistribusi (misal: *peer discovery*, sinkronisasi data antar server).
-   **Manfaat:** Mengurangi beban pada Hub, memungkinkan *self-healing* di tingkat lokal.

### Event Bus (Internal Hub/Agent)
-   **Fungsionalitas:** Pola komunikasi *publish/subscribe* internal untuk komponen dalam Hub atau Agent untuk bereaksi terhadap *event* tanpa *tight coupling*.

### Offline Synchronization (Agent)
-   **Fungsionalitas:** Jika Agent offline, ia mengumpulkan data dan perintah secara lokal, lalu menyinkronkan dengan Hub secara efisien setelah koneksi pulih.
-   **Manfaat:** Memastikan tidak ada kehilangan data atau *missed commands* selama periode *offline*.
