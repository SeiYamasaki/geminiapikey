<?php

namespace App\Services\Gemini;

use Illuminate\Support\Facades\Http;

class GeminiKeyTester
{
    public function test(string $apiKey, ?string $model = null): array
    {
        $base = rtrim(config('gemini.base_url'), '/');
        $model = $model ?: config('gemini.test_model', 'gemini-2.5-flash');
        $url = "{$base}/models/{$model}:generateContent";

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => 'pong とだけ返して'],
                    ],
                ],
            ],
        ];

        try {
            $res = Http::timeout((int) config('gemini.timeout_sec', 15))
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($url, $payload);

            $status = $res->status();
            $json = $res->json();

            if ($res->successful()) {
                $text = data_get($json, 'candidates.0.content.parts.0.text');
                return [
                    'ok' => true,
                    'status' => $status,
                    'class' => 'ok',
                    'model' => $model,
                    'message' => $text ? ('OK: ' . mb_substr((string)$text, 0, 120)) : 'OK',
                    'raw_error' => null,
                ];
            }

            $errMsg = $this->extractErrorMessage($json) ?: $res->body();
            $class = $this->diagnose($status, $errMsg);

            return [
                'ok' => false,
                'status' => $status,
                'class' => $class,       // invalid|billing|quota|error|unknown
                'model' => $model,
                'message' => $this->friendlyMessage($class, $status, $errMsg),
                'raw_error' => mb_substr((string)$errMsg, 0, 800),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 0,
                'class' => 'error',
                'model' => $model,
                'message' => '通信エラー：' . $e->getMessage(),
                'raw_error' => $e->getMessage(),
            ];
        }
    }

    private function extractErrorMessage($json): ?string
    {
        if (!is_array($json)) return null;
        return data_get($json, 'error.message')
            ?? data_get($json, 'message')
            ?? null;
    }

    private function diagnose(int $status, string $errMsg): string
    {
        $m = mb_strtolower($errMsg);

        // キー間違い系
        if ($status === 401 || $status === 403) {
            if (str_contains($m, 'api key') || str_contains($m, 'invalid') || str_contains($m, 'permission')) {
                // billing未設定の403も混ざるので文言で分岐
                if (str_contains($m, 'billing') || str_contains($m, 'payment') || str_contains($m, 'enable billing')) {
                    return 'billing';
                }
                return 'invalid';
            }
            if (str_contains($m, 'billing') || str_contains($m, 'payment') || str_contains($m, 'enable billing')) {
                return 'billing';
            }
            return 'invalid';
        }

        // 上限/レート/枯渇
        if ($status === 429 || str_contains($m, 'resource_exhausted') || str_contains($m, 'quota') || str_contains($m, 'rate')) {
            return 'quota';
        }

        // その他
        if ($status >= 500) return 'error';

        return 'unknown';
    }

    private function friendlyMessage(string $class, int $status, string $errMsg): string
    {
        return match ($class) {
            'invalid' => "🔴 キーが無効っぽいです（貼り付けた文字列がAPIキーではない/違う可能性）。\n→ AI Studioで「API key」を再コピーして貼り直してください。\n(HTTP {$status})",
            'billing' => "🟠 Billing（課金設定）が未紐付けの可能性があります。\n→ Google Cloud 側で対象プロジェクトの課金を有効化してください。\n(HTTP {$status})",
            'quota' => "🟡 上限（無料枠/レート制限/クォータ）に到達した可能性があります。\n→ Paid tierへの切替や、時間を置いて再実行を検討してください。\n(HTTP {$status})",
            'error' => "🟥 サーバ/通信エラーです。\n→ 時間を置いて再試行してください。\n(HTTP {$status})",
            default => "⚪ 判定できないエラーです。\n→ エラー詳細を確認してください。\n(HTTP {$status})",
        } . "\n\n---\nエラー詳細(先頭):\n" . mb_substr($errMsg, 0, 240);
    }
}
