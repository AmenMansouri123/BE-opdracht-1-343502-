
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Overzicht geleverde producten
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Overzicht geleverde producten
                </h2>

                <!-- Periode selecteren -->
                <form
                    action="{{ route('geleverde-producten.index') }}"
                    method="GET"
                    class="flex flex-wrap items-end gap-4 mb-8"
                >

                    <!-- Startdatum -->
                    <div>
                        <label
                            for="startdatum"
                            class="block font-semibold mb-2"
                        >
                            Startdatum
                        </label>

                        <input
                            type="date"
                            id="startdatum"
                            name="startdatum"
                            value="{{ old('startdatum', $startdatum) }}"
                            class="border-gray-300 rounded-lg"
                            required
                        >

                        @error('startdatum')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Einddatum -->
                    <div>
                        <label
                            for="einddatum"
                            class="block font-semibold mb-2"
                        >
                            Einddatum
                        </label>

                        <input
                            type="date"
                            id="einddatum"
                            name="einddatum"
                            value="{{ old('einddatum', $einddatum) }}"
                            class="border-gray-300 rounded-lg"
                            required
                        >

                        @error('einddatum')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Maak Selectie knop -->
                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center
                                   min-h-[42px] px-6 py-2
                                   bg-blue-600 hover:bg-blue-700
                                   text-white font-semibold
                                   border border-blue-700
                                   rounded-lg shadow-sm
                                   cursor-pointer transition-colors"
                            style="background-color: #2563eb; color: #ffffff;"
                        >
                            Maak Selectie
                        </button>
                    </div>

                </form>

                <!-- Overzicht geleverde producten -->
                @if ($geenLeveringen)

                    <div class="border border-gray-300 rounded-lg p-5 text-center mb-5">
                        Er zijn geen leveringen geweest van producten in deze periode
                    </div>

                @elseif ($startdatum && $einddatum)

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
                                        Productnaam
                                    </th>

                                    <th class="border px-4 py-3 text-center">
                                        Totaal geleverd
                                    </th>

                                    <th class="border px-4 py-3 text-center">
                                        Specificatie
                                    </th>

                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($producten as $product)

                                    <tr class="hover:bg-blue-50">

                                        <td class="border px-4 py-3">
                                            {{ $product->NaamLeverancier }}
                                        </td>

                                        <td class="border px-4 py-3">
                                            {{ $product->ContactPersoon }}
                                        </td>

                                        <td class="border px-4 py-3">
                                            {{ $product->Productnaam }}
                                        </td>

                                        <td class="border px-4 py-3 text-center">
                                            {{ $product->TotaalGeleverd }}
                                        </td>

                                        <td class="border px-4 py-3 text-center">

                                            <a
                                                href="{{ route('geleverde-producten.specificatie', [
                                                    'leverancierId' => $product->LeverancierId,
                                                    'productId' => $product->ProductId,
                                                    'startdatum' => $startdatum,
                                                    'einddatum' => $einddatum
                                                ]) }}"
                                                title="Bekijk specificatie"
                                                class="inline-flex items-center justify-center
                                                       w-9 h-9
                                                       bg-blue-100 text-blue-700
                                                       hover:bg-blue-600 hover:text-white
                                                       rounded-lg text-xl font-bold"
                                            >
                                                ?
                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <!-- Pagination -->
                    <div class="flex items-center gap-4 mt-6">

                        @if ($producten->onFirstPage())

                            <span class="text-gray-400">
                                Vorige
                            </span>

                        @else

                            <a
                                href="{{ $producten->previousPageUrl() }}"
                                class="text-blue-600 underline"
                            >
                                Vorige
                            </a>

                        @endif

                        <span>
                            Pagina {{ $producten->currentPage() }}
                            van {{ $producten->lastPage() }}
                        </span>

                        @if ($producten->hasMorePages())

                            <a
                                href="{{ $producten->nextPageUrl() }}"
                                class="text-blue-600 underline"
                            >
                                Volgende
                            </a>

                        @else

                            <span class="text-gray-400">
                                Volgende
                            </span>

                        @endif

                    </div>

                @endif

                <!-- Home knop -->
                <div class="flex justify-end mt-8">

                    <a
                        href="{{ route('dashboard') }}"
                        class="bg-gray-700 hover:bg-gray-800
                               text-white px-6 py-2 rounded-lg"
                    >
                        Home
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
