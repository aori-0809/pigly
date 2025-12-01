<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>初期体重登録</title>
</head>
<body>
    <div class="register__input">
        <div class="register__input-header">
            <h1 class="content-title">PiGLy</h1>
            <h2 class="register-title">新規会員登録</h2>
            <div class="register-sentence">STEP2 体重データの入力</div>
        </div>
        <div class="register-form">
            <div class="register-form__inner">
                <form class="register-form__form" action="{{ route('register.step2.store') }}" method="post">
                @csrf
                <div class="register-form__group">
                    <label class="register-form__label" for="weight">現在の体重</label>
                    <input class="register-form__input" type="text" name="weight" id="weight" placeholder="現在の体重を入力"><span class="weight__unit">kg</span>
                    <p class="register-form__error-message">
                    @error('weight')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="register-form__group">
                    <label class="register-form__label" for="target_weight">目標の体重</label>
                    <input class="register-form__input" type="text" name="target_weight" id="target_weight" placeholder="目標の体重を入力"><span class="weight__unit">kg</span>
                    <p class="register-form__error-message">
                    @error('target_weight')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <input class="register-form__btn btn" type="submit" value="アカウント作成">
                </form>
            </div>
        </div>
    </div>
</body>
</html>