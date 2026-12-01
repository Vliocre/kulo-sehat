<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Verifikasi Keamanan Helavio</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #F4FAF8;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 8px;
        }
        .wrap {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .notice {
            color: #526A65;
            font-size: 13px;
            text-align: center;
            padding: 12px;
        }
    </style>
    @if(!empty($siteKey))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body>
<div class="wrap">
    @if(!empty($siteKey))
        <div
            class="cf-turnstile"
            data-sitekey="{{ $siteKey }}"
            data-theme="light"
            data-action="register"
            data-callback="onTurnstileSuccess"
            data-expired-callback="onTurnstileExpired"
            data-error-callback="onTurnstileError"
        ></div>
    @else
        <p class="notice">Cloudflare Turnstile belum dikonfigurasi di server.</p>
    @endif
</div>
<script>
    function postToFlutter(payload) {
        if (window.TurnstileChannel && typeof window.TurnstileChannel.postMessage === 'function') {
            window.TurnstileChannel.postMessage(JSON.stringify(payload));
        }
    }
    function onTurnstileSuccess(token) {
        postToFlutter({ event: 'success', token: token });
    }
    function onTurnstileExpired() {
        postToFlutter({ event: 'expired', token: '' });
    }
    function onTurnstileError(code) {
        postToFlutter({ event: 'error', code: String(code || 'unknown') });
    }
</script>
</body>
</html>
