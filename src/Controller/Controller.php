<?php

namespace App\Controller;

use App\Core\Auth;
use App\Model\Goods;

abstract class Controller
{
    protected function render(string $template, array $data = []): void
    {
        $data += ['show_categories' => true];
        $__template = $template;
        extract($data);
        require __DIR__ . '/../../templates/layout.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function notFound(string $message = '页面未找到'): void
    {
        http_response_code(404);
        $this->render('error', ['message' => $message, 'page_title' => '404']);
    }

    protected function findGoodsOr404(int $id): ?array
    {
        $goods = Goods::findById($id);
        if (!$goods) {
            $this->notFound('商品不存在');
            return null;
        }
        return $goods;
    }

    protected function requireCsrf(): bool
    {
        if (!Auth::validateCsrf($_POST[Auth::CSRF_FIELD] ?? '')) {
            http_response_code(403);
            $this->render('error', ['message' => 'CSRF 验证失败', 'page_title' => '错误']);
            return false;
        }
        return true;
    }

    protected function paramId(array $params): int
    {
        return (int) ($params['id'] ?? 0);
    }

    protected function uploadImage(?array $file): string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('文件上传失败');
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            throw new \RuntimeException('文件不是有效的图片');
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($info['mime'], $allowedMimes)) {
            throw new \RuntimeException('不支持的图片格式');
        }

        $ext = match ($info['mime']) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        };

        if (!is_dir(UPLOAD_DIR)) {
            @mkdir(UPLOAD_DIR, 0755, true);
        }

        $newName = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest = UPLOAD_DIR . $newName;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('文件保存失败');
        }

        return 'upload/' . $newName;
    }
}
