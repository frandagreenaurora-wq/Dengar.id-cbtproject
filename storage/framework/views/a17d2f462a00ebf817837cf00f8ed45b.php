<?php $__env->startSection('title', 'Login - dengar.id'); ?>

<?php $__env->startPush('styles'); ?>
<style>

:root {
    --navy: #394B6A;
    --bg: #EAF1FC;
    --blue: #829BCB;
    --border: #C9D8F5;
    --soft-blue: #AABCEB;
    --card: #FFFFFF;
    --muted: #8291A8;
    --danger: #E16B73;
    --lime: #394B6A;
}

.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: var(--bg);
    position: relative;
}

.login-logo {
    position: absolute;
    top: 24px;
    left: 28px;
    font: 700 26px 'Poppins', sans-serif;
    letter-spacing: -.5px;
    line-height: 1;
}

.login-logo .dark { color: #1e3a8a; }
.login-logo .light { color: #3b82f6; }

.auth-card {
    width: 513px;
    max-width: 100%;
    min-height: 633px;
    background: var(--card);
    border-radius: 40px;
    padding: 72px 53px 40px;
    box-shadow: 0 12px 40px rgba(57, 75, 106, 0.07);
}

label.field-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--navy);
}

.field {
    margin-top: 22px;
}

.control {
    position: relative;
    margin-top: 18px;
}

.control input {
    width: 100%;
    height: 48px;
    padding: 0 16px;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: #FFFFFF;
    font: 400 13px 'Poppins', sans-serif;
    color: var(--navy);
    outline: none;
    transition: border-color .15s, box-shadow .15s;
}

.control input::placeholder {
    color: #A3AEBF;
}

.control input:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(130, 155, 203, .18);
}

.control.has-icon input {
    padding-right: 48px;
}

.toggle {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    width: 32px;
    height: 32px;
    border: 0;
    background: none;
    cursor: pointer;
    display: grid;
    place-items: center;
    border-radius: 8px;
}

.toggle:focus-visible {
    outline: 2px solid var(--blue);
}

.remember {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
    font-size: 11px;
    color: var(--muted);
    cursor: pointer;
}

.remember input {
    appearance: none;
    width: 16px;
    height: 16px;
    border: 1px solid var(--border);
    border-radius: 4px;
    background: #FFFFFF;
    cursor: pointer;
    display: grid;
    place-items: center;
}

.remember input:checked {
    background: var(--blue);
    border-color: var(--blue);
}

.remember input:checked::after {
    content: '';
    width: 8px;
    height: 4px;
    border: 2px solid #FFFFFF;
    border-top: 0;
    border-right: 0;
    transform: rotate(-45deg) translate(1px, -1px);
}

.alert {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 12px 0 0 -3px;
    color: var(--danger);
    font-size: 11px;
    line-height: 1.5;
}

.alert svg {
    flex: none;
}

.alert p {
    max-width: 280px;
}

.btn {
    width: 100%;
    height: 44px;
    margin-top: 20px;
    border: 0;
    border-radius: 10px;
    background: var(--navy);
    color: #FFFFFF;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font: 600 13px 'Poppins', sans-serif;
    transition: background .2s, transform .2s;
}

.btn:hover {
    background: var(--blue);
}

.btn:focus-visible {
    outline: 2px solid var(--navy);
    outline-offset: 2px;
}

.help {
    text-align: center;
    font-size: 11px;
    color: var(--muted);
    margin-top: 10px;
}

@media (max-width: 560px) {
    .auth-card {
        padding: 56px 28px 32px;
        border-radius: 32px;
        min-height: 0;
    }
}

</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="login-page">
    <div class="login-logo">
        <span class="dark">dengar</span><span class="light">.id</span>
    </div>
    <main class="auth-card">
        <h1>Welcome back</h1>
        <p class="subtitle">Masuk menggunakan akun sekolahmu untuk melanjutkan.</p>

        <form method="POST" action="<?php echo e(route('login.store')); ?>" novalidate>
            <?php echo csrf_field(); ?>

            <div class="field" style="margin-top:32px">
                <label class="field-label" for="email">Email</label>
                <div class="control">
                    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="Masukkan email" autocomplete="email" required>
                </div>
            </div>

            <div class="field">
                <label class="field-label" for="password"><?php echo e($errors->any() ? 'Password' : 'Kata Sandi'); ?></label>
                <div class="control has-icon">
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" class="toggle" id="togglePassword" aria-label="Tampilkan atau sembunyikan kata sandi">
                        <svg id="eyeIcon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3E5266" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9.9 4.2A10 10 0 0 1 12 4c6 0 10 8 10 8a17 17 0 0 1-2.2 3.1M6.6 6.6A16.5 16.5 0 0 0 2 12s4 8 10 8a9.7 9.7 0 0 0 5.4-1.6"/>
                            <path d="M14.1 14.1a3 3 0 0 1-4.2-4.2"/><path d="M2 2l20 20"/>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                Remember this account
            </label>

            <?php if($errors->any()): ?>
                <div class="alert" role="alert">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 3 1.5 21h21L12 3z" fill="#FF5B5B" stroke="#FF5B5B" stroke-width="2" stroke-linejoin="round"/><path d="M12 10v5" stroke="#fff" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="18" r="1.1" fill="#fff"/></svg>
                    <p>Akun tidak ditemukan. Periksa kembali&nbsp; email dan password!</p>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                Login
            </button>

            <?php if($errors->any()): ?>
                <p class="help">Untuk bantuan? Hubungi Admin.</p>
            <?php endif; ?>
        </form>
    </main>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const pw = document.getElementById('password');
    const slash = document.getElementById('eyeIcon').lastElementChild;
    document.getElementById('togglePassword').addEventListener('click', () => {
        const show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        slash.style.display = show ? 'none' : '';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dengar-id\resources\views/auth/login.blade.php ENDPATH**/ ?>