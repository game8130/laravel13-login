# UBold Laravel 13 Admin Panel

這是一套基於 **Laravel 13**、**Vue 3 + Inertia.js** 與 **UBold 響應式管理員樣板** 所開發的後台管理系統，包含 Session 登入驗證、完整的使用者帳號管理 (CRUD) 功能，以及涵蓋所有路由的 **PHPUnit** 測試。

---

## 🛠 技術堆疊 (Tech Stack)

* **後端核心**：Laravel 13 / PHP 8.5+
* **前端框架**：Vue 3（`<script setup>` + TypeScript）+ Inertia.js v3
* **前端樣板**：UBold Responsive Admin Dashboard（Bootstrap 4 樣式，互動改由 Vue 處理，不再依賴 jQuery）
* **提示視窗**：SweetAlert2（npm 套件）
* **建置工具**：Vite（vite-plus）
* **測試**：PHPUnit 13
* **資料庫**：MySQL / SQLite

---

## 🚀 快速開始與安裝指南 (Getting Started)

### 1. 複製專案與進入目錄

```bash
git clone <your-repository-url>
cd <your-project-folder>
```

### 2. 環境設定檔 (Environment Configuration)

```bash
cp .env.example .env
```

若使用 Laradock 的 MySQL，修改 `.env`：

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=root
```

### 3. 安裝套件

```bash
composer install
npm install
```

### 4. 產生金鑰與執行資料庫遷移 (Migrations)

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed  # 建立測試資料（預設帳號 test@example.com / password）
```

### 5. 編譯前端 / 啟動開發環境

```bash
npm run build   # 正式編譯
# 或
npm run dev     # 開發模式（Vite HMR），另開終端機執行 php artisan serve
```

---

## 🌐 存取專案

* **首頁 / 登入頁**：`http://localhost/login`
* **後台管理 / 使用者列表**：`http://localhost/dashboard` *(需登入)*

---

## ✨ 核心功能與特色

1. **登入驗證 (Authentication)**：`Auth` Facade + Session，支援「記住我」與登入後導回原頁面。
2. **使用者管理 (CRUD)**：
   * **Read**：卡片式列表、每頁 10 筆分頁、姓名 / Email 搜尋，統計數字會跟著搜尋條件變動。
   * **Create**：Vue Modal 新增，伺服器端驗證錯誤即時顯示於表單。
   * **Update**：編輯 Modal 帶入資料，密碼留空則不修改。
   * **Delete**：SweetAlert2 確認視窗，並禁止刪除目前登入中的帳號。
3. **Flash 訊息**：後端 `redirect()->with('success' | 'error')` 透過 Inertia shared props 傳到前端，以 SweetAlert2 顯示。

---

## 📁 專案結構

```text
app/Http/
├── Controllers/
│   ├── Auth/LoginController.php       # 登入 / 登出，回傳 Inertia 頁面
│   └── User/UserController.php        # 使用者 CRUD
└── Middleware/HandleInertiaRequests.php  # 共用 props：auth.user、flash

resources/
├── views/app.blade.php                # Inertia 根模板（載入 UBold CSS）
└── js/
    ├── app.ts                         # Inertia + Vue 進入點
    ├── layouts/AppLayout.vue          # 後台版面：Topbar、Sidebar、Footer、Flash 提示
    ├── pages/
    │   ├── Auth/Login.vue             # 登入頁
    │   └── Users/Index.vue            # 使用者管理頁
    ├── components/
    │   ├── BaseModal.vue              # 共用 Modal（取代 Bootstrap JS）
    │   ├── Pagination.vue             # Laravel 分頁連結
    │   └── users/
    │       ├── StatCard.vue           # 統計卡片
    │       ├── UserCard.vue           # 使用者卡片
    │       ├── CreateUserModal.vue    # 新增使用者
    │       └── EditUserModal.vue      # 編輯使用者
    ├── lib/alert.ts                   # SweetAlert2 封裝
    └── types/                         # TypeScript 型別

tests/
├── Unit/ExampleTest.php
└── Feature/
    ├── HealthCheckTest.php            # GET /up
    ├── Auth/LoginTest.php             # GET / 、GET /login、POST /login、POST /logout
    └── User/
        ├── UserIndexTest.php          # GET /dashboard（列表、搜尋、統計、分頁）
        ├── UserStoreTest.php          # POST /users
        ├── UserUpdateTest.php         # PUT /users/{user}
        └── UserDestroyTest.php        # DELETE /users/{user}
```

---

## 🔌 路由 (Routes)

| Method | URI | 說明 | 需登入 |
| --- | --- | --- | --- |
| GET | `/`、`/login` | 登入頁（`Auth/Login`） | |
| POST | `/login` | 登入 | |
| POST | `/logout` | 登出 | |
| GET | `/dashboard` | 使用者列表（`Users/Index`），支援 `?search=`、`?page=` | ✔ |
| POST | `/users` | 新增使用者 | ✔ |
| PUT | `/users/{user}` | 更新使用者 | ✔ |
| DELETE | `/users/{user}` | 刪除使用者 | ✔ |
| GET | `/up` | 健康檢查 | |

---

## 🧪 測試 (PHPUnit)

測試使用 SQLite in-memory 資料庫（設定於 `phpunit.xml`），**PHP 需啟用 `pdo_sqlite` 擴充**（在 `php.ini` 加入 `extension=pdo_sqlite`）。

```bash
php artisan test          # 執行全部測試
vendor/bin/phpunit        # 直接使用 PHPUnit
php artisan test --filter=UserUpdateTest   # 只跑特定測試
composer test             # Pint 風格檢查 + PHPStan + 測試
```

前端檢查：

```bash
npm run types:check   # vue-tsc 型別檢查
npm run check         # lint + format 檢查
```

---

## 開發提醒

- 不要將密碼或 `.env` 等機密資訊提交到 GitHub。
- `public/assets`、`resources/assets` 為 UBold 第三方資源，已排除於 Pint 與前端格式化檢查之外。
