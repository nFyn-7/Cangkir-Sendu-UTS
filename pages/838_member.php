<style>
    /* Foto Profil NIM Genap */
    .foto-profil-genap {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border: 4px solid var(--primary);
        border-radius: 50%;
        background-color: var(--white);
    }

    @media (width: 200px) {
        .foto-profil-genap {
            border-radius: 0;
        }
    }
</style>

<div class="card-wide-kelompok-3 card-kelompok-3">
    <h2 class="section-title-kelompok-3">Pendaftaran Member</h2>
    <p class="section-intro-kelompok-3">Bergabunglah dengan program keanggotaan kami untuk mendapatkan berbagai
        penawaran eksklusif, poin *reward*, dan informasi promosi terbaru. Seluruh data Anda akan dikelola dengan
        tingkat privasi dan keamanan yang tinggi.</p>

    <!-- Foto Profil NIM Genap -->
    <div class="foto-profil-wrapper-kelompok-3">
        <img src="assets/form/CAPIBARAAA.jpeg" alt="Foto Profil" class="foto-profil-genap">
    </div>


    <form id="form_member_838" class="form-wrapper-kelompok-3">

        <!-- Bidang Input -->
        <div class="form-group-kelompok-3">
            <label for="nama_member_838" class="form-label-kelompok-3">Nama Lengkap</label>
            <input type="text" id="nama_member_838" name="nama_member_838" required class="form-input-kelompok-3"
                placeholder="Masukkan nama lengkap Anda">
        </div>

        <!-- Bidang Input -->
        <div class="form-group-kelompok-3">
            <label for="email_member_838" class="form-label-kelompok-3">Alamat Email</label>
            <input type="email" id="email_member_838" name="email_member_838" required class="form-input-kelompok-3"
                placeholder="contoh: nama@email.com">
        </div>

        <!-- Bidang Input -->
        <div class="form-group-kelompok-3">
            <label for="kontak_member_838" class="form-label-kelompok-3">Nomor Telepon aktif</label>
            <input type="tel" id="kontak_member_838" name="kontak_member_838" required class="form-input-kelompok-3"
                pattern="[0-9+]{8,15}" title="Masukkan 8-15 digit angka" placeholder="Masukkan nomor telepon">
        </div>

        <!-- Bidang Input -->
        <div class="form-group-kelompok-3">
            <label for="tanggal_lahir_838" class="form-label-kelompok-3">Tanggal Lahir</label>
            <input type="date" id="tanggal_lahir_838" name="tanggal_lahir_838" required class="form-input-kelompok-3">
        </div>

        <!-- Bidang Input -->
        <div class="form-group-kelompok-3">
            <label for="paket_member_838" class="form-label-kelompok-3">Pilihan Paket</label>
            <select id="paket_member_838" name="paket_member_838" required class="form-input-kelompok-3">
                <option value="">-- Pilih Paket Member --</option>
                <option value="Silver">Silver</option>
                <option value="Gold">Gold</option>
                <option value="Platinum">Platinum</option>
            </select>
        </div>

        <!-- Bidang Input -->
        <div class="form-group-kelompok-3">
            <label for="preferensi_kopi_838" class="form-label-kelompok-3">Preferensi Minuman / Catatan</label>
            <textarea id="preferensi_kopi_838" name="preferensi_kopi_838" rows="3" class="form-input-kelompok-3"
                placeholder="Ceritakan minuman favorit Anda atau catatan tambahan (opsional)"></textarea>
        </div>

        <!-- Tombol Aksi -->
        <button type="submit" name="submit_member_838"
            class="button-kelompok-3 button-dark-kelompok-3 section-action-kelompok-3"
            style="width: 100%; margin-top: 10px;">
            Daftar Menjadi Member
        </button>

        <!-- Tombol Hapus Hasil -->
        <button type="button" id="hapus_output_838" class="button-kelompok-3 button-light-kelompok-3"
            style="width: 100%; margin-top: 10px;">
            Hapus Hasil
        </button>
    </form>

    <!-- Tempat menampilkan hasil pendaftaran -->
    <div id="output838"></div>
</div>
