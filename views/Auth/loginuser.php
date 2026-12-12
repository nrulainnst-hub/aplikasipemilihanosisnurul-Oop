<?php
$title = 'Login Administrator';
require dirname(__DIR__) . '/component/header.php';

$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<style>
.login-page {
    --navy: #102b50;
    --blue: #2563eb;
    --cyan: #55c5e5;
    --muted: #64748b;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    min-height: 100vh;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 32px 20px;
    background: radial-gradient(circle at top left, #eef5ff, #dbeafe 60%, #e0e7ff);
}

.login-page * {
    box-sizing: border-box;
}

.login-card {
    width: 100%;
    max-width: 920px;
    min-height: 510px;
    display: grid;
    grid-template-columns: 0.92fr 1.08fr;
    background: #ffffff;
    border-radius: 28px 64px 28px 64px;
    overflow: hidden;
    box-shadow: 0 24px 55px rgba(16, 43, 80, 0.14);
}

/* BAGIAN KIRI (BRANDING) */
.login-brand {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 48px 42px;
    overflow: hidden;
    color: #ffffff;
    background: linear-gradient(145deg, #0d2342 0%, #174bbd 55%, #2563eb 100%);
}

.login-brand::before {
    content: "";
    position: absolute;
    width: 290px;
    height: 290px;
    right: -135px;
    top: -105px;
    border: 36px solid rgba(255, 255, 255, 0.07);
    border-radius: 50%;
}

.login-brand::after {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    left: -130px;
    bottom: -120px;
    border: 32px solid rgba(255, 255, 255, 0.07);
    border-radius: 50%;
}

.brand-content {
    position: relative;
    z-index: 1;
}

.brand-icon {
    width: 72px;
    height: 72px;
    display: grid;
    place-items: center;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #9de7ff;
    font-size: 32px;
    margin-bottom: 26px;
}

.brand-label {
    display: inline-block;
    color: #9de7ff;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.login-brand h2 {
    color: #ffffff;
    font-size: 30px;
    font-weight: 800;
    line-height: 1.25;
    margin: 0 0 16px;
}

.login-brand h2 span {
    color: #9de7ff;
}

.login-brand p {
    color: #dbeafe;
    font-size: 13.5px;
    line-height: 1.8;
    margin: 0;
    max-width: 330px;
}

.brand-note {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 34px;
    padding: 8px 14px;
    border-radius: 50px;
    background: rgba(255, 255, 255, 0.1);
    color: #e0f2fe;
    font-size: 11.5px;
    font-weight: 500;
}

.brand-note i {
    color: #7dd3fc;
}

/* BAGIAN KANAN (FORM) */
.login-form-area {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 48px 54px;
}

.form-heading {
    margin-bottom: 28px;
}

.form-heading span {
    color: var(--blue);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.form-heading h3 {
    color: var(--navy);
    font-size: 27px;
    font-weight: 800;
    margin: 8px 0 8px;
}

.form-heading p {
    color: var(--muted);
    font-size: 13.5px;
    margin: 0;
    line-height: 1.6;
}

.login-error {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    margin-bottom: 20px;
    border-radius: 10px;
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
    font-size: 13px;
    font-weight: 500;
}

.login-group {
    margin-bottom: 20px;
}

.login-group label {
    display: block;
    color: var(--navy);
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.login-input {
    display: flex;
    align-items: center;
    height: 48px;
    border: 1.5px solid #dbe4f0;
    border-radius: 12px;
    background: #f8fafc;
    transition: all 0.2s ease;
}

.login-input:focus-within {
    border-color: var(--blue);
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    background: #ffffff;
}

.login-input > i {
    width: 46px;
    text-align: center;
    color: var(--blue);
    font-size: 15px;
    flex-shrink: 0;
}

.login-input input {
    width: 100%;
    height: 100%;
    border: 0;
    outline: 0;
    background: transparent;
    color: var(--navy);
    padding: 0 12px 0 0;
    font-family: inherit;
    font-size: 13.5px;
}

.login-input input::placeholder {
    color: #94a3b8;
}

.toggle-password {
    background: none;
    border: 0;
    color: #94a3b8;
    padding: 0 14px;
    height: 100%;
    cursor: pointer;
    display: flex;
    align-items: center;
    transition: color 0.2s;
}

.toggle-password:hover {
    color: var(--blue);
}

.login-button {
    width: 100%;
    height: 49px;
    margin-top: 6px;
    border: 0;
    border-radius: 12px;
    background: linear-gradient(120deg, #3478f6, #174bbd);
    color: #ffffff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 10px 22px rgba(37, 99, 235, 0.25);
    transition: all 0.25s ease;
}

.login-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 26px rgba(37, 99, 235, 0.35);
    background: linear-gradient(120deg, #2563eb, #102b50);
}

.login-button:active {
    transform: translateY(0);
}

.login-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 24px 0 18px;
}

.login-back {
    text-align: center;
}

.login-back a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--blue);
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    transition: color 0.2s;
}

.login-back a:hover {
    color: var(--navy);
}

.login-copyright {
    text-align: center;
    margin-top: 22px;
    color: #94a3b8;
    font-size: 11px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .login-page {
        padding: 24px 16px;
    }
    .login-card {
        max-width: 460px;
        grid-template-columns: 1fr;
        border-radius: 24px;
    }
    .login-brand {
        padding: 32px 28px;
    }
    .brand-icon {
        width: 58px;
        height: 58px;
        font-size: 26px;
        margin-bottom: 18px;
    }
    .login-brand h2 {
        font-size: 24px;
    }
    .login-brand p {
        font-size: 12.5px;
    }
    .brand-note {
        margin-top: 20px;
    }
    .login-form-area {
        padding: 34px 28px;
    }
    .form-heading {
        margin-bottom: 22px;
    }
    .form-heading h3 {
        font-size: 23px;
    }
}

@media (max-width: 400px) {
    .login-brand {
        padding: 28px 22px;
    }
    .login-form-area {
        padding: 28px 20px;
    }
}
</style>

<div class="login-page">
    <div class="login-card">

        <!-- BAGIAN KIRI -->
        <div class="login-brand">
            <div class="brand-content">
                <div class="brand-icon">
                    <i class="fas fa-vote-yea"></i>
                </div>

                <span class="brand-label">PORTAL PEMILIHAN DIGITAL OSIS</span>

                <h2>E-Voting<br><span>OSIS Nurul</span></h2>

                <p>
                    Sistem pemilihan Ketua dan Wakil Ketua OSIS
                    secara digital untuk mewujudkan pemilihan
                    yang mudah, tertib, dan transparan.
                </p>

                <div class="brand-note">
                    <i class="fas fa-shield-alt"></i>
                    <span>Akses khusus Administrator &amp; Petugas</span>
                </div>
            </div>
        </div>

        <!-- BAGIAN KANAN -->
        <div class="login-form-area">
            <div class="form-heading">
                <span>SELAMAT DATANG</span>
                <h3>Login Administrator</h3>
                <p>Masukkan username dan password untuk masuk ke halaman pengelolaan.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="login-error" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= $escape($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="index.php?halaman=loginuser" method="POST">
                <div class="login-group">
                    <label for="username">Username</label>
                    <div class="login-input">
                        <i class="fas fa-user"></i>
                        <input type="text"
                               id="username"
                               name="username"
                               placeholder="Masukkan username"
                               autocomplete="username"
                               value="<?= isset($_POST['username']) ? $escape($_POST['username']) : '' ?>"
                               required>
                    </div>
                </div>

                <div class="login-group">
                    <label for="password">Password</label>
                    <div class="login-input">
                        <i class="fas fa-lock"></i>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login ke Dashboard</span>
                </button>
            </form>

            <div class="login-divider"></div>

            <div class="login-back">
                <a href="index.php?halaman=beranda">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <div class="login-copyright">
                &copy; <?= date('Y') ?> E-Voting OSIS Nurul. All rights reserved.
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }
});
</script>