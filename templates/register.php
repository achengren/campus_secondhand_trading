<div class="login-register-container">
    <div class="lr-box">
        <h3>注册</h3>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= h($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= h($success) ?></div>
        <?php endif; ?>
        <form method="post" action="/user/register">
            <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
            <div class="mb-3">
                <label>用户名</label>
                <input type="text" name="name" class="form-control" required maxlength="50" value="<?= h($_POST['name'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>学号</label>
                <input type="text" name="student_id" class="form-control" required maxlength="20" value="<?= h($_POST['student_id'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>手机号</label>
                <input type="text" name="phone" class="form-control" required maxlength="20" value="<?= h($_POST['phone'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>密码</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>确认密码</label>
                <input type="password" name="password_confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">注册</button>
        </form>
        <p class="mt-3 text-center">已有账号？<a href="/user/login">立即登录</a></p>
    </div>
</div>
