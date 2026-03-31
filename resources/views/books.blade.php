<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Reading Tracker</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; max-width: 900px; }
        h1 { margin-bottom: 1rem; }
        .alert { padding: 10px; background: #e8f5e9; border: 1px solid #c8e6c9; margin-bottom: 1rem; color: #2e7d32; border-radius: 4px; }
        .card { border: 1px solid #ddd; padding: 1rem; margin-bottom: 1.2rem; border-radius: 8px; }
        .grid { display: grid; gap: 0.8rem; grid-template-columns: 1fr 1fr 1fr auto; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 8px 12px; cursor: pointer; border: none; border-radius: 4px; background: #007bff; color: white; }
        button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #eee; padding: 10px; text-align: left; }
        .actions { display: flex; gap: 8px; }
        .error { color: #b71c1c; margin-top: 4px; font-size: 0.9rem; }
        a { text-decoration: none; }
        .btn-danger { background: #dc3545; }
        .btn-danger:hover { background: #b02a37; }
        .btn-secondary { background: #6c757d; }
        .btn-secondary:hover { background: #5c636a; }
    </style>
</head>
<body>
    <h1>Book Reading Tracker</h1>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h3>{{ $editBook ? 'Edit Book' : 'Add New Book' }}</h3>
        <form action="{{ $editBook ? route('books.update', $editBook) : route('books.store') }}" method="POST">
            @csrf
            @if ($editBook)
                @method('PUT')
            @endif

            <div class="grid">
                <div>
                    <input type="text" name="title" placeholder="Book Title" value="{{ old('title', $editBook->title ?? '') }}" required>
                    @error('title') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <input type="text" name="author" placeholder="Author Name" value="{{ old('author', $editBook->author ?? '') }}" required>
                    @error('author') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div>
                    <select name="status" required>
                        <option value="to_read" {{ old('status', $editBook->status ?? '') == 'to_read' ? 'selected' : '' }}>To Read</option>
                        <option value="reading" {{ old('status', $editBook->status ?? '') == 'reading' ? 'selected' : '' }}>Reading</option>
                        <option value="completed" {{ old('status', $editBook->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div style="display: flex; gap: 5px;">
                    <button type="submit">{{ $editBook ? 'Update' : 'Save' }}</button>
                    @if ($editBook)
                        <a href="{{ route('books.index') }}"><button type="button" class="btn-secondary">Cancel</button></a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td style="text-transform: capitalize;">{{ str_replace('_', ' ', $book->status) }}</td>
                    <td class="actions">
                        <a href="{{ route('books.index', ['edit' => $book->id]) }}"><button>Edit</button></a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No books found. Add your first book above!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
