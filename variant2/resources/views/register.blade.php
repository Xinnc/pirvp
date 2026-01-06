<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<body>

<h2>Регистрация</h2>

{{-- ошибки валидации --}}
@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div>
        <label>Логин</label><br>
        <input type="text" name="login" value="{{ old('login') }}">
    </div>

    <div>
        <label>Пароль</label><br>
        <input type="password" name="password">
    </div>

    <button type="submit">Зарегистрироваться</button>
</form>

<p>
    Уже есть аккаунт?
    <a href="{{ route('login.form') }}">Войти</a>
</p>

</body>
</html>
