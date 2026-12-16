@php
    $v = fn (string $polje) => old($polje, $izvestaj?->$polje);
    $datum = old('datum_utakmice', $izvestaj?->datum_utakmice?->format('Y-m-d'));
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Izveštaj</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="font-medium text-gray-900">{{ $nalog->igrac->ime }} {{ $nalog->igrac->prezime }}</div>
                <div class="text-sm text-gray-500">
                    {{ $nalog->igrac->pozicija }} · {{ $nalog->igrac->klub->naziv }}, {{ $nalog->igrac->klub->grad }}
                    · status {{ $nalog->igrac->status }} · {{ $nalog->tip }} · rok {{ $nalog->rok->format('j.n.Y.') }}
                </div>
                @if ($nalog->rok->lt(today()))
                    <p class="mt-2 text-sm text-amber-700">Rok je prošao. Predaja i dalje može da se pošalje.</p>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-medium text-gray-900 mb-2">Raniji izveštaji</h3>
                @if ($raniji->isEmpty())
                    <p class="text-sm text-gray-500">Ranijih izveštaja nema.</p>
                @else
                    <ul class="space-y-2 text-sm text-gray-700">
                        @foreach ($raniji as $ranijiIzvestaj)
                            <li>
                                {{ $ranijiIzvestaj->nalog->skaut->name }},
                                {{ $ranijiIzvestaj->nalog->tip }},
                                {{ $ranijiIzvestaj->datum_predaje?->format('j.n.Y.') }},
                                preporuka {{ $ranijiIzvestaj->preporuka }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <form method="POST" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                @csrf

                @if ($nalog->tip === 'teren')
                    <div>
                        <x-input-label for="protivnik" value="Protivnik" />
                        <x-text-input id="protivnik" name="protivnik" class="mt-1 block w-full" :value="$v('protivnik')" />
                        <x-input-error :messages="$errors->get('protivnik')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="datum_utakmice" value="Datum utakmice" />
                        <x-text-input id="datum_utakmice" name="datum_utakmice" type="date" class="mt-1 block w-full" :value="$datum" />
                        <x-input-error :messages="$errors->get('datum_utakmice')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="takmicenje" value="Takmičenje" />
                        <x-text-input id="takmicenje" name="takmicenje" class="mt-1 block w-full" :value="$v('takmicenje')" />
                        <x-input-error :messages="$errors->get('takmicenje')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="utisak" value="Utisak" />
                        <textarea id="utisak" name="utisak" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $v('utisak') }}</textarea>
                        <x-input-error :messages="$errors->get('utisak')" class="mt-1" />
                    </div>
                @else
                    <div>
                        <x-input-label for="snimak" value="Snimak" />
                        <x-text-input id="snimak" name="snimak" class="mt-1 block w-full" :value="$v('snimak')" />
                        <p class="mt-1 text-xs text-gray-500">Koja utakmica, i da li je gledan ceo meč ili isečci.</p>
                        <x-input-error :messages="$errors->get('snimak')" class="mt-1" />
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach (['tehnika' => 'Tehnika', 'taktika' => 'Taktika', 'fizika' => 'Fizika', 'karakter' => 'Karakter'] as $polje => $naziv)
                        <div>
                            <x-input-label :for="$polje" :value="$naziv" />
                            <select id="{{ $polje }}" name="{{ $polje }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">—</option>
                                @for ($ocena = 1; $ocena <= 5; $ocena++)
                                    <option value="{{ $ocena }}" @selected((string) $v($polje) === (string) $ocena)>{{ $ocena }}</option>
                                @endfor
                            </select>
                            @if ($polje === 'karakter' && $nalog->tip === 'video')
                                <p class="mt-1 text-xs text-gray-500">Nije obavezno.</p>
                            @endif
                            <x-input-error :messages="$errors->get($polje)" class="mt-1" />
                        </div>
                    @endforeach
                </div>

                <div>
                    <x-input-label for="prednosti" value="Prednosti" />
                    <textarea id="prednosti" name="prednosti" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $v('prednosti') }}</textarea>
                </div>
                <div>
                    <x-input-label for="mane" value="Mane" />
                    <textarea id="mane" name="mane" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Nije obavezno">{{ $v('mane') }}</textarea>
                </div>

                <fieldset>
                    <legend class="text-sm font-medium text-gray-700">Preporuka</legend>
                    <div class="mt-2 space-y-1">
                        @foreach (\App\Models\Izvestaj::PREPORUKE as $preporuka)
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="radio" name="preporuka" value="{{ $preporuka }}" @checked($v('preporuka') === $preporuka)>
                                {{ $preporuka }}
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('preporuka')" class="mt-1" />
                    <x-input-error :messages="$errors->get('nalog')" class="mt-1" />
                </fieldset>

                <div class="flex items-center gap-3">
                    <x-primary-button formaction="{{ route('moji-nalozi.predaj', $nalog) }}">Predaj</x-primary-button>
                    <x-secondary-button type="submit" formaction="{{ route('moji-nalozi.nacrt', $nalog) }}">Sačuvaj nacrt</x-secondary-button>
                    <a href="{{ route('moji-nalozi.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Odustani</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
