<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gemini APIキー設定（ログイン不要）</title>

    <style>
        :root {
            --bg: #ffffff;
            --text: #0b1220;
            --muted: #64748b;
            --card: #ffffff;
            --soft: #f1f5f9;
            --border: rgba(15, 23, 42, .12);
            --shadow: 0 16px 40px rgba(2, 6, 23, .10);
            --shadow2: 0 10px 22px rgba(2, 6, 23, .08);
            --radius: 18px;

            --primaryA: #6366f1;
            --primaryB: #06b6d4;
            --primaryC: #22c55e;

            --ok: #10b981;
            --warn: #f59e0b;
            --ng: #ef4444;

            --focus: rgba(99, 102, 241, .22);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            background: #fff;
            /* “白”は保ちつつ、ほんのり奥行き */
            background-image:
                radial-gradient(1100px 500px at 8% -10%, rgba(99, 102, 241, .12), transparent 60%),
                radial-gradient(900px 520px at 112% 0%, rgba(6, 182, 212, .14), transparent 55%),
                radial-gradient(900px 520px at 50% 110%, rgba(34, 197, 94, .09), transparent 55%);
            color: var(--text);
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", "Hiragino Kaku Gothic ProN", "Noto Sans JP", sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            color: inherit;
        }

        /* アクセシビリティ */
        .skip {
            position: absolute;
            left: -9999px;
            top: 8px;
            padding: 10px 12px;
            background: var(--text);
            color: #fff;
            border-radius: 12px;
            z-index: 9999;
        }

        .skip:focus {
            left: 8px;
        }

        .wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 26px 14px 80px;
        }

        .hero {
            padding: 22px;
        }

        .title {
            font-size: clamp(22px, 2.4vw, 30px);
            font-weight: 1000;
            letter-spacing: -.02em;
            margin: 0;
        }

        .lead {
            margin-top: 10px;
            line-height: 1.75;
            color: var(--muted);
            font-size: 14px;
        }

        .lead b {
            color: var(--text);
        }

        .layout {
            display: grid;
            gap: 18px;
            margin-top: 18px;
        }

        /* ✅ 2列（デスクトップ） / ✅ 1列（スマホ） */
        @media (min-width: 980px) {
            .layout {
                grid-template-columns: 1fr 1fr;
                align-items: start;
            }
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow2);
        }

        .cardInner {
            padding: 18px;
        }

        .muted {
            color: var(--muted);
        }

        .small {
            font-size: 13px;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        }

        .divider {
            height: 1px;
            background: rgba(15, 23, 42, .08);
            margin: 14px 0;
        }

        .sectionTitle {
            margin: 0;
            font-size: 18px;
            font-weight: 1000;
            letter-spacing: -.01em;
        }

        .stepHead {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .stepBadge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 999px;
            font-weight: 1000;
            font-size: 13px;
            border: 1px solid rgba(15, 23, 42, .10);
            background: linear-gradient(90deg, rgba(99, 102, 241, .18), rgba(6, 182, 212, .16), rgba(34, 197, 94, .14));
        }

        .statsGrid {
            display: grid;
            gap: 12px;
            margin-top: 12px;
        }

        @media (min-width: 680px) {
            .statsGrid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .mini {
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, .08);
            background: rgba(241, 245, 249, .55);
            padding: 14px;
        }

        .label {
            font-size: 12px;
            color: var(--muted);
            font-weight: 800;
        }

        .value {
            margin-top: 8px;
            font-weight: 1000;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 11px;
            border-radius: 999px;
            font-weight: 1000;
            font-size: 13px;
            border: 1px solid rgba(15, 23, 42, .10);
            background: #fff;
        }

        .ok {
            border-color: rgba(16, 185, 129, .35);
            background: rgba(16, 185, 129, .10);
            color: #065f46;
        }

        .warn {
            border-color: rgba(245, 158, 11, .35);
            background: rgba(245, 158, 11, .12);
            color: #7c2d12;
        }

        .ng {
            border-color: rgba(239, 68, 68, .35);
            background: rgba(239, 68, 68, .10);
            color: #7f1d1d;
        }

        .notice {
            border-radius: 16px;
            padding: 14px;
            border: 1px solid rgba(15, 23, 42, .10);
            background: rgba(241, 245, 249, .55);
        }

        .notice strong {
            display: block;
            font-weight: 1000;
            margin-bottom: 6px;
        }

        .btnRow {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, .12);
            background: #fff;
            color: var(--text);
            font-weight: 1000;
            cursor: pointer;
            text-decoration: none;
            user-select: none;
            transform: translateZ(0);
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease, border-color .18s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgba(2, 6, 23, .10);
            border-color: rgba(15, 23, 42, .18);
            background: rgba(241, 245, 249, .8);
        }

        .btn:active {
            transform: translateY(0px) scale(.99);
        }

        .btn:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px var(--focus), 0 10px 18px rgba(2, 6, 23, .10);
        }

        .btnPrimary {
            border: none;
            color: #fff;
            background: linear-gradient(90deg, var(--primaryA), var(--primaryB), var(--primaryC));
        }

        .btnPrimary:hover {
            background: linear-gradient(90deg, rgba(99, 102, 241, .95), rgba(6, 182, 212, .95), rgba(34, 197, 94, .95));
        }

        .btnDanger {
            border: 1px solid rgba(239, 68, 68, .35);
            background: rgba(239, 68, 68, .10);
            color: #7f1d1d;
        }

        .btnGhost {
            background: rgba(241, 245, 249, .65);
        }

        .btn[disabled],
        .btn[aria-disabled="true"] {
            opacity: .55;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        .field {
            margin-top: 12px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 1000;
            margin-bottom: 8px;
        }

        .fieldRow {
            display: grid;
            gap: 10px;
        }

        @media (min-width: 520px) {
            .fieldRow {
                grid-template-columns: 1fr auto auto;
                align-items: center;
            }
        }

        .input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, .14);
            background: #fff;
            color: var(--text);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            transition: box-shadow .18s ease, border-color .18s ease, transform .18s ease;
        }

        .input::placeholder {
            color: rgba(100, 116, 139, .85);
        }

        .input:focus {
            outline: none;
            border-color: rgba(99, 102, 241, .45);
            box-shadow: 0 0 0 4px var(--focus);
        }

        .hintBox {
            margin-top: 10px;
            border-radius: 16px;
            padding: 12px;
            border: 1px solid rgba(15, 23, 42, .10);
            background: rgba(241, 245, 249, .55);
        }

        .hintBox.ok,
        .hintBox.warn,
        .hintBox.ng {
            border-width: 1.5px;
        }

        .hintBox.ok {
            border-color: rgba(16, 185, 129, .35);
            background: rgba(16, 185, 129, .10);
        }

        .hintBox.warn {
            border-color: rgba(245, 158, 11, .35);
            background: rgba(245, 158, 11, .12);
        }

        .hintBox.ng {
            border-color: rgba(239, 68, 68, .35);
            background: rgba(239, 68, 68, .10);
        }

        .hintTitle {
            font-weight: 1000;
        }

        .hintBody {
            margin-top: 6px;
            color: var(--muted);
            white-space: pre-wrap;
            line-height: 1.6;
            font-size: 13px;
        }

        /* 診断結果ボックス */
        .resultBox {
            margin-top: 12px;
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, .10);
            background: rgba(241, 245, 249, .55);
            padding: 14px;
            display: none;
        }

        .resultHead {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #spin {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid rgba(15, 23, 42, .18);
            border-top-color: rgba(99, 102, 241, .95);
            display: none;
            animation: spin 900ms linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Toast */
        .toast {
            position: fixed;
            left: 50%;
            bottom: 18px;
            transform: translateX(-50%) translateY(16px);
            opacity: 0;
            pointer-events: none;
            background: rgba(15, 23, 42, .92);
            color: #fff;
            padding: 12px 14px;
            border-radius: 14px;
            box-shadow: 0 12px 26px rgba(2, 6, 23, .25);
            max-width: min(560px, calc(100vw - 28px));
            z-index: 9999;
            transition: opacity .22s ease, transform .22s ease;
            font-size: 13px;
            line-height: 1.5;
        }

        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* リップル（ボタンの波紋） */
        .ripple {
            position: absolute;
            border-radius: 999px;
            transform: scale(0);
            animation: ripple 650ms ease-out;
            background: rgba(255, 255, 255, .45);
            mix-blend-mode: overlay;
            pointer-events: none;
        }

        .btn:not(.btnPrimary) .ripple {
            background: rgba(15, 23, 42, .18);
            mix-blend-mode: normal;
        }

        @keyframes ripple {
            to {
                transform: scale(2.4);
                opacity: 0;
            }
        }

        /* “入ってくる”アニメ */
        [data-animate] {
            opacity: 0;
            transform: translateY(10px) scale(.99);
        }

        [data-animate].in {
            opacity: 1;
            transform: none;
            transition:
                opacity .64s cubic-bezier(.2, .8, .2, 1) var(--d, 0s),
                transform .64s cubic-bezier(.2, .8, .2, 1) var(--d, 0s);
        }

        /* 揺れ（入力ミス注意のときだけ使う） */
        .shake {
            animation: shake 450ms ease;
        }

        @keyframes shake {

            10%,
            90% {
                transform: translateX(-1px);
            }

            20%,
            80% {
                transform: translateX(2px);
            }

            30%,
            50%,
            70% {
                transform: translateX(-4px);
            }

            40%,
            60% {
                transform: translateX(4px);
            }
        }

        /* 動き苦手な人は抑制 */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
                scroll-behavior: auto !important;
            }

            [data-animate] {
                opacity: 1 !important;
                transform: none !important;
            }
        }

        /* ====== 文字でかめ上書きCSS（styleの一番最後に貼る）====== */

        /* 全体の基準文字サイズを底上げ（スマホでも読みやすく） */
        body {
            font-size: clamp(17px, 1.2vw + 12px, 18px);
            line-height: 1.75;
        }

        /* 見出し系 */
        .title {
            font-size: clamp(30px, 3.2vw, 40px);
        }

        .sectionTitle {
            font-size: clamp(20px, 1.4vw + 14px, 22px);
        }

        /* 説明文（リード文） */
        .lead {
            font-size: clamp(16px, 1vw + 12px, 17px);
        }

        /* 小さすぎ問題の主犯たちを一括で持ち上げ */
        .small {
            font-size: clamp(15px, .8vw + 12px, 16px);
        }

        .label {
            font-size: clamp(14px, .6vw + 12px, 15px);
        }

        /* バッジ・ボタンも読みやすく（押しやすく） */
        .stepBadge {
            font-size: 14px;
            padding: 8px 13px;
        }

        .badge {
            font-size: 15px;
            padding: 8px 12px;
        }

        .btn {
            font-size: 16px;
            padding: 13px 16px;
        }

        /* iPhoneで入力欄が16px未満だとズームするので、ここは必ず16px以上 */
        .input {
            font-size: 16px;
            padding: 13px 16px;
        }

        /* ヒントやトーストも小さいので上げる */
        .hintBody {
            font-size: 15px;
            line-height: 1.7;
        }

        .toast {
            font-size: 14px;
        }
    </style>
