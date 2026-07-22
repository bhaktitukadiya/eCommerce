<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit State</title>
</head>
<body>
    <div style="max-width: 500px; margin: 50px auto;">
        <h2>Edit State</h2>
        
        <form action="{{ route('states.update', $state->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px;">State Name:</label>
                <input type="text" name="name" id="name" value="{{ old('name', $state->name) }}" style="width: 100%; padding: 8px;">
                @error('name')
                    <span style="color: red; font-size: 14px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" style="padding: 10px 15px; background: #007bff; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Update State</button>
            <a href="{{ route('states.index') }}" style="margin-left: 10px; color: #6c757d; text-decoration: none;">Cancel</a>
        </form>
    </div>
</body>
</html>
