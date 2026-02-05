<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://telegram.org/js/telegram-web-app.js"></script>
    <title></title>
</head>
<body class="bg-gray-100 p-4">
<h1 class="text-2xl font-bold mb-6 text-center">Бджолиний список 🐝</h1>
<div class="grid gap-4">
    @foreach($wishes as $wish)
        <div class="bg-white p-4 rounded-3xl shadow-sm border border-yellow-100">
            <div class="flex justify-between items-center">
                <span class="font-bold text-gray-800 text-lg">{{ $wish->title }}</span>
                @if($wish->price)
                    <span class="text-yellow-600 font-black">{{ number_format($wish->price, 0) }} {{ $wish->currency }}</span>
                @endif
            </div>
        </div>
    @endforeach
</div>
<script>
    const tg = window.Telegram.WebApp;
    tg.ready();
    tg.expand();
</script>
</body>
</html>
