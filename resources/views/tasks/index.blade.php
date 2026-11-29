<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDoリスト</title>
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
    <script src="{{ asset('js/todo.js') }}" defer></script>
</head>
<body class="todo-page">
    <main class="todo-card">
        <h1 class="todo-title">ToDoリスト <span class="sub-text">Lalavel+Vanilla JS.ver</span></h1>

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
                <li class="todo-item {{ $task->is_done ? 'is-done' : '' }}" data-task-item>
                    <div class="todo-item-view" data-task-view>
                        <span class="todo-item-title {{ $task->is_done ? 'is-done' : '' }}">
                            {{ $task->title }}
                        </span>

                        <div class="todo-item-actions">
                            <button class="todo-btn todo-btn-edit" type="button" data-task-edit>
                                編集
                            </button>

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
                        </div>
                    </div>

                    <form class="todo-edit-form is-hidden" action="{{ route('tasks.update', $task) }}" method="POST" data-task-edit-form>
                        @csrf
                        @method('PATCH')
                        <input
                            class="todo-edit-input" 
                            type="text"
                            name="title"
                            value="{{ $task->title }}"
                            data-task-edit-input
                            required
                        >
                        <div class="todo-item-actions">
                            <button class="todo-btn todo-btn-save" type="submit">保存</button>
                            <button class="todo-btn todo-btn-cancel" type="button" data-task-cancel>
                                キャンセル
                            </button>
                        </div>
                    </form>
                </li>
            @endforeach
        </ul>
    </main>
</body>
</html>