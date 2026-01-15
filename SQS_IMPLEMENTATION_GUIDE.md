# SQS非同期ジョブ実装ドキュメント

## 概要
方法書生成処理をSQS（Amazon Simple Queue Service）を使用した非同期ジョブに変更しました。
これにより、ユーザーはリクエスト後すぐにレスポンスを受け取り、バックグラウンドで方法書が生成されます。

## 実装内容

### 1. **GenerateManualJob.php** - SQSキュー対応ジョブ
- `ShouldQueue` インターフェースを実装
- Gemini API呼び出しを非同期実行
- ステータス管理: `pending` → `processing` → `completed` or `failed`
- エラーハンドリング: 失敗時に詳細なエラーメッセージを記録

### 2. **Methodology モデル**
新しいカラムを追加：
- `status`: ジョブのステータス（pending, processing, completed, failed）
- `error_message`: エラー発生時のメッセージ

### 3. **MethodologyController::store()**
- Gemini APIの同期呼び出しを削除
- `GenerateManualJob::dispatch($methodology->id)` でキューにジョブを登録
- ユーザーに「処理中」のメッセージを返す

### 4. **マイグレーション** - `2026_01_15_000000_add_status_to_methodologies_table.php`
```sql
ALTER TABLE methodologies ADD COLUMN status VARCHAR(255) DEFAULT 'pending';
ALTER TABLE methodologies ADD COLUMN error_message TEXT NULL;
CREATE INDEX methodologies_status_index ON methodologies(status);
```

### 5. **.env 設定**
```env
QUEUE_CONNECTION=sqs
AWS_ACCESS_KEY_ID=<your-aws-access-key>
AWS_SECRET_ACCESS_KEY=<your-aws-secret-key>
AWS_DEFAULT_REGION=us-east-1
SQS_PREFIX=https://sqs.us-east-1.amazonaws.com/your-account-id
SQS_QUEUE=default
```

## セットアップ手順

### ステップ1: マイグレーション実行
```bash
php artisan migrate
```

### ステップ2: AWS認証情報設定
`.env` ファイルで以下を設定：
- `AWS_ACCESS_KEY_ID`
- `AWS_SECRET_ACCESS_KEY`
- `SQS_PREFIX` (例: `https://sqs.us-east-1.amazonaws.com/123456789012`)

### ステップ3: SQSキューワーカー起動
```bash
php artisan queue:work sqs --queue=default
```

またはバックグラウンドで：
```bash
nohup php artisan queue:work sqs --queue=default > storage/logs/queue.log 2>&1 &
```

## ジョブフロー

```
1. ユーザーがPRを選択して「作成」
   ↓
2. MethodologyController::store()
   - Methodologyレコード作成（status=pending）
   - GitHub APIから差分データ取得
   - GenerateManualJob をSQSに登録
   - ユーザーに「処理中」を返す
   ↓
3. SQS ワーカーがジョブ取得
   - GenerateManualJob::handle() 実行
   - status を「processing」に更新
   - GeminiService で方法書生成
   - 結果を saved_text に保存
   - status を「completed」に更新
   ↓
4. フロントエンド
   - 画面でステータスをポーリング
   - completed になったら結果を表示
```

## 画面側の実装例（JavaScript/Alpine.js）

```javascript
// methodologies.show に以下を追加

<div id="status-container" x-data="{ status: '{{ $methodology->status }}' }">
  <template x-if="status === 'pending' || status === 'processing'">
    <div class="alert alert-info">
      <i class="spinner"></i> 方法書を生成中です...
    </div>
  </template>

  <template x-if="status === 'completed'">
    <div class="alert alert-success">
      方法書が完成しました！
    </div>
    <div>{{ $methodology->generated_text }}</div>
  </template>

  <template x-if="status === 'failed'">
    <div class="alert alert-danger">
      エラーが発生しました: {{ $methodology->error_message }}
    </div>
  </template>
</div>

<script>
  // 定期的にステータスをチェック
  setInterval(async () => {
    const response = await fetch('/api/methodologies/{{ $methodology->id }}/status');
    const data = await response.json();
    document.querySelector('[x-data]').__x.status = data.status;
  }, 2000);
</script>
```

## API エンドポイント例

```php
// routes/web.php に追加
Route::get('/api/methodologies/{id}/status', function($id) {
    $methodology = Methodology::findOrFail($id);
    return response()->json([
        'id' => $methodology->id,
        'status' => $methodology->status,
        'generated_text' => $methodology->generated_text,
        'error_message' => $methodology->error_message,
    ]);
});
```

## トラブルシューティング

### キューが処理されない
- SQS ワーカーが起動しているか確認: `ps aux | grep "queue:work"`
- AWS認証情報が正しいか確認
- SQSキューが存在するか確認

### ジョブが失敗する
- `storage/logs/laravel.log` でエラーメッセージを確認
- `failed_jobs` テーブルでジョブの詳細を確認
- `php artisan queue:failed` でリスト表示
- `php artisan queue:retry <id>` で再実行

## 開発環境での注意

開発環境でSQSが使用できない場合は、`.env` で設定を変更できます：

```env
# development用: 同期実行（テスト用）
QUEUE_CONNECTION=sync

# または database キューを使用
QUEUE_CONNECTION=database
```

その場合、`php artisan queue:work database` でワーカーを起動してください。


./vendor/bin/sail php artisan queue:work