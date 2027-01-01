{{-- Shown when something is wrong, so it needs nothing: no database, no design files, no session. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; background: #0b1630; color: #fff; font: 1.0625rem/1.6 "Hanken Grotesk", system-ui, "Segoe UI", Tahoma, sans-serif; text-align: center; }
        main { max-width: 32rem; }
        h1 { font: 500 2rem/1.2 Newsreader, Georgia, serif; }
        p { margin-top: .75rem; color: #c9d3e8; }
        [dir=rtl] { margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgb(255 255 255 / .15); }
        [dir=rtl] h1 { font-family: "IBM Plex Sans Arabic", Tahoma, sans-serif; font-weight: 600; font-size: 1.625rem; }
        a { display: inline-block; margin-top: 2.25rem; padding: .75rem 1.75rem; border-radius: .625rem; background: #ecd08f; color: #0b1630; font-weight: 600; text-decoration: none; }
        a:focus-visible { outline: 3px solid #fff; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <div lang="ar" dir="rtl">
            <h1>{{ $titleAr }}</h1>
            <p>{{ $textAr }}</p>
        </div>
        <a href="{{ $retry ?? false ? '' : url('/') }}">{{ $retry ?? false ? 'Try again · حاول مرة أخرى' : 'Go to the expo · إلى المعرض' }}</a>
    </main>
</body>
</html>
