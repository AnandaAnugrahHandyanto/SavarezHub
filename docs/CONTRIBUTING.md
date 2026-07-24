# Panduan Kontribusi Savarez Hub

Kami menyambut kontribusi dari komunitas untuk menjadikan Savarez Hub platform yang lebih baik. Harap ikuti panduan ini untuk memastikan proses kontribusi yang lancar dan efektif.

## Filosofi Kontribusi
-   **Kolaborasi:** Kami percaya pada kekuatan komunitas.
-   **Kualitas:** Kami berkomitmen pada kode yang bersih, terdokumentasi, dan teruji.
-   **Inovasi:** Kami mendorong ide-ide baru yang sejalan dengan visi proyek.

## Bagaimana Cara Berkontribusi?

### 1. Laporkan Bug
-   Sebelum melaporkan *bug*, periksa apakah *issue* serupa sudah ada.
-   Gunakan template *bug report* yang disediakan (jika ada) di GitHub Issues.
-   Berikan informasi yang jelas dan lengkap:
    -   Langkah-langkah untuk mereproduksi *bug*.
    -   Perilaku yang diharapkan.
    -   Perilaku aktual yang terjadi.
    -   Versi Savarez Hub yang digunakan.
    -   Informasi lingkungan (OS, versi PHP/Go/Node, dll.).
    -   *Screenshot* atau *log* jika relevan.

### 2. Ajukan Fitur Baru
-   Sebelum mengajukan fitur, diskusikan idenya terlebih dahulu di GitHub Discussions atau buka *issue* fitur. Ini membantu memastikan fitur sejalan dengan *roadmap* dan tidak tumpang tindih dengan pekerjaan yang sedang berjalan.
-   Jelaskan kasus penggunaan (*use case*) dan manfaat yang akan diberikan fitur tersebut.

### 3. Kontribusi Kode
1.  **Fork Repositori:** *Fork* repositori `savarez/savarez-hub` ke akun GitHub Anda.
2.  **Clone Repositori:**
    ```bash
    git clone https://github.com/your-username/savarez-hub.git
    cd savarez-hub
    ```
3.  **Buat Branch Baru:** Buat *branch* fitur atau *bugfix* dari *branch* `main`.
    ```bash
    git checkout main
    git pull origin main
    git checkout -b feature/nama-fitur-anda # atau bugfix/deskripsi-bug
    ```
4.  **Lakukan Perubahan:** Tulis kode Anda. Pastikan untuk:
    -   Mengikuti [Panduan Pengembangan](DEVELOPMENT_GUIDE.md) dan konvensi kode.
    -   Menulis *test* yang relevan untuk perubahan Anda.
    -   Memastikan semua *test* lolos.
    -   Menjaga komit tetap kecil dan fokus pada satu hal.
    -   Menulis pesan komit yang jelas dan deskriptif.
5.  **Rebase dan Push:** Sebelum membuat *Pull Request* (PR), lakukan *rebase* dengan *branch* `main` terbaru dari *upstream* untuk menghindari konflik dan menjaga riwayat bersih.
    ```bash
    git fetch upstream
    git rebase upstream/main
    git push origin feature/nama-fitur-anda -f # Gunakan -f jika sudah pernah push
    ```
    **Penting:** Hindari *merge* `main` ke *branch* Anda jika Anda bisa *rebase*.
6.  **Buat Pull Request:**
    -   Buka PR ke *branch* `main` di repositori `savarez/savarez-hub`.
    -   Berikan deskripsi PR yang jelas:
        -   Apa yang diubah?
        -   Mengapa perubahan ini diperlukan?
        -   Bagaimana cara mengujinya?
        -   Referensi *issue* terkait (misal: `Fixes #123`, `Closes #456`).
    -   Pastikan CI/CD lolos.

## Standar Kode
-   **Linting & Formatting:** Gunakan alat *linting* dan *formatter* yang dikonfigurasi dalam proyek.
-   **Test Coverage:** Upayakan *test coverage* yang baik untuk kode yang Anda tambahkan/ubah.
-   **Dokumentasi:** Tambahkan/perbarui dokumentasi yang relevan (misal: `CHANGELOG.md`, `FEATURES.md`, *docstrings* kode).

## Kode Etik
Ikuti kode etik proyek (jika ada) dan jaga lingkungan kolaborasi yang positif dan saling menghormati.

Terima kasih atas kontribusi Anda untuk Savarez Hub!