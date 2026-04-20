<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-green-700">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="bg-green-600 text-white p-5 rounded-lg">
            <h1 class="text-2xl font-bold">Admin Panel</h1>
            <p class="text-sm">Manage crop data and review system activity.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Total Crops</p>
                <p class="mt-2 text-3xl font-bold text-green-700">{{ $crops->count() }}</p>
            </div>
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Rising Crops</p>
                <p class="mt-2 text-3xl font-bold text-blue-700">{{ $crops->where('status', 'Rising')->count() }}</p>
            </div>
            <div class="rounded-lg bg-white p-5 shadow">
                <p class="text-sm text-gray-500">Falling Crops</p>
                <p class="mt-2 text-3xl font-bold text-red-600">{{ $crops->where('status', 'Falling')->count() }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Crop Records</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">Crop</th>
                            <th class="px-4 py-3">Price</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Demand</th>
                            <th class="px-4 py-3">Yield</th>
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
                                <td class="px-4 py-3">{{ $crop->yield_estimate }} tons</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>
