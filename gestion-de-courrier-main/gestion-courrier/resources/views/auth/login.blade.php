<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — Gestion du Courrier</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: "Times New Roman", serif;
    background: #E1F5FE;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.header-logos {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 620px;
    margin-bottom: 20px;
    padding: 15px 30px;
    background: white;
    border: 2px solid #B3E5FC;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(2,136,209,0.12);
}

.header-logos img {
    height: 80px;
    width: auto;
}

.login-box {
    background: white;
    border: 2px solid #B3E5FC;
    border-radius: 8px;
    padding: 40px 50px;
    width: 620px;
    box-shadow: 0 4px 16px rgba(2,136,209,0.12);
}

.login-title {
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 6px;
    color: #0277BD;
}

.login-subtitle {
    text-align: center;
    font-size: 13px;
    color: #888;
    margin-bottom: 28px;
}

.divider {
    border: none;
    border-top: 2px solid #B3E5FC;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 6px;
    color: #0277BD;
}

.form-group input {
    width: 100%;
    height: 38px;
    padding: 6px 12px;
    border: 1px solid #B3E5FC;
    border-radius: 4px;
    font-size: 14px;
    font-family: Arial, sans-serif;
    background: #F0F9FF;
    transition: border-color 0.2s;
}

.form-group input:focus {
    outline: none;
    border-color: #0288D1;
    background: white;
}

.error-msg {
    background: #f8d7da;
    color: #721c24;
    padding: 10px 15px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 13px;
}

.btn-login {
    width: 100%;
    height: 42px;
    background: #0288D1;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    font-family: "Times New Roman", serif;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: background 0.2s;
    font-weight: bold;
}

.btn-login:hover {
    background: #0277BD;
}

.footer-text {
    text-align: center;
    margin-top: 20px;
    font-size: 12px;
    color: #0288D1;
}
</style>
</head>
<body>

<!-- LOGOS HEADER -->
<div class="header-logos">
    <img src="{{ asset('images/logo-left.png') }}" alt="DGI">
    <img src="{{ asset('images/logo-center.png') }}" alt="Royaume du Maroc">
    <img src="{{ asset('images/logo-right.png') }}" alt="وزارة الاقتصاد والمالية">
</div>

<!-- LOGIN FORM -->
<div class="login-box">
    <div class="login-title">Gestion du Courrier</div>
    <div class="login-subtitle">Veuillez vous connecter pour accéder à l'application</div>
    <hr class="divider">

    @if ($errors->has('login'))
        <div class="error-msg">
            {{ $errors->first('login') }}
        </div>
    @endif

    @if (session('status'))
        <div class="error-msg" style="background:#d4edda; color:#155724;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="login">Identifiant / Email</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}"
                   required autofocus placeholder="Identifiant ou adresse email">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password"
                   required placeholder="••••••••">
        </div>

        <button type="submit" class="btn-login">Se connecter</button>
    </form>

    <div class="footer-text">
        SUB PART GUELIZ-TARGA-HM &nbsp;|&nbsp; Direction Régionale des Impôts de Marrakech
    </div>
</div>

</body>
</html>
