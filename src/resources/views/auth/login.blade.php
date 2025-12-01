<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
</head>
<body>
  <div class="login-form">
      <h1 class="content-title">PiGLy</h1>
      <h2 class="register-title">ログイン</h2>
      <div class="register-sentence">STEP1 アカウント情報の登録</div>
    <div class="login-form__inner">
      <form class="login-form__form" action="/login" method="post">
        @csrf
        <div class="login-form__group">
          <label class="login-form__label" for="email">メールアドレス</label>
          <input class="login-form__input" type="mail" name="email" id="email" placeholder="メールアドレスを入力">
          <p class="register-form__error-message">
            @error('email')
            {{ $message }}
            @enderror
          </p>
        </div>
        <div class="login-form__group">
          <label class="login-form__label" for="password">パスワード</label>
          <input class="login-form__input" type="password" name="password" id="password" placeholder="パスワードを入力">
          <p>
            @error('password')
            {{ $message }}
            @enderror
          </p>
        </div>
        <input class="login-form__btn btn" type="submit" value="ログイン">
        <div class="register__link">
          <a href="/register/step1">新規会員登録はこちら</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>