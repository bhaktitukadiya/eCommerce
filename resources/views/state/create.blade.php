<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create District</title>
</head>
<body>
    <div style="max-width: 500px; margin: 50px auto;">
        <h2>Add New District</h2>
        
        <form action="{{ route('districts.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px;">District Name:</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" style="width: 100%; padding: 8px;">
                @error('name')
                    <span style="color: red; font-size: 14px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label for="code" style="display: block; margin-bottom: 5px;">District Code (Optional):</label>
                <input type="text" name="code" id="code" value="{{ old('code') }}" style="width: 100%; padding: 8px;">
                @error('code')
                    <span style="color: red; font-size: 14px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" style="padding: 10px 15px; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Save District</button>
            <a href="{{ route('districts.index') }}" style="margin-left: 10px; color: #6c757d; text-decoration: none;">Cancel</a>
        </form>
    </div>
</body>
</html>
