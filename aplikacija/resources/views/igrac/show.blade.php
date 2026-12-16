<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $igrac->ime }} {{ $igrac->prezime }}</h2>
            <a href="{{ route('igraci.edit', $igrac) }}" class="text-sm text-indigo-600">Izmeni podatke</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-800">{{ $igrac->pozicija }} · {{ $igrac->klub->naziv }}, {{ $igrac->klub->grad }}</p>
                <p class="mt-1 text-gray-800">Status: <span class="font-medium">{{ $igrac->status }}</span></p>
                @if ($igrac->razlog_statusa)
                    <p class="mt-1 text-sm text-gray-500">{{ $igrac->razlog_statusa }} · {{ $igrac->datum_statusa?->format('j.n.Y.') }}</p>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-medium text-gray-900 mb-3">Izveštaji</h3>
                @php $podneti = $igrac->izvestaji->where('stanje', 'podnet'); @endphp
                @if ($podneti->isEmpty())
                    <p class="text-sm text-gray-500">Nema podnetog izveštaja. Nacrt se ne računa za odluku.</p>
                @else
                    <ul class="space-y-3 text-sm text-gray-700">
                        @foreach ($podneti as $izvestaj)
                            <li class="border border-gray-100 rounded-md p-3">
                                <div class="font-medium">{{ $izvestaj->nalog->skaut->name }} · {{ $izvestaj->nalog->tip }} · {{ $izvestaj->datum_predaje?->format('j.n.Y.') }}</div>
                                <div>Ocene: tehnika {{ $izvestaj->tehnika ?? '—' }}, taktika {{ $izvestaj->taktika ?? '—' }}, fizika {{ $izvestaj->fizika ?? '—' }}, karakter {{ $izvestaj->karakter ?? '—' }}</div>
                                <div>Preporuka: {{ $izvestaj->preporuka }}</div>
                                @if ($izvestaj->utisak)<div class="mt-1">{{ $izvestaj->utisak }}</div>@endif
                                @if ($izvestaj->snimak)<div class="mt-1">{{ $izvestaj->snimak }}</div>@endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-medium text-gray-900 mb-3">Nalozi</h3>
                <ul class="space-y-2 text-sm">
                    @forelse ($igrac->nalozi as $nalog)
                        <li class="flex items-center justify-between gap-3 border border-gray-100 rounded-md p-3">
                            <div>
                                {{ $nalog->skaut->name }} · {{ $nalog->tip }} · rok {{ $nalog->rok->format('j.n.Y.') }} · {{ $nalog->stanje }}
                                @if ($nalog->stanje === 'otvoren' && $nalog->rok->lt(today()))
                                    <span class="ml-2 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-800">rok prošao</span>
                                @endif
                            </div>
                            @if ($nalog->stanje === 'otvoren')
                                <form method="POST" action="{{ route('nalozi.otkazi', $nalog) }}">
                                    @csrf
                                    <x-secondary-button type="submit">Otkaži</x-secondary-button>
                                </form>
                            @endif
                        </li>
                    @empty
                        <li class="text-gray-500">Nema naloga.</li>
                    @endforelse
                </ul>
                <x-input-error :messages="$errors->get('nalog')" class="mt-2" />
            </div>

            @if (in_array($igrac->status, \App\Models\Igrac::STATUSI_ZA_NALOG, true))
                <form method="POST" action="{{ route('igraci.nalozi.store', $igrac) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                    @csrf
                    <h3 class="font-medium text-gray-900">Novi nalog</h3>
                    <div>
                        <x-input-label for="tip" value="Tip" />
                        <select id="tip" name="tip" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="teren" @selected(old('tip', 'teren') === 'teren')>teren</option>
                            <option value="video" @selected(old('tip') === 'video')>video</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="skaut_id" value="Skaut" />
                        <select id="skaut_id" name="skaut_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach ($skautovi as $skaut)
                                <option value="{{ $skaut->id }}" @selected((string) old('skaut_id') === (string) $skaut->id)>{{ $skaut->name }} ({{ $skaut->uloga }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('skaut_id')" class="mt-1" />
                        <x-input-error :messages="$errors->get('igrac_id')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="rok" value="Rok" />
                        <x-text-input id="rok" name="rok" type="date" class="mt-1 block w-full" :value="old('rok')" required />
                        <x-input-error :messages="$errors->get('rok')" class="mt-1" />
                    </div>
                    <x-primary-button>Otvori nalog</x-primary-button>
                </form>
            @else
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-600">
                    Za status {{ $igrac->status }} nalog se ne otvara.
                </div>
            @endif

            @if ($podneti->isNotEmpty() && $igrac->dozvoljeniPrelazi() !== [])
                <form method="POST" action="{{ route('igraci.odluka', $igrac) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                    @csrf
                    <h3 class="font-medium text-gray-900">Odluka</h3>
                    <div>
                        <x-input-label for="status" value="Novi status" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @foreach ($igrac->dozvoljeniPrelazi() as $status)
                                <option value="{{ $status }}" @selected(old('status') === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="razlog_statusa" value="Razlog" />
                        <textarea id="razlog_statusa" name="razlog_statusa" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>{{ old('razlog_statusa') }}</textarea>
                        <x-input-error :messages="$errors->get('razlog_statusa')" class="mt-1" />
                    </div>
                    <x-primary-button>Potvrdi odluku</x-primary-button>
                </form>
            @elseif (! $igrac->imaPodnetIzvestaj())
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-600">
                    Promena statusa nije ponuđena. Još se čeka podnet izveštaj.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
