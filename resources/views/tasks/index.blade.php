<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoリスト</title>
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
</head>
<body class="todo-page">
    <main class="todo-card">
        <h1 class="todo-title">ToDoリスト</h1>

        <form class="todo-form" action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input class="todo-input" type="text" name="title" placeholder="やることを入力" required>
            <button class="todo-btn todo-btn-add" type="submit">追加</button>
        </form>

        @error('title')
            <p class="todo-error">{{ $message }}</p>
        @enderror

        <ul class="todo-list">
            @foreach ($tasks as $task)
                <li class="todo-item {{ $task->is_done ? 'is-done' : '' }}">
                    <span class="todo-item-title {{ $task->is_done ? 'is-done' : '' }}">
                        {{ $task->title }}
                    </span>

                    <form class="todo-inline-form" action="{{ route('tasks.toggle', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="todo-btn todo-btn-toggle {{ $task->is_done ? 'is-done' : '' }}" type="submit">
                            {{ $task->is_done ? '未完了に戻す' : '完了' }}
                        </button>
                    </form>

                    <form class="todo-inline-form" action="{{ route('tasks.destroy', $task) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="todo-btn todo-btn-delete" type="submit">削除</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </main>
</body>
</html>