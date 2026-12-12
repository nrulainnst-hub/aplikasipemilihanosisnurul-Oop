<?php
declare(strict_types=1);

final class KontakPanitiaPresenter
{
    /**
     * @return array<string, string>
     */
    public static function getInfoSekolah(): array
    {
        return [
            'nama_sekolah' => 'SMKN 1 Karang Baru',
            'alamat_jalan' => 'Jln. Ir. H. Juanda, Gampong Bundar',
            'kecamatan'    => 'Kec. Karang Baru, Kab. Aceh Tamiang, Aceh 24476',
            'layanan'      => 'Panitia / Petugas TPS Digital',
            'jam_layanan'  => 'Tersedia selama jam pemilihan OSIS berlangsung',
            'bantuan_akun' => 'Lupa password, akun terkunci, atau belum terdaftar sebagai pemilih dapat dikonfirmasi langsung ke meja panitia TPS.',
            'maps_embed'   => 'https://www.google.com/maps?q=SMKN+1+Karang+Baru+Aceh+Tamiang&output=embed',
            'maps_link'    => 'https://www.google.com/maps/search/?api=1&query=SMKN+1+Karang+Baru+Aceh+Tamiang',
        ];
    }

    public static function escape($value): string
    {
        return htmlspecialchars((string) ($value ?? '-'), ENT_QUOTES, 'UTF-8');
    }
}

$pageTitle = 'Kontak Panitia';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';

$info = KontakPanitiaPresenter::getInfoSekolah();
?>

<section style="max-width:1040px;margin:44px auto 70px;padding:0 22px;">
    <div style="background:#fff;border:1px solid #e2ebf6;border-radius:22px;padding:36px;box-shadow:0 12px 30px rgba(16,43,80,.06);">
        <div style="font-size:11.5px;font-weight:850;letter-spacing:2.5px;color:#2563eb;">PUSAT BANTUAN</div>
        <h1 style="margin:10px 0 12px;font-size:clamp(26px,3.6vw,34px);font-weight:850;color:#102b50;">Kontak Panitia Pemilihan OSIS</h1>
        <p style="margin:0 0 28px;color:#64748b;font-size:14.5px;line-height:1.65;max-width:720px;">
            Jika mengalami kendala saat login, verifikasi data pemilih, atau menggunakan hak pilih pada sistem E-Voting OSIS, silakan hubungi panitia pemilihan di sekolah.
        </p>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-bottom:24px;">
            <div style="padding:20px;border-radius:16px;background:#f8fafc;border:1px solid #e2ebf6;">
                <div style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:750;color:#2563eb;margin-bottom:6px;">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>LOKASI SEKOLAH</span>
                </div>
                <strong style="display:block;font-size:15.5px;color:#102b50;margin-bottom:4px;">
                    <?= KontakPanitiaPresenter::escape($info['nama_sekolah']) ?>
                </strong>
                <p style="margin:0;font-size:13px;color:#64748b;line-height:1.55;">
                    <?= KontakPanitiaPresenter::escape($info['alamat_jalan']) ?><br>
                    <?= KontakPanitiaPresenter::escape($info['kecamatan']) ?>
                </p>
            </div>

            <div style="padding:20px;border-radius:16px;background:#f8fafc;border:1px solid #e2ebf6;">
                <div style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:750;color:#2563eb;margin-bottom:6px;">
                    <i class="fas fa-headset"></i>
                    <span>LAYANAN PEMILIH</span>
                </div>
                <strong style="display:block;font-size:15.5px;color:#102b50;margin-bottom:4px;">
                    <?= KontakPanitiaPresenter::escape($info['layanan']) ?>
                </strong>
                <p style="margin:0;font-size:13px;color:#64748b;line-height:1.55;">
                    <?= KontakPanitiaPresenter::escape($info['jam_layanan']) ?>
                </p>
            </div>

            <div style="padding:20px;border-radius:16px;background:#f8fafc;border:1px solid #e2ebf6;">
                <div style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:750;color:#2563eb;margin-bottom:6px;">
                    <i class="fas fa-shield-alt"></i>
                    <span>PANDUAN KENDALA</span>
                </div>
                <strong style="display:block;font-size:15.5px;color:#102b50;margin-bottom:4px;">
                    Bantuan Akun &amp; Hak Pilih
                </strong>
                <p style="margin:0;font-size:13px;color:#64748b;line-height:1.55;">
                    <?= KontakPanitiaPresenter::escape($info['bantuan_akun']) ?>
                </p>
            </div>
        </div>

        <div style="border:1px solid #e2ebf6;border-radius:18px;overflow:hidden;background:#f8fafc;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:16px 20px;background:#ffffff;border-bottom:1px solid #e2ebf6;">
                <div>
                    <strong style="display:block;font-size:15px;color:#102b50;">Peta Lokasi Sekolah</strong>
                    <span style="font-size:12.5px;color:#64748b;">
                        <?= KontakPanitiaPresenter::escape($info['nama_sekolah']) ?> — <?= KontakPanitiaPresenter::escape($info['kecamatan']) ?>
                    </span>
                </div>
                <a href="<?= KontakPanitiaPresenter::escape($info['maps_link']) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   style="display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:10px;background:#eff6ff;color:#1d4ed8;font-size:13px;font-weight:750;text-decoration:none;">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Buka di Google Maps</span>
                </a>
            </div>

            <div style="width:100%;height:360px;background:#e2e8f0;">
                <iframe src="<?= KontakPanitiaPresenter::escape($info['maps_embed']) ?>"
                        title="Peta Lokasi <?= KontakPanitiaPresenter::escape($info['nama_sekolah']) ?>"
                        style="width:100%;height:100%;border:0;display:block;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
?>