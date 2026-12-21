
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Specificatie geleverde producten
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Specificatie geleverde producten
                </h2>

                <!-- Productgegevens volgens Wireframe-03 -->
                <div class="mb-6">

                    <p class="mb-2">
                        <strong>Startdatum:</strong>
                        {{ \Carbon\Carbon::parse($startdatum)->format('d-m-Y') }}
                    </p>

                    <p class="mb-2">
                        <strong>Einddatum:</strong>
                        {{ \Carbon\Carbon::parse($einddatum)->format('d-m-Y') }}
                    </p>

                    <p class="mb-2">
                        <strong>Productnaam:</strong>
                        {{ $product->Naam }}
                    </p>

                    <p class="mb-2">
                        <strong>Allergenen:</strong>
                        {{ $allergenen ?: 'Geen allergenen bekend' }}
                    </p>

                </div>

                <!-- Leveringsspecificatie -->
                <div class="overflow-x-auto">

                    <table class="border-collapse text-sm">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border px-4 py-3 text-left">
                                    Datum levering
                                </th>

                                <th class="border px-4 py-3 text-center">
                                    Aantal
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($leveringen as $levering)

                                <tr class="hover:bg-blue-50">

                                    <td class="border px-4 py-3">
                                        {{ \Carbon\Carbon::parse($levering->DatumLevering)->format('d-m-Y') }}
                                    </td>

                                    <td class="border px-4 py-3 text-center">
                                        {{ $levering->Aantal }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- Terugknop -->
                <div class="flex justify-end mt-8">

                    <a
                        href="{{ route('geleverde-producten.index', [
                            'startdatum' => $startdatum,
                            'einddatum' => $einddatum
                        ]) }}"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-2 rounded-lg"
                    >
                        Terug
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
