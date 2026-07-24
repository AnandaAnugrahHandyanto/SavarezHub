# Arsitektur Savarez Hub

Savarez Hub dirancang sebagai platform terdistribusi dengan komponen-komponen yang saling berinteraksi untuk memberikan kontrol penuh atas infrastruktur Linux. Arsitektur ini memisahkan tanggung jawab secara jelas untuk skalabilitas, keamanan, dan *maintainability*.

## Komponen Utama

```
+-------------------+       +--------------------+       +-------------------+       +-----------------+       +---------------+
|      Browser      | ----> |    Savarez Hub     | ----> |     REST API      | ----> |  Savarez Agent  | ----> | Linux Server  |
| (User Interface)  |       | (Backend Services) |       | (Communication)   |       | (Execution Layer) |       | (Target System) |
+-------------------+       +--------------------+       +-------------------+       +-----------------+       +---------------+
          ^                                 |                               ^
          |                                 |                               |
          +---------------------------------+-------------------------------+
                                  (Database - MySQL/PostgreSQL)
```

### 1. Browser (User Interface)
-   **Deskripsi:** Antarmuka pengguna berbasis web yang diakses oleh *developer* atau administrator.
-   **Tanggung Jawab:**
    -   Menampilkan *dashboard*, status server, *log*, dan informasi *monitoring*.
    -   Menerima input pengguna (perintah, konfigurasi, *script*).
    -   Berinteraksi dengan Savarez Hub melalui REST API.
    -   Menyediakan pengalaman pengguna yang intuitif dan responsif.
-   **Teknologi (Frontend):** Belum ditentukan (akan mempertimbangkan *framework* modern seperti React, Vue, atau Angular).

### 2. Savarez Hub (Backend Services)
-   **Deskripsi:** Aplikasi utama yang berjalan di server *control plane*. Ini adalah inti dari platform Savarez Hub.
-   **Tanggung Jawab:**
    -   Mengelola autentikasi dan otorisasi pengguna.
    -   Mengelola data server, *project*, *deployment*, *monitoring*, dan konfigurasi.
    -   Menerima permintaan dari *Browser* (melalui REST API).
    -   Memproses logika bisnis (misal: menjadwalkan tugas, memicu *deployment*).
    -   Berkomunikasi dengan Savarez Agent di *target server* melalui REST API.
    -   Menyimpan data persisten ke Database.
    -   Menyediakan *API* internal untuk *plugin* dan modul lainnya.
-   **Teknologi (Backend):** PHP (Laravel *framework*).

### 3. REST API (Communication Layer)
-   **Deskripsi:** Protokol komunikasi standar berbasis HTTP/S yang digunakan untuk interaksi antara komponen-komponen.
-   **Tanggung Jawab:**
    -   Menyediakan *endpoint* yang terstruktur untuk *Browser* berinteraksi dengan Savarez Hub.
    -   Menyediakan *endpoint* yang aman dan terautentikasi untuk Savarez Hub berinteraksi dengan Savarez Agent.
    -   Menegakkan kontrak data dan *error handling* yang konsisten.
-   **Teknologi:** OpenAPI/Swagger untuk spesifikasi, JSON sebagai format data.

### 4. Savarez Agent (Execution Layer)
-   **Deskripsi:** Aplikasi ringan yang diinstal di setiap *target Linux Server* yang akan dikelola.
-   **Tanggung Jawab:**
    -   Menerima perintah dari Savarez Hub melalui REST API.
    -   Mengeksekusi perintah di *target Linux Server* (misal: menjalankan *script*, mengumpulkan metrik, mengelola proses).
    -   Mengumpulkan data *monitoring* (CPU, memori, disk, jaringan) dan mengirimkannya kembali ke Savarez Hub.
    -   Melaporkan status dan *log* sistem.
    -   Menyediakan *interface* yang aman dan terotentikasi untuk komunikasi dengan Savarez Hub.
    -   Dirancang untuk *resource-efficient* dan *fault-tolerant*.
-   **Teknologi:** Go atau Python (dipilih karena ringan dan performa).

### 5. Linux Server (Target System)
-   **Deskripsi:** Server fisik atau virtual yang menjalankan sistem operasi Linux yang ingin dikelola.
-   **Tanggung Jawab:**
    -   Menjalankan aplikasi dan layanan yang sebenarnya.
    -   Menyediakan *resource* (CPU, memori, disk) untuk Savarez Agent.
    -   Menjadi target untuk eksekusi perintah, *deployment*, dan *monitoring*.
-   **Lingkungan:** Berbagai distro Linux (Ubuntu, Debian, CentOS, Arch Linux, dll.).

## Database
-   **Deskripsi:** Penyimpanan data persisten untuk Savarez Hub.
-   **Tanggung Jawab:**
    -   Menyimpan data pengguna, konfigurasi server, *project*, *monitoring metrics*, *log*, dan informasi lainnya.
    -   Memastikan integritas, ketersediaan, dan keamanan data.
-   **Teknologi:** MySQL atau PostgreSQL (pilihan akan dipertimbangkan berdasarkan skalabilitas dan fitur).

## Alur Kerja Komunikasi
1.  Pengguna berinteraksi dengan *Browser* (Frontend).
2.  *Browser* mengirim permintaan ke Savarez Hub melalui REST API.
3.  Savarez Hub memproses permintaan, mungkin mengambil atau menyimpan data dari Database.
4.  Jika diperlukan interaksi dengan *target server*, Savarez Hub mengirim permintaan ke Savarez Agent di server tersebut melalui REST API (HTTP/S).
5.  Savarez Agent mengeksekusi perintah di *Linux Server* dan mengembalikan hasilnya ke Savarez Hub.
6.  Savarez Hub memproses hasil dan mengembalikannya ke *Browser*.
7.  *Browser* menampilkan informasi kepada pengguna.