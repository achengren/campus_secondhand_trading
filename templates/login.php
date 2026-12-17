<div class="login-register-container">
    <div class="lr-box">
        <h3>登录</h3>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= h($error) ?></div>
        <?php endif; ?>
        <form method="post" action="/user/login">
            <input type="hidden" name="<?= \App\Core\Auth::CSRF_FIELD ?>" value="<?= \App\Core\Auth::csrfToken() ?>">
            <div class="mb-3">
                <label>学号</label>
                <input type="text" name="student_id" class="form-control" required value="<?= h($_POST['student_id'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>密码</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">登录</button>
        </form>
        <p class="mt-3 text-center">还没有账号？<a href="/user/register">立即注册</a></p>
    </div>
</div>
