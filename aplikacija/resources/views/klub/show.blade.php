<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $klub->naziv }}</h2>
            <a href="{{ route('klubovi.edit', $klub) }}" class="text-sm text-indigo-600">Izmeni</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p>{{ $klub->grad }}, {{ $klub->drzava }}</p>
                <ul class="mt-3 text-sm text-gray-700">
                    @forelse ($klub->igraci as $igrac)
                        <li><a class="text-indigo-700" href="{{ route('igraci.show', $igrac) }}">{{ $igrac->ime }} {{ $igrac->prezime }}</a> · {{ $igrac->status }}</li>
                    @empty
                        <li>Nema igrača.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
