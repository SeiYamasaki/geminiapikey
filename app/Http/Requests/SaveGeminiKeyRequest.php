<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveGeminiKeyRequest extends FormRequest
{
    public function authorize(): bool
    {
        // ✅ ログイン前提にしない
        return true;
    }

    protected function prepareForValidation(): void
    {
        $key = (string) $this->input('api_key', '');

        $key = trim($key);
        $key = preg_replace("/\R+/", "", $key) ?? $key; // 改行除去

        $this->merge(['api_key' => $key]);
    }

    public function rules(): array
    {
        return [
            'api_key' => [
                'required',
                'string',
                'min:10',
                'max:220',
                function ($attr, $value, $fail) {
                    $v = (string) $value;

                    if ($v === '') {
                        $fail('Gemini APIキーを入力してください。');
                        return;
                    }

                    if (str_starts_with($v, '{') || str_contains($v, '"client_id"') || str_contains($v, '"private_key"')) {
                        $fail('それはAPIキーではなく、JSON/クライアント情報っぽいです。AI Studioの「API key」1行だけを貼ってください。');
                    }
                },
                'regex:/^[A-Za-z0-9_\-\.]+$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'api_key.regex' => 'APIキーの形式が不正っぽいです（改行や余計な文字が混ざってないか確認）。',
        ];
    }
}