</head>

<body>
    <a class="skip" href="#content">本文へスキップ</a>

    <div class="wrap" id="content">

        <!-- HERO -->
        <div class="card hero" data-animate style="--d:0s;">
            <div class="cardInner" style="padding:0;">
                <h1 class="title">Gemini APIキー を取得する</h1>
                <div class="lead">
                    ✅ APIキーはDBではなく <b>このブラウザのセッション</b> に一時保存（暗号化）。<br>
                    🔒 APIキーをサーバーに保存することはありません｡
                    ⚠ 共有PC/他人が触れる環境では使わないでください。終わったら必ず「削除」を実行すること。
                </div>

                <div class="divider"></div>

                @if (session('ok'))
                    <div class="notice ok" data-animate style="--d:.04s;">
                        <strong>✅ 完了</strong>
                        <div class="small">{{ session('ok') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="notice ng" data-animate style="--d:.04s;">
                        <strong>❌ エラー</strong>
                        <div class="small">{{ $errors->first() }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- 2-COLUMN LAYOUT -->
        <div class="layout">

            <!-- LEFT: GUIDE -->
            <section aria-label="ガイド">
                <div class="card" data-animate style="--d:.06s;">
                    <div class="cardInner">
                        <div class="stepHead">
                            <span class="stepBadge">STEP 1</span>
                            <h2 class="sectionTitle">発行場所：Google AI Studio</h2>
                        </div>

                        <div class="muted"
                            style="line-height:1.75; font-size:clamp(28px, 1vw + 12px, 18px); color:#dc2626;">
                            下のAPIキーを取得するボタン押して､ <br>
                            <b>｢APIキーを作成｣ボタン押す｡<br>
                                キー名の設定｢Receiptbar｣と入力｡<br>
                                ｢キーを作成｣ボタンを押す｡</b>
                        </div>

                        <div class="btnRow">
                            <a class="btn btnPrimary" href="https://aistudio.google.com/" target="_blank"
                                rel="noreferrer">
                                🔑APIキーを取得する
                            </a>
                            <a class="btn" href="https://ai.google.dev/gemini-api/docs/api-key" target="_blank"
                                rel="noreferrer">
                                📘 公式：APIキー作成手順
                            </a>
                        </div>

                        <div class="divider"></div>

                        <div class="notice" style="margin-top:12px;">
                            <strong>✅ 貼り付け時のコツ</strong>
                            <div class="small muted" style="line-height:1.7;">
                                ・APIキーは <b>1行</b> だけ（JSONや複数行はNG）<br>
                                ・前後の空白/引用符が混ざりやすいので注意<br>
                                ・表示切替した場合は、見終わったら自動で隠れます（安全寄り）
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- RIGHT: ACTIONS -->
            <section aria-label="操作">
                <!-- STATUS -->
                <div class="card" data-animate style="--d:.08s;">
                    <div class="cardInner">
                        <div class="stepHead">
                            <span class="stepBadge">STATUS</span>
                            <h2 class="sectionTitle">現在の状態</h2>
                        </div>

                        <div class="statsGrid">
                            <div class="mini">
                                <div class="label">保存状況</div>
                                <div class="value">
                                    @if ($hasKey)
                                        <span class="badge ok">✅ 設定済み <span
                                                class="mono">****{{ $last4 }}</span></span>
                                    @else
                                        <span class="badge ng">❌ 未設定</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mini">
                                <div class="label">診断結果</div>
                                <div class="value">
                                    @php $s = $checkStatus; @endphp
                                    @if ($s === 'ok')
                                        <span class="badge ok">🟢 OK（利用可能）</span>
                                    @elseif($s === 'invalid')
                                        <span class="badge ng">🔴 無効（キー違い）</span>
                                    @elseif($s === 'billing')
                                        <span class="badge warn">🟠 Billing未設定の疑い</span>
                                    @elseif($s === 'quota')
                                        <span class="badge warn">🟡 上限/クォータ到達の疑い</span>
                                    @elseif($s === 'error')
                                        <span class="badge ng">🟥 通信/サーバエラー</span>
                                    @elseif($s)
                                        <span class="badge">⚪ {{ $s }}</span>
                                    @else
                                        <span class="badge">⚪ 未実施</span>
                                    @endif
                                </div>
                            </div>

                            <div class="mini">
                                <div class="label">最終診断</div>
                                <div class="value">
                                    {{ $checkedAt ? \Illuminate\Support\Carbon::parse($checkedAt)->format('Y-m-d H:i') : '—' }}
                                </div>
                            </div>
                        </div>

                        @if (!empty($checkMessage))
                            <div class="notice" style="margin-top:12px;">
                                <strong>前回メッセージ</strong>
                                <div class="small muted" style="margin-top:6px; white-space:pre-wrap; line-height:1.6;">
                                    {{ $checkMessage }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="card" data-animate style="--d:.10s; margin-top:18px;">
                    <div class="cardInner">
                        <div class="stepHead">
                            <span class="stepBadge">STEP 2</span>
                            <h2 class="sectionTitle">API key（1行）を貼って保存</h2>
                        </div>

                        <!-- ✅ nested form を排除（完全に正しいHTML） -->
                        <form id="storeForm" method="POST" action="{{ route('settings.gemini.store') }}">
                            @csrf

                            <div class="field">
                                <label for="api_key">Gemini APIキー</label>

                                <div class="fieldRow">
                                    <input id="api_key" name="api_key" class="input" type="password"
                                        autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false"
                                        placeholder="ここに貼り付け" aria-describedby="pasteHint" />

                                    <button type="button" class="btn btnGhost" id="pasteFromClipboard">
                                        📋 貼り付け
                                    </button>

                                    <button type="button" class="btn btnGhost" id="toggleKey">
                                        👁 表示
                                    </button>
                                </div>

                                <div id="pasteHint" class="hintBox" style="display:none;"></div>
                            </div>
                        </form>

                        @if ($hasKey)
                            <form id="deleteForm" method="POST" action="{{ route('settings.gemini.destroy') }}"
                                onsubmit="return confirm('APIキーをセッションから削除します。よろしいですか？');">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif

                        <div class="btnRow">
                            <button type="submit" class="btn btnPrimary" form="storeForm">💾 保存</button>

                            @if ($hasKey)
                                <button type="submit" class="btn btnDanger" form="deleteForm">🧨 削除</button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="card" data-animate style="--d:.12s; margin-top:18px;">
                    <div class="cardInner">
                        <div class="stepHead">
                            <span class="stepBadge">STEP 3</span>
                            <h2 class="sectionTitle">診断（課金/上限/無効）を結論表示</h2>
                        </div>

                        <div class="btnRow" style="align-items:center;">
                            <button class="btn btnPrimary" id="runTest" type="button"
                                @if (!$hasKey) disabled aria-disabled="true" @endif>
                                🔬 診断を実行
                            </button>

                            <span class="badge small muted">テストモデル: <span
                                    class="mono">{{ $testModel }}</span></span>

                            <a class="btn" href="https://ai.google.dev/gemini-api/docs/billing" target="_blank"
                                rel="noreferrer">💳 Billing</a>
                            <a class="btn" href="https://ai.google.dev/gemini-api/docs/pricing" target="_blank"
                                rel="noreferrer">💰 Pricing</a>
                        </div>

                        <div id="testBox" class="resultBox" aria-live="polite">
                            <div class="resultHead">
                                <div id="spin"></div>
                                <div style="font-weight:1000;">診断結果</div>
                            </div>

                            <div id="testMsg" class="small"
                                style="margin-top:10px; white-space:pre-wrap; line-height:1.65;"></div>

                            <div id="nextActions" class="btnRow" style="margin-top:12px;"></div>
                        </div>
                    </div>
                </div>

            </section>
        </div>

        <div class="toast" id="toast" role="status" aria-live="polite"></div>
    </div>

    <script>
        (() => {
            // ====== tiny helpers ======
            const $ = (sel, root = document) => root.querySelector(sel);

            const toastEl = $('#toast');
            let toastTimer = null;

            function toast(msg) {
                if (!toastEl) return;
                toastEl.textContent = msg;
                toastEl.classList.add('show');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2200);
            }

            // ====== entrance animations ======
            const animTargets = document.querySelectorAll('[data-animate]');
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    for (const e of entries) {
                        if (e.isIntersecting) {
                            e.target.classList.add('in');
                            io.unobserve(e.target);
                        }
                    }
                }, {
                    threshold: 0.12
                });
                animTargets.forEach(el => io.observe(el));
            } else {
                animTargets.forEach(el => el.classList.add('in'));
            }

            // ====== ripple for buttons ======
            document.addEventListener('click', (ev) => {
                const btn = ev.target.closest('.btn');
                if (!btn || btn.hasAttribute('disabled') || btn.getAttribute('aria-disabled') === 'true')
                    return;

                const r = btn.getBoundingClientRect();
                const s = Math.max(r.width, r.height);
                const x = ev.clientX - r.left - s / 2;
                const y = ev.clientY - r.top - s / 2;

                const span = document.createElement('span');
                span.className = 'ripple';
                span.style.width = span.style.height = s + 'px';
                span.style.left = x + 'px';
                span.style.top = y + 'px';
                btn.appendChild(span);

                span.addEventListener('animationend', () => span.remove(), {
                    once: true
                });
            });

            // ====== elements ======
            const apiKeyInput = $('#api_key');
            const toggleKey = $('#toggleKey');
            const pasteHint = $('#pasteHint');
            const pasteFromClipboard = $('#pasteFromClipboard');
            const storeForm = $('#storeForm');

            const runTest = $('#runTest');
            const testBox = $('#testBox');
            const testMsg = $('#testMsg');
            const nextActions = $('#nextActions');
            const spin = $('#spin');

            // ====== hint UI ======
            function hint(cls, title, body, shake = false) {
                if (!pasteHint) return;
                pasteHint.style.display = 'block';
                pasteHint.className = 'hintBox ' + (cls || '');
                pasteHint.innerHTML = `
                    <div class="hintTitle">${title}</div>
                    <div class="hintBody">${body}</div>
                `;

                if (shake && apiKeyInput) {
                    apiKeyInput.classList.remove('shake');
                    // reflow
                    void apiKeyInput.offsetWidth;
                    apiKeyInput.classList.add('shake');
                }
            }

            function hideHint() {
                if (!pasteHint) return;
                pasteHint.style.display = 'none';
            }

            // ====== sanitize on submit ======
            if (storeForm && apiKeyInput) {
                storeForm.addEventListener('submit', () => {
                    apiKeyInput.value = (apiKeyInput.value || '')
                        .trim()
                        .replace(/[\r\n]+/g, '');
                });
            }

            // ====== realtime validation ======
            if (apiKeyInput) {
                apiKeyInput.addEventListener('input', () => {
                    const raw = (apiKeyInput.value || '');
                    const v = raw.trim();

                    if (!v) {
                        hideHint();
                        return;
                    }

                    // JSON誤貼り付け
                    if (v.startsWith('{') || v.includes('"client_id"') || v.includes('"private_key"')) {
                        hint('ng', '❌ それはAPIキーではなくJSONっぽい',
                            'AI Studioの「API key」1行だけをコピーして貼ってください。', true);
                        return;
                    }

                    // 改行
                    if (raw.includes('\n') || raw.includes('\r')) {
                        hint('warn', '⚠ 改行が混ざってる',
                            '改行を消して1行にしてください（この画面は保存時に改行を削除します）。', true);
                        return;
                    }

                    // 変な文字
                    if (!/^[A-Za-z0-9_\-\.]+$/.test(v)) {
                        hint('warn', '⚠ 余計な文字が混ざってるかも',
                            '先頭/末尾の空白、引用符、見えない文字に注意してください。', true);
                        return;
                    }

                    const last4 = v.slice(-4);
                    hint('ok', '✅ APIキー形式っぽい', `末尾4桁: ****${last4}\nこのまま保存できます。`);
                });

                apiKeyInput.addEventListener('paste', () => {
                    setTimeout(() => apiKeyInput.dispatchEvent(new Event('input')), 0);
                });
            }

            // ====== paste from clipboard (optional UX boost) ======
            if (pasteFromClipboard && apiKeyInput) {
                pasteFromClipboard.addEventListener('click', async () => {
                    try {
                        if (!navigator.clipboard?.readText) {
                            toast('このブラウザはクリップボード読み取りに非対応です');
                            return;
                        }
                        const text = await navigator.clipboard.readText();
                        if (!text) {
                            toast('クリップボードが空っぽでした');
                            return;
                        }
                        apiKeyInput.value = text;
                        apiKeyInput.dispatchEvent(new Event('input'));
                        apiKeyInput.focus();
                        toast('クリップボードから貼り付けました');
                    } catch (e) {
                        toast('貼り付けに失敗しました（権限/ブラウザ設定の可能性）');
                    }
                });
            }

            // ====== show/hide key with auto-hide ======
            let autoHideTimer = null;
            if (toggleKey && apiKeyInput) {
                toggleKey.addEventListener('click', () => {
                    const isHidden = (apiKeyInput.type === 'password');
                    apiKeyInput.type = isHidden ? 'text' : 'password';
                    toggleKey.textContent = (apiKeyInput.type === 'password') ? '👁 表示' : '🙈 隠す';

                    clearTimeout(autoHideTimer);

                    if (apiKeyInput.type === 'text') {
                        toast('APIキーを表示しました（数秒後に自動で隠します）');
                        autoHideTimer = setTimeout(() => {
                            apiKeyInput.type = 'password';
                            toggleKey.textContent = '👁 表示';
                            toast('APIキーを隠しました');
                        }, 6500);
                    } else {
                        toast('APIキーを隠しました');
                    }
                });
            }

            // ====== diagnose ======
            function actionBtn(text, url, primary = false) {
                const a = document.createElement('a');
                a.className = 'btn' + (primary ? ' btnPrimary' : '');
                a.target = '_blank';
                a.rel = 'noreferrer';
                a.href = url;
                a.textContent = text;
                return a;
            }

            function openResultBox() {
                if (!testBox) return;
                testBox.style.display = 'block';
                // ちょい派手に“出てくる”
                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && testBox.animate) {
                    testBox.animate([{
                        opacity: 0,
                        transform: 'translateY(10px) scale(.99)'
                    }, {
                        opacity: 1,
                        transform: 'translateY(0) scale(1)'
                    }], {
                        duration: 360,
                        easing: 'cubic-bezier(.2,.8,.2,1)'
                    });
                }
            }

            async function diagnose() {
                if (!runTest) return;

                openResultBox();
                if (testMsg) testMsg.textContent = '診断中…';
                if (nextActions) nextActions.innerHTML = '';

                runTest.disabled = true;
                runTest.setAttribute('aria-disabled', 'true');

                if (spin) spin.style.display = 'inline-block';

                try {
                    const res = await fetch(@json(route('settings.gemini.test')), {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({}),
                        credentials: 'same-origin',
                    });

                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        if (testMsg) testMsg.textContent = '失敗：' + (data.message || ('HTTP ' + res.status));
                        toast('診断に失敗しました');
                        return;
                    }

                    const cls = data.class || (data.ok ? 'ok' : 'unknown');
                    if (testMsg) testMsg.textContent = data.message || JSON.stringify(data, null, 2);

                    if (!nextActions) return;

                    // 次アクション（UX強めに）
                    if (cls === 'billing') {
                        nextActions.appendChild(actionBtn('💳 Billingを有効化する',
                            'https://ai.google.dev/gemini-api/docs/billing', true));
                        nextActions.appendChild(actionBtn('🚀 AI Studioへ戻る', 'https://aistudio.google.com/'));
                    } else if (cls === 'quota') {
                        nextActions.appendChild(actionBtn('💰 Pricing/上限を見る',
                            'https://ai.google.dev/gemini-api/docs/pricing', true));
                        nextActions.appendChild(actionBtn('💳 Billingを見る',
                            'https://ai.google.dev/gemini-api/docs/billing'));
                    } else if (cls === 'invalid') {
                        nextActions.appendChild(actionBtn('🚀 AI Studioでキーを作り直す',
                            'https://aistudio.google.com/', true));
                        nextActions.appendChild(actionBtn('📘 公式手順を見る',
                            'https://ai.google.dev/gemini-api/docs/api-key'));
                    } else if (cls === 'ok') {
                        nextActions.appendChild(actionBtn('💰 Pricingを確認',
                            'https://ai.google.dev/gemini-api/docs/pricing', true));
                        nextActions.appendChild(actionBtn('💳 Billingを確認',
                            'https://ai.google.dev/gemini-api/docs/billing'));
                    } else {
                        nextActions.appendChild(actionBtn('📘 Billing',
                            'https://ai.google.dev/gemini-api/docs/billing', true));
                        nextActions.appendChild(actionBtn('📘 Pricing',
                            'https://ai.google.dev/gemini-api/docs/pricing'));
                    }

                    toast('診断が完了しました');
                } catch (e) {
                    if (testMsg) testMsg.textContent = '例外：' + (e?.message || String(e));
                    toast('通信エラーが発生しました');
                } finally {
                    if (spin) spin.style.display = 'none';
                    runTest.disabled = false;
                    runTest.removeAttribute('aria-disabled');
                }
            }

            if (runTest) runTest.addEventListener('click', diagnose);

            // ちょい便利：入力中に Ctrl/Cmd+Enter で診断（キーある場合）
            document.addEventListener('keydown', (e) => {
                const isMac = navigator.platform.toLowerCase().includes('mac');
                const mod = isMac ? e.metaKey : e.ctrlKey;
                if (mod && e.key === 'Enter') {
                    if (runTest && !runTest.disabled) diagnose();
                }
            });
        })();
    </script>
</body>

</html>
