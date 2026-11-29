<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ToDoリスト</title>
</head>
<body>
    <h1>ToDoリスト</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="やることを入力" required>
        <button type="submit">追加</button>
    </form>

    @error('title')
        <p style="color: red;">{{ message }}</p>
    @enderror

    <ul>
        @foreach ($tasks as $task)
            <li>
                <span style="{{ $task->is_done ? 'text-decoration: line-through;' : ''}}">
                    {{ $task->title }}
                </span>

                <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit">{{ $task->is_done ? '未完了に戻す' : '完了' }}</button>
                </form>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">削除</button>
                </form>
            </li>
        @endforeach
    </ul>

</body>
</html>