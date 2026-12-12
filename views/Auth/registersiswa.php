<?php
declare(strict_types=1);

final class RegisterSiswaPathResolver
{
    private string $projectRoot;

    public function __construct(string $projectRoot)
    {
        $this->projectRoot = rtrim($projectRoot, '/\\');
    }

    /**
     * @param array<int, string> $relativeCandidates
     */
    public function resolve(array $relativeCandidates): ?string
    {
        foreach ($relativeCandidates as $rel) {
            $fullPath = $this->projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($rel, '/\\'));
            if (is_file($fullPath)) {
                return $fullPath;
            }
        }

        return null;
    }
}

final class RegisterSiswaPresenter
{
    public static function escape($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function oldInput(string $key): string
    {
        return isset($_POST[$key]) ? self::escape(trim((string) $_POST[$key])) : '';
    }
}

$title        = 'Registrasi Siswa';
$pathResolver = new RegisterSiswaPathResolver(dirname(__DIR__, 2));

$headerPath = $pathResolver->resolve([
    'views/component/header.php',
    'views/components/header.php',
    'component/header.php',
    'components/header.php',
]);

if ($headerPath === null) {
    throw new RuntimeException('File header.php tidak ditemukan pada direktori komponen.');
}

require $headerPath;
?>

<style>
.auth-home-page {
    --home-navy: #0e2447;
    --home-blue: #2563eb;
    --home-blue-hover: #1d4ed8;
    --home-blue-soft: #e6efff;
    --home-border: #d7e5fb;
    --home-muted: #5b6b84;
    font-family: inherit;
    min-height: calc(100vh - 70px);
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 36px 20px;
    background: linear-gradient(180deg, #f8fbff 0%, #edf4ff 100%);
}

.auth-home-page * {
    box-sizing: border-box;
}

.auth-home-card {
    width: 100%;
    max-width: 960px;
    min-height: 520px;
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    background: #ffffff;
    border: 1px solid var(--home-border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 16px 38px rgba(14, 36, 71, 0.07);
}

.auth-home-side {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 44px 36px;
    color: #ffffff;
    background: linear-gradient(155deg, #2563eb 0%, #1d4ed8 55%, #0e2447 140%);
    overflow: hidden;
}

.auth-home-side::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -80px;
    bottom: -80px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}

.auth-home-content {
    position: relative;
    z-index: 1;
}

.auth-home-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    margin-bottom: 20px;
}

.auth-home-icon {
    width: 60px;
    height: 60px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: #ffffff;
    color: var(--home-blue);
    font-size: 26px;
    margin-bottom: 18px;
    box-shadow: 0 8px 20px rgba(14, 36, 71, 0.16);
}

.auth-home-side h2 {
    color: #ffffff;
    font-size: 28px;
    font-weight: 800;
    line-height: 1.22;
    margin: 0 0 12px;
}

.auth-home-side h2 span {
    color: #bfdbfe;
}

.auth-home-side p {
    color: #e6f0ff;
    font-size: 14px;
    line-height: 1.65;
    margin: 0;
}

.auth-home-form {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 36px 44px;
    background: #ffffff;
}

.auth-home-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--home-blue-soft);
    color: var(--home-blue);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 10px;
    width: fit-content;
}

.auth-home-form h3 {
    color: var(--home-navy);
    font-size: 26px;
    font-weight: 800;
    margin: 0 0 6px;
}

.auth-home-sub {
    color: var(--home-muted);
    font-size: 13.5px;
    margin: 0 0 18px;
    line-height: 1.55;
}

.auth-home-error {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px 14px;
    margin-bottom: 16px;
    border-radius: 10px;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
    font-size: 13px;
}

.auth-home-success {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 11px 14px;
    margin-bottom: 16px;
    border-radius: 10px;
    background: #ecfdf3;
    border: 1px solid #abefc6;
    color: #067647;
    font-size: 13px;
}

.auth-home-success a {
    color: #065f46;
    font-weight: 700;
    text-decoration: underline;
}

.auth-home-group {
    margin-bottom: 14px;
}

.auth-home-group label {
    display: block;
    color: var(--home-navy);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 6px;
}

.auth-home-input {
    display: flex;
    align-items: center;
    height: 44px;
    border: 1.5px solid var(--home-border);
    border-radius: 10px;
    background: #f8fbff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

.auth-home-input:focus-within {
    border-color: var(--home-blue);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    background: #ffffff;
}

.auth-home-input i {
    width: 42px;
    text-align: center;
    color: var(--home-blue);
    font-size: 14px;
}

.auth-home-input input {
    width: 100%;
    height: 100%;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--home-navy);
    padding: 0 14px 0 0;
    font-family: inherit;
    font-size: 13.5px;
}

.auth-home-hint {
    display: block;
    margin-top: 5px;
    color: var(--home-muted);
    font-size: 12px;
    line-height: 1.4;
}

.auth-home-btn {
    width: 100%;
    height: 46px;
    margin-top: 6px;
    border: 0;
    border-radius: 10px;
    background: var(--home-blue);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 8px 18px rgba(37, 99, 235, 0.22);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.auth-home-btn:hover {
    background: var(--home-blue-hover);
    transform: translateY(-1px);
}

.auth-alt-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 16px;
}

