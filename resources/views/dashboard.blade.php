<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-green-700">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">

        <div class="bg-green-600 text-white p-5 rounded-lg">
            <h1 class="text-2xl font-bold">Agriculture Trends</h1>
            <p class="text-sm">Browse the latest crop prices and market trends.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-sm text-gray-500">Total Crops</p>
                <p class="mt-2 text-3xl font-bold text-green-600">{{ $crops->count() }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-sm text-gray-500">Rising Trends</p>
                <p class="mt-2 text-3xl font-bold text-green-600">{{ $crops->where('status', 'Rising')->count() }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-sm text-gray-500">Falling Trends</p>
                <p class="mt-2 text-3xl font-bold text-red-600">{{ $crops->where('status', 'Falling')->count() }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Crop Records</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Crop</th>
                            <th class="px-4 py-3 text-left">Price</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Demand</th>
                            <th class="px-4 py-3 text-left">Yield</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($crops as $crop)
                            <tr class="border-b last:border-b-0">
                                <td class="px-4 py-3">{{ $crop->name }}</td>
                                <td class="px-4 py-3">₱{{ $crop->price }}</td>
                                <td class="px-4 py-3 {{ $crop->status === 'Rising' ? 'text-green-600' : ($crop->status === 'Falling' ? 'text-red-500' : 'text-yellow-500') }}">
                                    {{ $crop->status }}
                                </td>
                                <td class="px-4 py-3">{{ $crop->demand }}%</td>
                                <td class="px-4 py-3">{{ $crop->yield_estimate }} tons</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                    No crop records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>