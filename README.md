# php-menu

CakePHP 5.x で構築したメニュー管理 REST API です。
go-menu と同じ MySQL データベースを使用します。

## 必須環境

| ツール | バージョン |
|---|---|
| PHP | 8.1 以上 |
| Composer | 2.x |
| MySQL | go-menu と共有 |

## ローカル起動手順

### 1. 依存パッケージのインストール

```bash
cd php-menu
composer install
```

### 2. 環境変数の設定

go-menu と同じ MySQL の接続情報を環境変数で渡します。

```bash
export DATASOURCE_HOST=localhost
export DATASOURCE_PORT=3306
export DATASOURCE_USERNAME=your_db_user
export DATASOURCE_PASSWORD=your_db_password
export DATASOURCE_NAME=your_db_name
```

シェルの設定ファイル（`~/.zshrc` など）に追記しておくと毎回不要になります。

### 3. サーバー起動

```bash
bin/cake server -p 8765
```

起動後は `http://localhost:8765` でアクセスできます。

### 4. マイグレーション（初回のみ）

テーブルがまだ存在しない場合に実行します。go-menu のマイグレーション適用済みなら不要です。

```bash
bin/cake migrations migrate
```

---

## API エンドポイント

すべてのレスポンスは JSON です。`Accept: application/json` ヘッダーを付けて送信してください。

| メソッド | URL | 説明 |
|---|---|---|
| GET | `/v1/menus` | メニュー一覧取得 |
| POST | `/v1/menus` | メニュー作成 |
| PUT | `/v1/menus/:id` | メニュー更新 |
| DELETE | `/v1/menus/:id` | メニュー削除 |
| PATCH | `/v1/menus/:id/genres` | ジャンル関連更新 |
| PATCH | `/v1/menus/:id/categories` | カテゴリ関連更新 |

### リクエスト例

**メニュー作成**
```bash
curl -X POST http://localhost:8765/v1/menus \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"menu_name": "ラーメン", "genre_ids": [1, 2], "category_ids": [1]}'
```

**ジャンル関連更新**
```bash
curl -X PATCH http://localhost:8765/v1/menus/1/genres \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"genre_ids": [3]}'
```

---

## プロジェクト構成

```
php-menu/
├── config/
│   ├── app.php               # アプリ共通設定（DB ドライバー等）
│   ├── app_local.php         # ローカル設定（接続情報を環境変数から読む）
│   ├── routes.php            # ルーティング定義
│   └── Migrations/           # マイグレーションファイル
├── src/
│   ├── Controller/
│   │   └── MenusController.php
│   └── Model/
│       ├── Entity/           # MenuList / EatingGenreList / EatingCategoryList
│       └── Table/            # 各テーブルモデル（belongsToMany 設定含む）
└── composer.json
```

## 設定ファイルについて

- `config/app.php` — 環境によらない共通設定（MySQL ドライバー指定など）
- `config/app_local.php` — ローカル固有の設定。**Git 管理外**。接続情報は環境変数から読み込む
