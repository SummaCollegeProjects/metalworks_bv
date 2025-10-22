<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vendors</title>
</head>
<body>
    <h1>Vendors</h1>
    <p><a href="{{ route('vendors.create') }}">Create new vendor</a></p>

    @if($vendors->isEmpty())
        <p>No vendors found.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nr</th>
                    <th>Bedrijfsnaam</th>
                    <th>Contactpersoon</th>
                    <th>Email</th>
                    <th>Telefoon</th>
                    <th>Adres</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vendors as $vendor)
                    <tr>
                        <td>{{ $vendor->leveranciersnummer }}</td>
                        <td>{{ $vendor->bedrijfsnaam }}</td>
                        <td>{{ $vendor->contactpersoon }}</td>
                        <td>{{ $vendor->email }}</td>
                        <td>{{ $vendor->telefoonnummer }}</td>
                        <td>{{ $vendor->adres }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>