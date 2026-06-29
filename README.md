# FashionablyLate（お問い合わせ管理システム）

## 環境構築

### Dockerビルド
- `git clone git@github.com:yuki1959yuki-crypto/test-contact-form.git`
- `cd test-contact-form`
- `docker-compose up -d --build`

### Laravel環境構築
- `docker-compose exec php bash`
- `composer install`
- `cp .env.example .env`（環境変数を適宜変更）
- `php artisan key:generate`
- `php artisan migrate`
- `php artisan db:seed`

---

## 開発環境

- **お問い合わせ画面**: http://localhost/
- **ユーザー登録**: http://localhost/register
- **管理画面**: http://localhost/admin
- **phpMyAdmin**: http://localhost:8080/

---

## 使用技術（実行環境）

- **PHP**: 8.5.3
- **Laravel**: 10.50.2
- **MySQL**: 8.4.8

---

## ER図

```mermaid
erDiagram
    categories ||--o{ contacts : "categories(id)"

    contacts {
        bigint_unsigned id PK
        bigint_unsigned category_id FK
        varchar first_name "NOT NULL"
        varchar last_name "NOT NULL"
        tinyint gender "NOT NULL"
        varchar email "NOT NULL"
        varchar tel "NOT NULL"
        varchar address "NOT NULL"
        varchar building
        text detail "NOT NULL"
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint_unsigned id PK
        varchar content "NOT NULL"
        timestamp created_at
        timestamp updated_at
    }

    users {
        bigint_unsigned id PK
        varchar name "NOT NULL"
        varchar email "NOT NULL"
        varchar password "NOT NULL"
        timestamp created_at
        timestamp updated_at
    }