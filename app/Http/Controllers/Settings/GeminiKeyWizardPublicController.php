<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveGeminiKeyRequest;
use App\Services\Gemini\GeminiKeyTester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class GeminiKeyWizardPublicController extends Controller
{
    private const S_KEY_CIPHERTEXT = 'gemini_api_key_ciphertext';
    private const S_LAST4 = 'gemini_api_key_last4';
    private const S_SET_AT = 'gemini_api_key_set_at';

    private const S_CHECKED_AT = 'gemini_api_key_checked_at';
    private const S_CHECK_STATUS = 'gemini_api_key_check_status';
    private const S_CHECK_MESSAGE = 'gemini_api_key_check_message';

    public function show(Request $request)
    {
        $hasKey = $request->session()->has(self::S_KEY_CIPHERTEXT);

        return view('settings.gemini-key-wizard', [
            'hasKey' => $hasKey,
            'last4' => $request->session()->get(self::S_LAST4),
            'checkedAt' => $request->session()->get(self::S_CHECKED_AT),
            'checkStatus' => $request->session()->get(self::S_CHECK_STATUS),
            'checkMessage' => $request->session()->get(self::S_CHECK_MESSAGE),
            'testModel' => config('gemini.test_model', 'gemini-2.5-flash'),
        ]);
    }

    public function store(SaveGeminiKeyRequest $request)
    {
        $apiKey = (string) $request->input('api_key');

        $request->session()->put(self::S_KEY_CIPHERTEXT, Crypt::encryptString($apiKey));
        $request->session()->put(self::S_LAST4, mb_substr($apiKey, -4));
        $request->session()->put(self::S_SET_AT, now()->toDateTimeString());

        // 保存時点では未診断に戻す
        $request->session()->forget([self::S_CHECKED_AT, self::S_CHECK_STATUS, self::S_CHECK_MESSAGE]);

        return back()->with('ok', 'Gemini APIキーを（このブラウザのセッションに）保存しました。次に「診断」を押してください。');
    }

    public function destroy(Request $request)
    {
        $request->session()->forget([
            self::S_KEY_CIPHERTEXT,
            self::S_LAST4,
            self::S_SET_AT,
            self::S_CHECKED_AT,
            self::S_CHECK_STATUS,
            self::S_CHECK_MESSAGE,
        ]);

        return back()->with('ok', 'Gemini APIキーを削除しました（セッションから消去）。');
    }

    public function test(Request $request, GeminiKeyTester $tester)
    {
        if (!$request->session()->has(self::S_KEY_CIPHERTEXT)) {
            return response()->json([
                'ok' => false,
                'class' => 'invalid',
                'message' => 'APIキーが未設定です。',
            ], 422);
        }

        try {
            $apiKey = Crypt::decryptString((string) $request->session()->get(self::S_KEY_CIPHERTEXT));
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'class' => 'error',
                'message' => '保存キーの復号に失敗しました（APP_KEY変更など）。',
            ], 500);
        }

        $result = $tester->test($apiKey);

        // 診断結果をセッションに保存
        $request->session()->put(self::S_CHECKED_AT, now()->toDateTimeString());
        $request->session()->put(self::S_CHECK_STATUS, $result['ok'] ? 'ok' : ($result['class'] ?? 'unknown'));
        $request->session()->put(self::S_CHECK_MESSAGE, $result['message'] ?? '');

        return response()->json($result);
    }
}
