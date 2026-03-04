@extends('layouts.auth')

@section('title', 'Регистрация — FORRIS TRAVEL')

@section('content')
    <h2>Регистрация</h2>

    @if ($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Полное имя</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Иван Иванов" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required>
        </div>

        <div class="form-group">
            <label for="phone">Телефон</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+998 90 123 45 67" required>
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" placeholder="Минимум 8 символов" required>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Подтверждение пароля</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Повторите пароль" required>
        </div>

        <button type="submit" class="btn-primary">Зарегистрироваться</button>
    </form>
@endsection

@section('footer')
    <div class="auth-footer">
        Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
    </div>
@endsection
