<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuw contactbericht</title>
</head>
<body>

<h2>Nieuw bericht via je portfolio</h2>

<p><strong>Naam:</strong> {{ $data['name'] }}</p>

<p><strong>E-mail:</strong> {{ $data['email'] }}</p>

<p><strong>Bericht:</strong></p>

<p>{{ $data['message'] }}</p>

</body>
</html>