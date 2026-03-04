@extends('layouts.auth')

@section('title', 'Вход — FORRIS TRAVEL')

@section('content')
    <h2>Вход в аккаунт</h2>

    @if ($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" placeholder="Введите пароль" required>
        </div>

        <div class="form-row">
            <div class="checkbox-group">
                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Запомнить меня</label>
            </div>
        </div>

        <button type="submit" class="btn-primary">Войти</button>
    </form>
@endsection

@section('footer')
    <div class="auth-footer">
        Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
    </div>
@endsection
