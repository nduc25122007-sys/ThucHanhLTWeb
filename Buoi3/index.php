<?php
// Danh sách chủ đề hợp lệ (whitelist để chống sửa giá trị qua DevTools/Postman)
$topics = [
    'Hỗ trợ kỹ thuật',
    'Đăng ký sự kiện',
    'Góp ý hệ thống',
    'Khác',
];

$data = [
    'name' => '',
    'email' => '',
    'topic' => '',
    'content' => '',
];

$errors = [];
$submitted = [];
$successMessage = '';
$uploadedFileName = '';
$uploadedFilePath = '';

// Hàm mã hóa đầu ra HTML chống XSS
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Đọc và chuẩn hóa (Sanitization) dữ liệu đầu vào
    $data['name'] = trim($_POST['name'] ?? '');
    $data['email'] = strtolower(trim($_POST['email'] ?? ''));
    $data['topic'] = trim($_POST['topic'] ?? '');
    $data['content'] = trim($_POST['content'] ?? '');

    // 2. Kiểm tra dữ liệu văn bản (Validation phía server)
    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Vui lòng nhập email.';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    if (!in_array($data['topic'], $topics, true)) {
        $errors['topic'] = 'Vui lòng chọn chủ đề hợp lệ.';
    }

    $contentLength = mb_strlen($data['content'], 'UTF-8');
    if ($data['content'] === '') {
        $errors['content'] = 'Vui lòng nhập nội dung liên hệ.';
    } elseif ($contentLength < 10 || $contentLength > 500) {
        $errors['content'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }

    // 3. Kiểm tra Upload ảnh đại diện (3 kiểm tra bắt buộc)
    $safeExt = '';
    $avatarTmpPath = '';

    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['avatar'] = 'Vui lòng chọn ảnh đại diện.';
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $errors['avatar'] = 'Tải file lên thất bại (mã lỗi: ' . $_FILES['avatar']['error'] . ').';
    } else {
        $file = $_FILES['avatar'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        // Kiểm tra 1: Kích thước file tối đa
        if ($file['size'] > $maxSize) {
            $errors['avatar'] = 'Ảnh đại diện không được vượt quá 2MB.';
        }
        // Kiểm tra 2: Định dạng ảnh cho phép (đuôi file + MIME type thật)
        elseif (
            !is_uploaded_file($file['tmp_name']) ||
            !in_array($ext, $allowedExtensions, true) ||
            !is_string($mimeType) ||
            !array_key_exists($mimeType, $allowedMimeTypes)
        ) {
            $errors['avatar'] = 'Chỉ chấp nhận file ảnh hợp lệ (JPG, JPEG, PNG, WEBP).';
        } else {
            $safeExt = $allowedMimeTypes[$mimeType];
            $avatarTmpPath = $file['tmp_name'];
        }
    }

    // Kiểm tra 3: Đổi tên file mới an toàn và chỉ lưu khi toàn bộ form hợp lệ
    if (!$errors) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newFileName = 'avatar_' . bin2hex(random_bytes(8)) . '.' . $safeExt;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($avatarTmpPath, $destination)) {
            $uploadedFileName = $newFileName;
            $uploadedFilePath = 'uploads/' . $newFileName;
            $submitted = $data;
            $successMessage = 'Gửi liên hệ thành công!';
            // Xóa dữ liệu form sau khi gửi thành công
            $data = [
                'name' => '',
                'email' => '',
                'topic' => '',
                'content' => '',
            ];
        } else {
            $errors['avatar'] = 'Không thể lưu file ảnh lên máy chủ.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
</head>
<body>
    <h1>Liên hệ</h1>
    <p>Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <?php if ($successMessage !== ''): ?>
        <fieldset>
            <legend><strong><?= e($successMessage) ?></strong></legend>
            <p><strong>Họ tên:</strong> <?= e($submitted['name']) ?></p>
            <p><strong>Email:</strong> <?= e($submitted['email']) ?></p>
            <p><strong>Chủ đề:</strong> <?= e($submitted['topic']) ?></p>
            <p><strong>Nội dung:</strong><br><?= nl2br(e($submitted['content'])) ?></p>
            <p><strong>Tên file ảnh đã lưu:</strong> <?= e($uploadedFileName) ?></p>
            <p><img src="<?= e($uploadedFilePath) ?>" alt="Ảnh đại diện đã tải lên" width="150"></p>
        </fieldset>
        <br>
    <?php endif; ?>

    <!-- novalidate giúp kiểm thử trực tiếp validation phía PHP trên trình duyệt -->
    <form method="post" action="" enctype="multipart/form-data" novalidate>
        <p>
            <label for="name"><strong>Họ tên</strong></label><br>
            <input type="text" id="name" name="name" value="<?= e($data['name']) ?>" placeholder="Ví dụ: Lê Văn Hào" size="40" required>
            <?php if (isset($errors['name'])): ?>
                <br><small><strong>Lỗi:</strong> <?= e($errors['name']) ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="email"><strong>Email</strong></label><br>
            <input type="email" id="email" name="email" value="<?= e($data['email']) ?>" placeholder="haovanle@edu.vn" size="40" required>
            <?php if (isset($errors['email'])): ?>
                <br><small><strong>Lỗi:</strong> <?= e($errors['email']) ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="topic"><strong>Chủ đề</strong></label><br>
            <select id="topic" name="topic" required>
                <option value="">-- Chọn chủ đề --</option>
                <?php foreach ($topics as $topic): ?>
                    <option value="<?= e($topic) ?>" <?= $data['topic'] === $topic ? 'selected' : '' ?>>
                        <?= e($topic) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['topic'])): ?>
                <br><small><strong>Lỗi:</strong> <?= e($errors['topic']) ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="content"><strong>Nội dung</strong></label><br>
            <textarea id="content" name="content" rows="5" cols="42" placeholder="Nhập nội dung liên hệ..." required><?= e($data['content']) ?></textarea>
            <?php if (isset($errors['content'])): ?>
                <br><small><strong>Lỗi:</strong> <?= e($errors['content']) ?></small>
            <?php endif; ?>
        </p>

        <p>
            <label for="avatar"><strong>Ảnh đại diện</strong> (JPG, JPEG, PNG, WEBP — tối đa 2MB)</label><br>
            <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp" required>
            <?php if (isset($errors['avatar'])): ?>
                <br><small><strong>Lỗi:</strong> <?= e($errors['avatar']) ?></small>
            <?php endif; ?>
        </p>

        <p>
            <button type="submit">Gửi liên hệ</button>
        </p>
    </form>
</body>
</html>
