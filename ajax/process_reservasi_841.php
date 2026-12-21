<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_member_838'])) {

    $nama_member_838 = htmlspecialchars($_POST['nama_member_838']);
    $email_member_838 = htmlspecialchars($_POST['email_member_838']);
    $kontak_member_838 = htmlspecialchars($_POST['kontak_member_838']);
    $tanggal_lahir_838 = htmlspecialchars($_POST['tanggal_lahir_838']);
    $preferensi_838 = htmlspecialchars($_POST['preferensi_kopi_838']);

    $daftar_paket_838 = ['Silver', 'Gold', 'Platinum'];
    $paket_member_838 = $_POST['paket_member_838'] ?? '';
    if (!in_array($paket_member_838, $daftar_paket_838, true)) {
        $paket_member_838 = 'Tidak valid';
    }

    echo '<div class="card-wide-kelompok-3 card-kelompok-3 result-container-kelompok-3">';
    echo '<h3 class="section-title-kelompok-3" style="margin-bottom: 15px;">Pendaftaran Berhasil</h3>';
    echo '<p style="margin-bottom: 20px; font-family: var(--font-body); color: var(--text-dark);">Terima kasih telah bergabung. Berikut adalah ringkasan profil keanggotaan Anda:</p>';

    echo '<div class="result-grid-kelompok-3">';

    echo '<div class="result-label-kelompok-3">Nama Lengkap</div>';
    echo '<div>: ' . $nama_member_838 . '</div>';

    echo '<div class="result-label-kelompok-3">Email</div>';
    echo '<div>: ' . $email_member_838 . '</div>';

    echo '<div class="result-label-kelompok-3">Nomor Telepon</div>';
    echo '<div>: ' . $kontak_member_838 . '</div>';

    echo '<div class="result-label-kelompok-3">Tanggal Lahir</div>';
    echo '<div>: ' . $tanggal_lahir_838 . '</div>';

    echo '<div class="result-label-kelompok-3">Paket Member</div>';
    echo '<div>: ' . $paket_member_838 . '</div>';

    echo '<div class="result-label-kelompok-3">Preferensi</div>';

    if (empty(trim($preferensi_838))) {
        echo '<div>: <i>Tidak ada preferensi spesifik yang dicatat.</i></div>';
    } else {
        echo '<div>: ' . nl2br($preferensi_838) . '</div>';
    }

    echo '</div>';
    echo '</div>';
}
?>