<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Klubovi</h2>
            <a href="{{ route('klubovi.create') }}" class="text-sm text-indigo-600">Novi klub</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Naziv</th>
                            <th class="px-4 py-3">Grad</th>
                            <th class="px-4 py-3">Država</th>
                            <th class="px-4 py-3">Igrači</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($klubovi as $klub)
                            <tr class="border-t border-gray-100">
                                <td class="px-4 py-3"><a class="text-indigo-700" href="{{ route('klubovi.show', $klub) }}">{{ $klub->naziv }}</a></td>
                                <td class="px-4 py-3">{{ $klub->grad }}</td>
                                <td class="px-4 py-3">{{ $klub->drzava }}</td>
                                <td class="px-4 py-3">{{ $klub->igraci_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
