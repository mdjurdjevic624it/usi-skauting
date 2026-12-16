<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Igrači</h2>
            <a href="{{ route('igraci.create') }}" class="text-sm text-indigo-600">Novi igrač</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Igrač</th>
                            <th class="px-4 py-3">Klub</th>
                            <th class="px-4 py-3">Pozicija</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($igraci as $igrac)
                            <tr class="border-t border-gray-100">
                                <td class="px-4 py-3">
                                    <a href="{{ route('igraci.show', $igrac) }}" class="font-medium text-indigo-700">{{ $igrac->ime }} {{ $igrac->prezime }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $igrac->klub->naziv }}</td>
                                <td class="px-4 py-3">{{ $igrac->pozicija }}</td>
                                <td class="px-4 py-3">{{ $igrac->status }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-6 text-gray-500" colspan="4">Nema igrača u evidenciji.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
