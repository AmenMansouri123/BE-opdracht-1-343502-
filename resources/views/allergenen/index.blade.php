<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Overzicht Allergenen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">

                <h2 class="text-2xl font-bold mb-6">
                    Overzicht Allergenen
                </h2>

                <!-- Allergeen selecteren -->
                <form
                    action="{{ route('allergenen.index') }}"
                    method="GET"
                    class="flex items-center gap-4 mb-6"
                >

                    <label for="allergeen" class="font-semibold">
                        Allergeen:
                    </label>

                    <select
                        name="allergeen"
                        id="allergeen"
                        class="border-gray-300 rounded-lg"
                    >
                        <option value="">
                            Alle allergenen
                        </option>

                        @foreach ($allergenen as $allergeen)

                            <option
                                value="{{ $allergeen->Id }}"
                                @selected(request('allergeen') == $allergeen->Id)
                            >
                                {{ $allergeen->Naam }}
                            </option>

                        @endforeach

                    </select>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg"
                    >
                        Maak Selectie
                    </button>

                </form>

                <!-- Overzicht allergenen -->
                <div class="overflow-x-auto">

                    <table class="min-w-full border-collapse text-sm">

                        <thead>
                            <tr class="bg-gray-100">

                                <th class="border px-4 py-3 text-left">
                                    NaamProduct
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Naam Allergeen
                                </th>

                                <th class="border px-4 py-3 text-left">
                                    Omschrijving
                                </th>

                                <th class="border px-4 py-3 text-center">
                                    Aantal Aanwezig
                                </th>

                                <th class="border px-4 py-3 text-center">
                                    Info
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($producten as $product)

                                <tr class="hover:bg-blue-50">

                                    <td class="border px-4 py-3">
                                        {{ $product->Naam }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $product->Allergenen }}
                                    </td>

                                    <td class="border px-4 py-3">
                                        {{ $product->Omschrijving ?? '-' }}
                                    </td>

                                    <td class="border px-4 py-3 text-center">
                                        {{ $product->AantalAanwezig ?? '-' }}
                                    </td>

                                    <td class="border px-4 py-3 text-center">

                                        <a
                                            href="{{ route('allergenen.leverancier', $product->Id) }}"
                                            title="Leverancier informatie"
                                            class="inline-flex items-center justify-center w-9 h-9 bg-blue-100 text-blue-700 hover:bg-blue-600 hover:text-white rounded-lg font-bold text-xl"
                                        >
                                            ?
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="5"
                                        class="border px-4 py-6 text-center"
                                    >
                                        Geen producten met allergenen gevonden.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination: maximaal 4 producten -->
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

            </div>

        </div>
    </div>

</x-app-layout>
