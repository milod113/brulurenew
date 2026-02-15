<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression Ordonnance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        body { font-family: Arial, sans-serif; background: white; }
        .container { max-width: 700px; margin: auto; padding: 20px; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
