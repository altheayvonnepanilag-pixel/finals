<!DOCTYPE html>
<html>
<head>
    <title>Task Manager — Web Viewer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        h1 { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem; }
        p { color: #6b7280; font-size: 14px; margin-bottom: 1.5rem; }
        .badge { padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .pending     { background: #fef3c7; color: #92400e; }
        .in_progress { background: #dbeafe; color: #1e40af; }
        .done        { background: #d1fae5; color: #065f46; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; }
        th { font-size: 13px; color: #6b7280; font-weight: 500; }
        tr:hover { background: #f9fafb; }
    </style>
</head>
<body>
    <h1>All Tasks</h1>
    <p>Synced from FlutterFlow via Supabase · {{ count($tasks) }} records</p>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
            <tr>
                <td><strong>{{ $task['title'] }}</strong></td>
                <td style="color:#6b7280">{{ $task['description'] ?? '—' }}</td>
                <td><span class="badge {{ $task['status'] }}">{{ $task['status'] }}</span></td>
                <td>{{ ucfirst($task['priority']) }}</td>
                <td>{{ $task['due_date'] ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;color:#9ca3af;padding:2rem">
                    No tasks yet. Create one in the mobile app!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>