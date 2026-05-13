<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'مجله دانایی')</title>
    <meta name="description" content="@yield('meta_description', 'مقالات الهام‌بخش درباره تکنولوژی، زندگی و فرهنگ')">

    {{-- استایل اصلی --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    {{-- فونت فارسی (مثلاً Vazirmatn) --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=vazirmatn:400,500,700&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            background: #f5f7fa;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        a {
            color: #0066cc;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        header,
        footer {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            margin-bottom: 1.5rem;
        }

        main {
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 1.5rem;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 1rem auto;
        }        

        .card:hover {
            transform: translateY(-3px);
        }

        .ads {
            background: #fffbe6;
            border: 1px solid #ffe58f;
            border-radius: 8px;
            padding: 0.8rem;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="container">
        @include('partials.header')

        <main>
            <section>
                @yield('content')
            </section>

            <aside>
                @include('partials.sidebar')
            </aside>
        </main>

        @include('partials.footer')
    </div>

    @stack('scripts')
</body>

</html>
