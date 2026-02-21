<?php

namespace App\Jobs;

use App\Models\Methodology;
use App\Services\AI\GeminiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateManualJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $manualId;

    /**
     * Create a new job instance.
     */
    public function __construct($manualId)
    {
        $this->manualId = $manualId;
        // SQSキューに設定
        // $this->onQueue('default');
    }

    /**
     * Execute the job.
     */
    public function handle(GeminiService $geminiService): void
    {
        try {
            // 1. DBからレコードを取得
            $methodology = Methodology::find($this->manualId);

            if (!$methodology) {
                return;
            }

            // ステータスを処理中に更新
            $methodology->update(['status' => 'processing']);

            // 2. Gemini APIを呼び出す
            $generatedContent = $geminiService->generateMethodology($methodology);

            // 3. 結果を保存し、ステータスを完了に更新
            $methodology->update([
                'generated_text' => $generatedContent,
                'status' => 'completed',
            ]);
        } catch (\Exception $e) {
            // エラー時はステータスを失敗に更新

            if (isset($methodology)) {
                $methodology->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }

            // ジョブが失敗したクラスに記録
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Exception $exception): void
    {
        $methodology = Methodology::find($this->manualId);
        if ($methodology) {
            $methodology->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);
        }
    }
}