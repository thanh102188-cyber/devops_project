# Thanh Thanh Monorepo

Repo dùng chung cho backend Laravel, frontend Vue và tài nguyên vận hành của dự án.

## Cấu trúc

```text
.
├── devops_be/       # Backend Laravel
├── devops_fe/       # Frontend Vue + TypeScript + Vite
├── docs/            # Tài liệu kiến trúc, API và quy trình
├── infrastructure/  # Docker, CI/CD và cấu hình triển khai
└── scripts/         # Script hỗ trợ phát triển và vận hành
```

## Yêu cầu

- PHP và Composer theo phiên bản được khai báo trong `devops_be/composer.json`
- Node.js và pnpm cho frontend
- Cơ sở dữ liệu tương thích với cấu hình Laravel

## Khởi chạy backend

```bash
cd devops_be
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Khởi chạy frontend

```bash
cd devops_fe
pnpm install
pnpm dev
```

## Quy ước làm việc

1. Tạo nhánh mới từ nhánh chính cho từng tính năng hoặc bản sửa lỗi.
2. Không commit `.env`, secret, dependency đã cài hoặc file build.
3. Cập nhật tài liệu trong `docs/` khi thay đổi API hay kiến trúc.
4. Chạy test và kiểm tra định dạng trước khi tạo pull request.

