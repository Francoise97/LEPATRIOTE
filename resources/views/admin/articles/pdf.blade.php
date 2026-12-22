<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #2b2b2e;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #0a7a3f;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 24pt;
            color: #102018;
            margin-bottom: 10px;
        }
        .header .meta {
            font-size: 10pt;
            color: #6b756f;
        }
        .content {
            max-width: 100%;
            text-align: justify;
        }
        .content h2 {
            font-size: 16pt;
            color: #102018;
            margin: 20px 0 10px;
        }
        .content h3 {
            font-size: 14pt;
            color: #102018;
            margin: 15px 0 8px;
        }
        .content p {
            margin-bottom: 12px;
            text-indent: 20px;
        }
        .content p:first-of-type {
            text-indent: 0;
            font-weight: bold;
            font-size: 13pt;
        }
        .content img {
            max-width: 100%;
            height: auto;
            margin: 15px 0;
        }
        .content blockquote {
            margin: 15px 0;
            padding: 10px 20px;
            border-left: 4px solid #c8202f;
            background: #f6f8f6;
            font-style: italic;
        }
        .content ul, .content ol {
            margin: 10px 0 10px 30px;
        }
        .content li {
            margin-bottom: 5px;
        }
        .content a {
            color: #0a7a3f;
            text-decoration: none;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e4e8e5;
            text-align: center;
            font-size: 9pt;
            color: #6b756f;
        }
        .footer p {
            margin: 5px 0;
            text-indent: 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $article->title }}</h1>
        <div class="meta">
            @if($article->author)
                <p>Par {{ $article->author->name }}</p>
            @endif
            @if($article->category)
                <p>{{ $article->category->name }}</p>
            @endif
            @if($article->published_at)
                <p>{{ $article->published_at->translatedFormat('d F Y') }}</p>
            @endif
        </div>
    </div>

    <div class="content">
        {!! $article->content !!}
    </div>

    <div class="footer">
        <p>{{ config('site.name') }} — {{ config('site.url') }}</p>
        <p>Document généré le {{ now()->translatedFormat('d F Y à H:i') }}</p>
    </div>
</body>
</html>