.auth-alt-box {
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid var(--home-border);
    background: #f8fbff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 8px;
}

.auth-alt-label {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: var(--home-muted);
}

.auth-alt-desc {
    font-size: 12px;
    line-height: 1.45;
    color: var(--home-navy);
    margin: 0;
}

.auth-alt-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--home-blue);
    text-decoration: none;
}

.auth-alt-link:hover {
    color: var(--home-blue-hover);
    text-decoration: underline;
}

.auth-home-divider {
    height: 1px;
    background: #e6eefb;
    margin: 16px 0 12px;
}

.auth-home-back {
    text-align: center;
}

.auth-home-back a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--home-navy);
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
}

.auth-home-back a:hover {
    color: var(--home-blue);
}

@media (max-width: 768px) {
    .auth-home-card {
        max-width: 450px;
        grid-template-columns: 1fr;
    }
    .auth-home-side,
    .auth-home-form {
        padding: 30px 24px;
    }
    .auth-alt-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="auth-home-page">
    <div class="auth-home-card">
        <div class="auth-home-side">
            <div class="auth-home-content">
                <div class="auth-home-badge">
                    <i class="fas fa-bolt"></i>
                    <span>Pemilihan OSIS Digital</span>
                </div>
                <div class="auth-home-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h2>Daftar Akun Siswa,<br><span>E-Voting OSIS Nurul</span></h2>
                <p>
                    Buat akun pemilih dan lengkapi biodata siswa untuk mengikuti pemilihan Ketua dan Wakil
                    Ketua OSIS secara tertib, jujur, dan transparan.
                </p>
            </div>
        </div>

        <div class="auth-home-form">
            <div class="auth-home-pill">
                <i class="fas fa-id-card"></i>
                <span>Portal Pemilih Siswa</span>
            </div>
            <h3>Registrasi Siswa</h3>
            <p class="auth-home-sub">
                Lengkapi biodata di bawah ini untuk membuat akun siswa sebelum masuk menggunakan NISN.
            </p>

            <?php if (!empty($error)): ?>
                <div class="auth-home-error" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= RegisterSiswaPresenter::escape($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="auth-home-success" role="status">
                    <i class="fas fa-check-circle"></i>
                    <span><?= RegisterSiswaPresenter::escape($success) ?></span>
                    <a href="index.php?halaman=loginsiswa">Login sekarang</a>
                </div>
            <?php endif; ?>

            <form action="index.php?halaman=registersiswa" method="POST">
                <div class="auth-home-group">
                    <label for="namasiswa">Nama Lengkap</label>
                    <div class="auth-home-input">
                        <i class="fas fa-user"></i>
                        <input type="text"
                               id="namasiswa"
                               name="namasiswa"
                               placeholder="Masukkan nama lengkap siswa"
                               value="<?= RegisterSiswaPresenter::oldInput('namasiswa') ?>"
                               required>
                    </div>
                </div>

                <div class="auth-home-group">
                    <label for="nisn">Nomor Induk Siswa Nasional (NISN)</label>
                    <div class="auth-home-input">
                        <i class="fas fa-id-card"></i>
                        <input type="text"
                               id="nisn"
                               name="nisn"
                               maxlength="10"
                               pattern="[0-9]{10}"
                               inputmode="numeric"
                               placeholder="Masukkan 10 digit angka NISN"
                               value="<?= RegisterSiswaPresenter::oldInput('nisn') ?>"
                               required>
                    </div>
                    <span class="auth-home-hint">Gunakan 10 digit NISN yang akan dipakai saat Login Siswa.</span>
                </div>

                <div class="auth-home-group">
                    <label for="kelas">Kelas</label>
                    <div class="auth-home-input">
                        <i class="fas fa-school"></i>
                        <input type="text"
                               id="kelas"
                               name="kelas"
                               placeholder="Contoh: XI-RPL 2"
                               value="<?= RegisterSiswaPresenter::oldInput('kelas') ?>"
                               required>
                    </div>
                </div>

                <button type="submit" class="auth-home-btn">
                    <i class="fas fa-user-plus"></i>
                    <span>Daftar Sekarang</span>
                </button>
            </form>

            <div class="auth-alt-grid">
                <div class="auth-alt-box">
                    <div>
                        <div class="auth-alt-label">Sudah Punya Akun Siswa?</div>
                        <p class="auth-alt-desc">Masuk ke bilik suara menggunakan NISN terdaftar.</p>
                    </div>
                    <a href="index.php?halaman=loginsiswa" class="auth-alt-link">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login Siswa</span>
                    </a>
                </div>

                <div class="auth-alt-box">
                    <div>
                        <div class="auth-alt-label">Akses Dewan Guru</div>
                        <p class="auth-alt-desc">Masuk menggunakan akun guru yang sudah terdaftar.</p>
                    </div>
                    <a href="index.php?halaman=loginguru" class="auth-alt-link">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Login Guru</span>
                    </a>
                </div>
            </div>

            <div class="auth-home-divider"></div>

            <div class="auth-home-back">
                <a href="index.php?halaman=beranda">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php
$footerJsPath = $pathResolver->resolve([
    'views/component/footerjs.php',
    'views/components/footerjs.php',
    'component/footerjs.php',
    'components/footerjs.php',
]);

if ($footerJsPath !== null) {
    require $footerJsPath;
}
?>