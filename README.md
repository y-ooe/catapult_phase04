## 1.laravel導入
Docker / Docker Compose をインストール

---

## 2.リポジトリのクローン
git clone https://github.com/y-ooe/catapult_phase04.git
cd "your pass name"

---

## 3..envの作成
cp .env.example .env

---

## 4../vendorの導入
composer install --ignore-platform-reqs

---

## 5.マイグレートの実行
./vendor/bin/sail artisan migrate

---

## 6.コンテナの立ち上げ
./vendor/bin/sail up -d

---

## 7.動作確認
Laravel http://localhost
phpMyAdmin http://localhost:8080
