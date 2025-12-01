<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理画面</title>
</head>
<body>
    <div class="admin__content">
        <div class="target__weight-box">
            <div class="target__weight-part">
                <p class="target__weight-label">目標体重</p>
                <p class="target__weight-data">45.0</p><span class="target__weight-data-unit">kg</span>
            </div>
            <div class="target__weight-part">
                <p class="target__weight-label">目標まで</p>
                <p class="target__weight-data">"−1.5"</p><span class="target__weight-data-unit">kg</span>
            </div>
            <div class="target__weight-part">
                <p class="target__weight-label">最新体重</p>
                <p class="target__weight-data">46.5</p><span class="target__weight-data-unit">kg</span>
            </div>
        </div>
        <div class="admin__table">
            <table class="admin__table">
                <tr class="table__header">
                    <th>日付</th>
                    <th>体重</th>
                    <th>食事摂取カロリー</th>
                    <th>運動時間</th>
                </tr>
                @foreach($weight_logs as $weight_log)
                <tr class="table__data">
                    <td>{{ $weight_log->date }}</td>
                    <td>{{ $weight_log->weight }}</td>
                    <td>{{ $weight_log->calories }}</td>
                    <td>{{ $weight_log->exercise_time }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</body>
</html>