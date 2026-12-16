<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Moji nalozi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-sm text-gray-500 mb-4">Otvoreni nalozi dodeljeni tebi.</p>

                @if ($nalozi->isEmpty())
                    <p class="text-gray-700">Nema otvorenih naloga.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($nalozi as $nalog)
                            <div class="flex items-center justify-between gap-4 border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                                        {{ mb_strtoupper(mb_substr($nalog->igrac->ime, 0, 1).mb_substr($nalog->igrac->prezime, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $nalog->igrac->ime }} {{ $nalog->igrac->prezime }}</div>
                                        <div class="text-sm text-gray-500">
                                            {{ $nalog->igrac->pozicija }} · {{ $nalog->igrac->klub->naziv }} · {{ $nalog->tip }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="text-right text-sm text-gray-500">
                                        Rok {{ $nalog->rok->format('j.n.Y.') }}
                                        @if ($nalog->rok->lt(today()))
                                            <div class="mt-1 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-800">rok prošao</div>
                                        @endif
                                    </div>
                                    <a href="{{ route('moji-nalozi.edit', $nalog) }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                                        Otvori
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
