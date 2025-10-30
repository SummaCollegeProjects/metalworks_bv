<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Leveranciers — {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-between">
                <h1 class="text-2xl font-semibold text-slate-900">Leveranciers</h1>
                <a href="{{ route('vendors.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-md shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                    Nieuwe leverancier
                </a>
            </div>
        </header>

        <main class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                        <div>
                            <p class="text-sm text-slate-600">Overzicht van alle leveranciers in het systeem.</p>
                        </div>
                        <div class="w-full sm:w-64">
                            <label for="search" class="sr-only">Zoeken</label>
                            <div class="relative">
                                <input id="search" name="search" type="search" placeholder="Zoek op naam, contact of e-mail" class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-md bg-white text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($vendors->isEmpty())
                        <div class="py-12 text-center">
                            <p class="text-lg font-medium text-slate-700">Geen leveranciers gevonden.</p>
                            <p class="mt-3 text-sm text-slate-500">Klik op "Nieuwe leverancier" om de eerste leverancier toe te voegen.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nr</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Bedrijfsnaam</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Contactpersoon</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Email</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Telefoon</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Adres</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-100">
                                    @foreach($vendors as $vendor)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $vendor->leveranciersnummer }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-slate-800">{{ $vendor->bedrijfsnaam }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $vendor->contactpersoon }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-indigo-600">{{ $vendor->email }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $vendor->telefoonnummer }}</td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-500">{{ $vendor->adres }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>