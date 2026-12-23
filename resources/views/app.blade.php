<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Inline script to detect system dark mode preference and apply it immediately --}}
    <script>
        (function () {
            const appearance = '{{ $appearance ?? "system" }}';

            if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    {{-- Inline style to set the HTML background color based on our theme in app.css --}}
    <style>
        html {
            background-color: oklch(1 0 0);
        }

        html.dark {
            background-color: oklch(0.145 0 0);
        }
    </style>

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/logo.png" sizes="any" type="image/png">
    <link rel="apple-touch-icon" href="/logo.png">

    <meta name="description"
        content="Countin Cookies helps you understand your income, spending, recurring charges, and financial trends with clear, powerful insights. Countin Cookies gives you clear financial insights with income tracking, spending analysis, recurring charge detection, and monthly trend visualization." />
    <meta name="keywords"
        content="finance app, budgeting, spending tracker, recurring charges, financial insights, money management, fintech" />
    <meta name="author" content="Countin Cookies" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="Countin Cookies - Financial Clarity Made Simple" />
    <meta property="og:description"
        content="Connect your accounts and unlock powerful financial insights with income tracking, spending analysis, recurring charge detection, and monthly trend visualization." />
    <meta property="og:image" content="/logo.png" />
    <meta property="og:url" content="https://countincookies.com" />
    <meta property="og:site_name" content="Countin Cookies" />

    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:locale" content="en_US" />

    <meta property="og:image" content="/logo-square.png" />
    <meta property="og:type" content="article" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Countin Cookies - Financial Clarity Made Simple" />
    <meta name="twitter:description"
        content="Track your money, understand your trends, and gain clarity with Countin Cookies." />
    <meta name="twitter:image" content="/logo.png" />



    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', "resources/js/app.ts"])
    
</head>

<body class="font-sans antialiased">
    <div id="app"></div>
</body>

</html>