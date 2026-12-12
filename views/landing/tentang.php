<?php
declare(strict_types=1);

$pageTitle = 'Tentang Aplikasi';
require __DIR__ . '/../component/header.php';
require __DIR__ . '/../component/landing/navbar.php';
?>

<section style="max-width:960px;margin:44px auto 70px;padding:0 22px;">
    <div style="background:#fff;border:1px solid #e2ebf6;border-radius:22px;padding:36px;box-shadow:0 12px 30px rgba(16,43,80,.06);">
        <div style="font-size:11.5px;font-weight:850;letter-spacing:2.5px;color:#2563eb;">TENTANG SISTEM</div>
        <h1 style="margin:10px 0 16px;font-size:32px;font-weight:850;color:#102b50;">E-Voting OSIS Nurul</h1>
        <p style="color:#475569;font-size:15px;line-height:1.8;">
            Aplikasi pemilihan ketua dan wakil ketua OSIS berbasis web yang dirancang untuk mempermudah proses pemungutan suara secara digital, transparan, dan terstruktur bagi warga sekolah.
        </p>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-top:26px;">
            <div style="padding:20px;border-radius:16px;background:#f8fafc;border:1px solid #e2ebf6;">
                <strong style="display:block;font-size:15px;margin-bottom:6px;color:#102b50;"><i class="fas fa-user-check" style="color:#2563eb;margin-right:6px;"></i> Satu Hak Suara</strong>
                <span style="font-size:13px;color:#64748b;">Setiap pemilih terdaftar hanya dapat menyalurkan suara satu kali.</span>
            </div>
            <div style="padding:20px;border-radius:16px;background:#f8fafc;border:1px solid #e2ebf6;">
                <strong style="display:block;font-size:15px;margin-bottom:6px;color:#102b50;"><i class="fas fa-bolt" style="color:#2563eb;margin-right:6px;"></i> Cepat & Terdata</strong>
                <span style="font-size:13px;color:#64748b;">Perolehan suara tercatat rapi ke basis data untuk rekapitulasi.</span>
            </div>
            <div style="padding:20px;border-radius:16px;background:#f8fafc;border:1px solid #e2ebf6;">
                <strong style="display:block;font-size:15px;margin-bottom:6px;color:#102b50;"><i class="fas fa-shield-halved" style="color:#2563eb;margin-right:6px;"></i> Tertib & Terarah</strong>
                <span style="font-size:13px;color:#64748b;">Memisahkan akses admin/petugas dan pemilih siswa/guru.</span>
            </div>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/../component/landing/footer.php';
require __DIR__ . '/../component/footerjs.php';
?>
