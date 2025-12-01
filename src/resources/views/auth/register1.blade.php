<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>会員登録</title>
</head>
<body>
    <div class="register__input">
        <div class="register__input-header">
            <h1 class="content-title">PiGLy</h1>
            <h2 class="register-title">新規会員登録</h2>
            <div class="register-sentence">STEP1 アカウント情報の登録</div>
        </div>
        <div class="register-form">
            <div class="register-form__inner">
                <form class="register-form__form" action="{{ route('register.step1.store') }}" method="post">
                @csrf
                <div class="register-form__group">
                    <label class="register-form__label" for="name">お名前</label>
                    <input class="register-form__input" type="text" name="name" id="name" placeholder="名前を入力">
                    <p class="register-form__error-message">
                    @error('name')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="register-form__group">
                    <label class="register-form__label" for="email">メールアドレス</label>
                    <input class="register-form__input" type="mail" name="email" id="email" placeholder="メールアドレスを入力">
                    <p class="register-form__error-message">
                    @error('email')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="register-form__group">
                    <label class="register-form__label" for="password">パスワード</label>
                    <input class="register-form__input" type="password" name="password" id="password" placeholder="パスワードを入力">
                    <p class="register-form__error-message">
                    @error('password')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <input class="register-form__btn btn" type="submit" value="次に進む">
                <div class="register__link">
                    <a href="/login">ログインはこちら</a>
                </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>