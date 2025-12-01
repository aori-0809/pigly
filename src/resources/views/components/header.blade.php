<div class="header-contents">
    <h1 class="header-character">PiGLy</h1>
    <nav class="header-nav">
        <ul class="header-nav">
        @if (Auth::check())
            <li class="nav-list"><a href="/wight_logs/goal_setting">目標体重設定</a></li>
            <li class="nav-list">
                <form action="/logout" method="post">
                @csrf
                <!-- @method('POST') -->
                    <button type="submit">ログアウト</button>
                </form>
            </li>
        @endif
        </ul>
    </nav>
</div>