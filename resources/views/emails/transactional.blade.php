<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f6f8f6;font-family:Arial,Helvetica,sans-serif;color:#16201a;">
    <div style="max-width:560px;margin:0 auto;padding:32px 16px;">
        <div style="background:#ffffff;border:1px solid #e4e8e5;border-radius:16px;overflow:hidden;">
            <div style="padding:20px 28px;border-bottom:3px solid #c8202f;">
                <span style="font-size:20px;font-weight:900;letter-spacing:.5px;color:#16201a;">LE <span style="color:#0a7a3f;">PATRIOTE</span></span>
            </div>
            <div style="padding:28px;">
                <h1 style="margin:0 0 16px;font-size:20px;color:#16201a;">{{ $heading }}</h1>
                @foreach($lines as $line)
                    <p style="margin:0 0 12px;font-size:14px;line-height:1.7;color:#2f3a33;">{{ $line }}</p>
                @endforeach
                @if($actionUrl && $actionText)
                    <p style="margin:24px 0 8px;">
                        <a href="{{ $actionUrl }}" style="display:inline-block;padding:12px 26px;border-radius:999px;background:linear-gradient(135deg,#c8202f,#a21826);color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;">{{ $actionText }}</a>
                    </p>
                @endif
            </div>
            <div style="padding:18px 28px;background:#f6f8f6;border-top:1px solid #e4e8e5;">
                <p style="margin:0;font-size:11px;color:#6b756f;line-height:1.6;">
                    {{ config('site.name') }} — {{ config('app.url') }}<br>
                    Vous recevez cet e-mail car vous avez interagi avec notre site. Conformément à notre <a href="{{ url('/confidentialite') }}" style="color:#0a7a3f;">politique de confidentialité</a>, vous pouvez demander la suppression de vos données via le <a href="{{ url('/contact') }}" style="color:#0a7a3f;">formulaire de contact</a>.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
