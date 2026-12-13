
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Overzicht Leverancier gegevens
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <h2 class="text-2xl font-bold mb-6">
                    Overzicht Leverancier gegevens
                </h2>

                <div class="overflow-x-auto">

                    <table class="min-w-full border-collapse text-sm">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border px-4 py-3 text-left">
                                    Naam Leverancier
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Contactpersoon
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Mobiel
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Stad
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Straat
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Huisnummer
                                </th>

                            </tr>
                        </thead>

                        <tbody>
                            <tr>

                                <td class="border px-4 py-3">
                                    {{ $leverancier->Naam }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $leverancier->ContactPersoon }}
                                </td>

                                <td class="border px-4 py-3">
                                    {{ $leverancier->Mobiel }}
                                </td>

                                @if ($geenAdres)

                                    <td
                                        colspan="3"
                                        class="border px-4 py-3 text-center"
                                    >
                                        Er zijn geen adresgegevens bekend
                                    </td>

                                @else

                                    <td class="border px-4 py-3">
                                        {{ $leverancier->Stad }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $leverancier->Straat }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $leverancier->Huisnummer }}
                                    </td>

                                @endif

                            </tr>
                        </tbody>

                    </table>

                </div>

                <div class="mt-6">
                    <a
                        href="{{ route('allergenen.index') }}"
                        class="text-blue-600 underline"
                    >
                        Terug naar Overzicht Allergenen
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
