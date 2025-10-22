<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Vendor</title>
</head>
<body>
    <h1>Create Vendor</h1>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('vendors.store') }}">
        @csrf

        <div>
            <label>Bedrijfsnaam</label><br>
            <input type="text" name="bedrijfsnaam" value="{{ old('bedrijfsnaam') }}" required>
        </div>

        <div>
            <label>Contactpersoon</label><br>
            <input type="text" name="contactpersoon" value="{{ old('contactpersoon') }}">
        </div>

        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label>Telefoonnummer</label><br>
            <input type="text" name="telefoonnummer" value="{{ old('telefoonnummer') }}">
        </div>

        <div>
            <label>Adres</label><br>
            <input type="text" name="adres" value="{{ old('adres') }}">
        </div>

        <div>
            <label>Postcode</label><br>
            <input type="text" name="postcode" value="{{ old('postcode') }}">
        </div>

        <div>
            <label>Plaats</label><br>
            <input type="text" name="plaats" value="{{ old('plaats') }}">
        </div>

        <div>
            <label>Land</label><br>
            <input type="text" name="land" value="{{ old('land') }}">
        </div>

        <div>
            <label>KVK nummer</label><br>
            <input type="text" name="kvk_nummer" value="{{ old('kvk_nummer') }}">
        </div>

        <div>
            <label>BTW nummer</label><br>
            <input type="text" name="btw_nummer" value="{{ old('btw_nummer') }}">
        </div>

        <div>
            <label>Bankrekening</label><br>
            <input type="text" name="bankrekening" value="{{ old('bankrekening') }}">
        </div>

        <div>
            <button type="submit">Save</button>
        </div>
    </form>

    <p><a href="{{ route('vendors.index') }}">Back to list</a></p>
</body>
</html>