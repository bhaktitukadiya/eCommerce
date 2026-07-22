<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All State</title>
    <!-- Optional: Add Bootstrap CSS link here for quick styling -->
</head>
<body>
    <div style="max-width: 800px; margin: 50px auto;">
        <h2>State List</h2>
        
        <!-- Success Alert Message -->
        @if(session('success'))
            <div style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="margin-bottom: 15px;">
            <a href="{{ route('states.create') }}" style="padding: 8px 12px; background: #28a745; color: #fff; text-decoration: none; border-radius: 4px;">+ Add New State</a>
        </div>

        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($states as $state)
                    <tr>
                        <td>{{ $state->id }}</td>
                        <td>{{ $state->name }}</td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('states.edit', $state->id) }}" 
                                style="color: #007bff; text-decoration: none; margin-right: 10px;"
                            >
                                Edit
                            </a>
                            
                            <!-- Delete Form -->
                            <form action="{{ route('states.destroy', $state->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this State?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; font-size: inherit;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">No state found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination Links -->
        <div style="margin-top: 15px;">
            {{ $states->links() }}
        </div>
    </div>
</body>
</html>
