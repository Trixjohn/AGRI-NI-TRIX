<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Data | Agriculture Trends</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-green-50 text-gray-900">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <header class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-green-700">Agriculture Trends Viewer</h1>
                <p class="mt-2 text-gray-600">Public view-only dashboard for crop prices and market data.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="/" class="px-4 py-2 rounded bg-white border border-gray-300 text-gray-700">Home</a>
                <a href="/login" class="px-4 py-2 rounded bg-green-600 text-white">Login</a>
            </div>
        </header>

        <section class="grid gap-4 md:grid-cols-3 mb-6">
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Available Crops</p>
                <p class="mt-2 text-3xl font-bold text-green-700">{{ $crops->count() }}</p>
            </div>
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Rising Prices</p>
                <p class="mt-2 text-3xl font-bold text-green-700">{{ $crops->where('status', 'Rising')->count() }}</p>
            </div>
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Falling Prices</p>
                <p class="mt-2 text-3xl font-bold text-green-700">{{ $crops->where('status', 'Falling')->count() }}</p>
            </div>
        </section>

        <section class="rounded-lg bg-white p-5 shadow mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Crop Price Trends</h2>
                    <p class="text-sm text-gray-500">All information is read-only for public users.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">View only</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">Crop</th>
                            <th class="px-4 py-3">Price</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Demand</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($crops as $crop)
                            <tr class="border-b last:border-b-0">
                                <td class="px-4 py-3">{{ $crop->name }}</td>
                                <td class="px-4 py-3">{{ $crop->price }}</td>
                                <td class="px-4 py-3 {{ $crop->status === 'Rising' ? 'text-green-600' : ($crop->status === 'Falling' ? 'text-red-500' : 'text-yellow-500') }}">
                                    {{ $crop->status }}
                                </td>
                                <td class="px-4 py-3">{{ $crop->demand }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg bg-white p-5 shadow">
            <h2 class="text-xl font-semibold text-gray-900 mb-3">Viewer Notes</h2>
            <p class="text-gray-600">This page is intended for users who should only read data without editing. To make it interactive later, you can add filtered query results or charts here.</p>
        </section>
    </div>
</body>
</html>
