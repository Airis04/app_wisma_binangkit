<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Sukses - Wisma Binangkit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
        .success-animation {
            animation: successPulse 2s ease-in-out infinite;
        }
        @keyframes successPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-emerald-100 dark:from-gray-900 dark:to-gray-800 min-h-screen flex items-center justify-center p-4">
    <div class="fade-in max-w-md w-full bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 text-center">
        <!-- Success Icon -->
        <div class="success-animation mb-6">
            <div class="mx-auto w-20 h-20 sm:w-24 sm:h-24 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <!-- Success Message -->
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-3">
            Pembayaran Berhasil!
        </h1>
        
        <p class="text-gray-600 dark:text-gray-300 mb-6 text-sm sm:text-base">
            Terima kasih! Booking Anda telah dikonfirmasi.<br>
            Silakan cek email untuk detail reservasi.
        </p>

        <!-- Order Info (if available) -->
        @if(request('order_id'))
        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 mb-6">
            <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mb-1">Order ID</p>
            <p class="font-semibold text-gray-800 dark:text-white text-sm sm:text-base">{{ request('order_id') }}</p>
        </div>
        @endif

        <!-- Transaction Status -->
        @if(request('transaction_status'))
        <div class="mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium
                @if(request('transaction_status') == 'settlement' || request('transaction_status') == 'capture')
                    bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                @elseif(request('transaction_status') == 'pending')
                    bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                @else
                    bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                @endif
            ">
                Status: {{ ucfirst(str_replace('_', ' ', request('transaction_status'))) }}
            </span>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="space-y-3">
            <a href="http://localhost:45369/#/" class="block w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 text-sm sm:text-base">
                Kembali ke Beranda
            </a>
            <a href="http://localhost:45369/#/my-bookings" class="block w-full bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-semibold py-3 px-6 rounded-xl transition duration-200 text-sm sm:text-base">
                Lihat Booking Saya
            </a>
        </div>

        <!-- Footer Note -->
        <p class="mt-6 text-xs text-gray-400 dark:text-gray-500">
            Butuh bantuan? Hubungi kami di support@wismabinangkit.com
        </p>
    </div>
</body>
</html>
