<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:0;background:#f6f8f6;font-family:Arial,Helvetica,sans-serif;color:#16201a;">
    <div style="max-width:600px;margin:0 auto;padding:32px 16px;">
        <div style="background:#ffffff;border:1px solid #e4e8e5;border-radius:16px;overflow:hidden;">
            <div style="padding:20px 28px;border-bottom:3px solid #0a7a3f;">
                <span style="font-size:20px;font-weight:900;letter-spacing:.5px;color:#16201a;">LE <span style="color:#0a7a3f;">PATRIOTE</span></span>
            </div>
            <div style="padding:28px;font-size:15px;line-height:1.75;color:#2f3a33;">
                {!! $bodyHtml !!}
            </div>
            <div style="padding:18px 28px;background:#f6f8f6;border-top:1px solid #e4e8e5;">
                <p style="margin:0 0 8px;font-size:12px;color:#2f3a33;">
                    <a href="{{ route('home') }}" style="color:#0a7a3f;font-weight:700;">Lire l’actualité sur {{ config('site.name') }}</a>
                </p>
                <p style="margin:0;font-size:11px;color:#6b756f;line-height:1.6;">
                    Vous recevez cet e-mail car vous êtes abonné à la newsletter de {{ config('site.name') }}.<br>
                    @if($unsubscribeUrl ?? null)
                        <a href="{{ $unsubscribeUrl }}" style="color:#0a7a3f;">Se désinscrire de la newsletter</a> — répondez à cet e-mail ou contactez-nous via le <a href="{{ url('/contact') }}" style="color:#0a7a3f;">formulaire de contact</a>.
                    @else
                        Pour vous désinscrire, répondez à cet e-mail ou contactez-nous via le <a href="{{ url('/contact') }}" style="color:#0a7a3f;">formulaire de contact</a>.
                    @endif
                </p>
            </div>
        </div>
    </div>
</body>
</html>
