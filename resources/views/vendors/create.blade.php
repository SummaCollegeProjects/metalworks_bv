<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nieuwe leverancier — {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-between">
                <h1 class="text-2xl font-semibold text-slate-900">Nieuwe leverancier</h1>
                <a href="{{ route('vendors.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Terug naar lijst</a>
            </div>
        </header>

        <main class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg p-6">
                    @if($errors->any())
                        <div class="mb-4 border-l-4 border-red-500 bg-red-50 p-4">
                            <p class="font-semibold text-red-700">Er zijn fouten in het formulier:</p>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('vendors.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="bedrijfsnaam" class="block text-sm font-medium text-slate-700">Bedrijfsnaam *</label>
                                <input id="bedrijfsnaam" name="bedrijfsnaam" value="{{ old('bedrijfsnaam') }}" required class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>

                            <div>
                                <label for="contactpersoon" class="block text-sm font-medium text-slate-700">Contactpersoon</label>
                                <input id="contactpersoon" name="contactpersoon" value="{{ old('contactpersoon') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>

                            <div>
                                <label for="telefoonnummer" class="block text-sm font-medium text-slate-700">Telefoonnummer</label>
                                <input id="telefoonnummer" name="telefoonnummer" value="{{ old('telefoonnummer') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                        </div>

                        <div>
                            <label for="adres" class="block text-sm font-medium text-slate-700">Adres</label>
                            <input id="adres" name="adres" value="{{ old('adres') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="postcode" class="block text-sm font-medium text-slate-700">Postcode</label>
                                <input id="postcode" name="postcode" value="{{ old('postcode') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                            <div>
                                <label for="plaats" class="block text-sm font-medium text-slate-700">Plaats</label>
                                <input id="plaats" name="plaats" value="{{ old('plaats') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                            <div>
                                <label for="land" class="block text-sm font-medium text-slate-700">Land</label>
                                <input id="land" name="land" value="{{ old('land', 'Nederland') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kvk_nummer" class="block text-sm font-medium text-slate-700">KVK nummer</label>
                                <input id="kvk_nummer" name="kvk_nummer" value="{{ old('kvk_nummer') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                            <div>
                                <label for="btw_nummer" class="block text-sm font-medium text-slate-700">BTW nummer</label>
                                <input id="btw_nummer" name="btw_nummer" value="{{ old('btw_nummer') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                            </div>
                        </div>

                        <div>
                            <label for="bankrekening" class="block text-sm font-medium text-slate-700">Bankrekening</label>
                            <input id="bankrekening" name="bankrekening" value="{{ old('bankrekening') }}" class="mt-1 block w-full rounded-md border border-slate-200 bg-white py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('vendors.index') }}" class="text-sm text-slate-600 hover:text-slate-800">Annuleren</a>
                            <button type="submit" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-md shadow-sm">Opslaan</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>