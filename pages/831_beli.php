<?php
// BAGIAN MENU
$menu_831 = [
    'Iced Kopi Guren' => 25000,
    'Iced Cheezy Latte' => 30000,
    'Magic Seasonal' => 30000,
    'Espresso' => 18000,
    'Americano' => 20000,
    'Cappuccino' => 25000,
    'Caffe Latte' => 26000,
    'Kopi Susu' => 22000,
    'Matcha Latte' => 27000,
    'Coklat Panas' => 24000,
];

// BAGIAN UKURAN
$ukuran_831 = [
    'Small' => 0,
    'Medium' => 4000,
    'Large' => 8000,
];
?>

<style>
    .foto-profil-ganjil {
        width: 140px;
        height: 140px;
        object-fit: cover;
        border: 4px solid var(--primary);
        border-radius: 0;
        background-color: var(--white);
    }

    @media (max-width: 300px) {
        .foto-profil-ganjil {
            border-radius: 50%;
        }
    }
</style>

<div class="card-wide-kelompok-3 card-kelompok-3">

    <h2 class="section-title-kelompok-3">
        Formulir Pembelian
    </h2>

    <p class="section-intro-kelompok-3">
        Silakan lengkapi detail di bawah ini untuk memesan
        minuman favorit Anda.
    </p>

    <div class="foto-profil-wrapper-kelompok-3">
        <img class="foto-profil-ganjil" src="./assets/form/yuki.jpg" alt="Foto profil" width="140" height="140">
    </div>

    <form id="form_beli_831" class="form-wrapper-kelompok-3">

        <div class="form-group-kelompok-3">
            <label for="nama_831" class="form-label-kelompok-3">
                Nama Pelanggan
            </label>

            <input type="text" id="nama_831" name="nama_831" required class="form-input-kelompok-3">
        </div>

        <div class="form-group-kelompok-3">
            <label for="telepon_831" class="form-label-kelompok-3">
                Nomor Telepon
            </label>

            <input type="tel" id="telepon_831" name="telepon_831" pattern="[0-9+]{8,15}"
                title="Masukkan 8-15 digit angka" required class="form-input-kelompok-3">
        </div>

        <div class="form-group-kelompok-3">
            <label for="minuman_831" class="form-label-kelompok-3">
                Pilihan Minuman
            </label>

            <select id="minuman_831" name="minuman_831" required class="form-input-kelompok-3">

                <option value="">-- Pilih Minuman --</option>

                <?php foreach ($menu_831 as $nama_menu_831 => $harga_menu_831): ?>
                    <option value="<?= $nama_menu_831 ?>">
                        <?= $nama_menu_831 ?>
                        (Rp <?= number_format($harga_menu_831, 0, ',', '.') ?>)
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group-kelompok-3">
            <label for="ukuran_831" class="form-label-kelompok-3">
                Ukuran Minuman
            </label>

            <select id="ukuran_831" name="ukuran_831" required class="form-input-kelompok-3">

                <option value="">-- Pilih Ukuran --</option>

                <?php foreach ($ukuran_831 as $nama_ukuran_831 => $tambahan_831): ?>
                    <option value="<?= $nama_ukuran_831 ?>">
                        <?= $nama_ukuran_831 ?>
                        <?= $tambahan_831 > 0
                            ? '(+Rp ' . number_format($tambahan_831, 0, ',', '.') . ')'
                            : '' ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group-kelompok-3">
            <label for="jumlah_831" class="form-label-kelompok-3">
                Jumlah
            </label>

            <input type="number" id="jumlah_831" name="jumlah_831" min="1" max="50" required
                class="form-input-kelompok-3">
        </div>

        <div class="form-group-kelompok-3">
            <label for="catatan_831" class="form-label-kelompok-3">
                Catatan Tambahan
            </label>

            <textarea id="catatan_831" name="catatan_831" rows="4" class="form-input-kelompok-3"
                placeholder="Contoh: less sugar, tanpa es, tambah shot espresso"></textarea>
        </div>

        <button type="submit" class="button-kelompok-3 button-dark-kelompok-3 section-action-kelompok-3"
            style="width: 100%; margin-top: 10px;">
            Konfirmasi Pesanan
        </button>

        <button type="button" id="hapus_output_831" class="button-kelompok-3 button-light-kelompok-3"
            style="width: 100%; margin-top: 10px;">
            Hapus Hasil
        </button>

    </form>

    <!-- Tempat menampilkan hasil pembelian -->
    <div id="output831"></div>

</div>