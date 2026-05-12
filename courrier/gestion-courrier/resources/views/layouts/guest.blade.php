<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            font-family: Arial;
            background: #f3f4f6;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .logos {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .logos img {
            height: 70px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 3px 10px rgba(0,0,0,.1);
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2d89ef;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="logos">
    <img src="{{ asset('images/logo-left.png') }}">
    <img src="{{ asset('images/logo-center.png') }}">
    <img src="{{ asset('images/logo-right.png') }}">
</div>

<div class="card">
    {{ $slot }}
</div>

</body>
</html>