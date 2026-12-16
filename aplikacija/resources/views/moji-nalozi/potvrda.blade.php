<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Potvrda</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-lg bg-green-50 p-6 text-green-900">
                <h3 class="text-lg font-semibold">Izveštaj je predat.</h3>
                <p class="mt-2">Nalog za igrača {{ $nalog->igrac->ime }} {{ $nalog->igrac->prezime }} je završen.</p>
                <p>Status igrača je i dalje {{ $nalog->igrac->status }}.</p>
                <a href="{{ route('moji-nalozi.index') }}" class="mt-4 inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                    Nazad na naloge
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
