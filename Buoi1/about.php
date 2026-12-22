<?php
declare(strict_types=1);

// Thông tin cá nhân (Bạn có thể chỉnh sửa trực tiếp tại đây)
$profile = [
    'name'        => 'Nguyễn Đình Đức',
    'role'        => 'Sinh viên Công nghệ thông tin ',
    'major'       => 'Công nghệ thông tin',
    'university'  => 'Trường Đại học Thủ đô Hà Nội',
    'bio'         => 'Đam mê phát triển ứng dụng Web, thiết kế và quản trị cơ sở dữ liệu cũng như xây dựng các hệ thống phần mềm quản lý thực tế.',
    'email'       => 'nduc25122007@gmail.com',
    'github'      => 'https://github.com/nduc25122007-sys',
];

// Danh sách kỹ năng
$skills = [
    'Ngôn ngữ'      => ['PHP', 'Java', 'JavaScript', 'SQL', 'HTML', 'C++'],
    'Cơ sở dữ liệu' => ['MySQL', 'SQL Server'],
    'Công cụ'       => ['Git', 'GitHub', 'VS Code', 'XAMPP / Laragon'],
];

// Danh sách dự án đã thực hiện
$projects = [
    [
        'title'       => 'Hệ quản trị cơ sở dữ liệu quản lý nhân viên',
        'description' => 'Thiết kế và triển khai cơ sở dữ liệu quan hệ phục vụ quản lý hồ sơ nhân sự, phòng ban, chấm công và tính lương.',
        'highlights'  => 'ERD, chuẩn hóa dữ liệu, Stored Procedures, Triggers, Views và phân quyền.',
        'tech'        => ['SQL Server', 'MySQL', 'Database Design'],
        'link'        => '#',
    ],
    [
        'title'       => 'Thiết kế Web bán đồ công nghệ',
        'description' => 'Xây dựng giao diện website thương mại điện tử chuyên kinh doanh thiết bị và phụ kiện công nghệ.',
        'highlights'  => 'Danh mục sản phẩm, bộ lọc tìm kiếm, chi tiết cấu hình, giỏ hàng, giao diện Responsive.',
        'tech'        => ['HTML5', 'CSS3', 'JavaScript'],
        'link'        => '#',
    ],
    [
        'title'       => 'Hệ thống quản lý sự kiện',
        'description' => 'Ứng dụng hỗ trợ quản lý quy trình tổ chức sự kiện, theo dõi thông tin vé và danh sách người tham dự.',
        'highlights'  => 'Quản lý CRUD sự kiện & vé, phân quyền người dùng, thống kê và xuất báo cáo.',
        'tech'        => ['Java', 'SQL Server', 'JDBC'],
        'link'        => '#',
    ],
    [
        'title'       => 'Lập trình Web hệ thống quản lý sự kiện / câu lạc bộ sinh viên',
        'description' => 'Nền tảng web hỗ trợ điều hành hoạt động câu lạc bộ sinh viên và tổ chức sự kiện nội bộ.',
        'highlights'  => 'Quản lý thành viên, ban chuyên môn, đăng ký tham gia trực tuyến và điểm danh.',
        'tech'        => ['PHP', 'MySQL', 'HTML/CSS/JS'],
        'link'        => '#',
    ],
];

/**
 * Hàm hỗ trợ escape chuỗi tránh lỗi XSS khi xuất ra HTML
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($profile['name']) ?> - Portfolio</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --text: #f8fafc;
            --muted: #94a3b8;
            --accent: #38bdf8;
            --border: #334155;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            padding: 2rem 1rem;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
        }
        header {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        header h1 {
            font-size: 1.85rem;
            color: var(--accent);
            margin-bottom: 0.35rem;
        }
        .subtitle {
            color: var(--muted);
            font-weight: 500;
            margin-bottom: 1rem;
        }
        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            color: #cbd5e1;
        }
        section {
            margin-bottom: 2rem;
        }
        h2 {
            font-size: 1.35rem;
            margin-bottom: 1rem;
            border-left: 4px solid var(--accent);
            padding-left: 0.75rem;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.35rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card h3 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #e2e8f0;
        }
        .card p {
            font-size: 0.95rem;
            color: var(--muted);
            margin-bottom: 0.75rem;
        }
        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.5rem;
        }
        .tag {
            background: rgba(56, 189, 248, 0.12);
            color: var(--accent);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.8rem;
        }
        .links a {
            color: var(--accent);
            text-decoration: none;
            margin-right: 1rem;
            font-weight: 500;
        }
        .links a:hover { text-decoration: underline; }
        footer {
            text-align: center;
            color: var(--muted);
            font-size: 0.875rem;
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><?= e($profile['name']) ?></h1>
            <div class="subtitle"><?= e($profile['role']) ?></div>
            <div class="meta">
                <span>🎓 Ngành: <strong><?= e($profile['major']) ?></strong></span>
                <span>🏫 Trường: <strong><?= e($profile['university']) ?></strong></span>
            </div>
            <p><?= e($profile['bio']) ?></p>
            <div class="links" style="margin-top: 1rem;">
                <a href="mailto:<?= e($profile['email']) ?>">📧 <?= e($profile['email']) ?></a>
                <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer">💻 GitHub</a>
            </div>
        </header>

        <section>
            <h2>Kỹ năng & Công nghệ</h2>
            <div class="grid">
                <?php foreach ($skills as $category => $items): ?>
                    <div class="card">
                        <h3><?= e($category) ?></h3>
                        <div class="tags">
                            <?php foreach ($items as $skill): ?>
                                <span class="tag"><?= e($skill) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2>Dự án tiêu biểu</h2>
            <div class="grid">
                <?php foreach ($projects as $project): ?>
                    <article class="card">
                        <div>
                            <h3><?= e($project['title']) ?></h3>
                            <p><?= e($project['description']) ?></p>
                            <p><strong>Điểm nhấn:</strong> <?= e($project['highlights']) ?></p>
                        </div>
                        <div>
                            <div class="tags">
                                <?php foreach ($project['tech'] as $tech): ?>
                                    <span class="tag"><?= e($tech) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <footer>
            &copy; <?= date('Y') ?> <?= e($profile['name']) ?>. Xây dựng bằng PHP.
        </footer>
    </div>
</body>
</html>