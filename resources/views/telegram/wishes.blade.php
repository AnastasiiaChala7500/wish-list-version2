<x-guest-layout>
    <div class="py-4 px-2 min-h-screen bg-gray-100">
        <h1 class="text-xl font-bold mb-4 px-2 text-gray-800">Мої бажання 🐝</h1>

        <div class="space-y-3">
            @foreach($wishes as $wish)
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg text-gray-900">{{ $wish->title }}</h3>
                            @if($wish->price)
                                <p class="text-indigo-600 font-semibold">{{ number_format($wish->price, 0) }} {{ $wish->currency }}</p>
                            @endif
                        </div>
                        @if($wish->source_url)
                            <a href="{{ $wish->source_url }}" target="_blank" class="text-blue-500">
                                🔗
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script src="https://telegram.org/js/telegram-web-app.js"></script>
    <script>
        window.Telegram.WebApp.ready();
        window.Telegram.WebApp.expand();
    </script>
</x-guest-layout>
