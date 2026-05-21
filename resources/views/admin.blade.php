<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            height: 100vh;
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px; /* Slightly wider for user list */
            text-align: center;
        }

        h2 {
            color: #1a202c;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 24px;
            letter-spacing: -0.025em;
        }

        .user-list {
            margin-top: 20px;
            text-align: left;
        }

        .user-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .user-item:last-child {
            border-bottom: none;
        }

        .user-item span {
            font-size: 16px;
            color: #333;
        }

        .approve-form button {
            background-color: #22c55e; /* Green for approve */
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .approve-form button:hover {
            background-color: #16a34a;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error {
            background-color: #fff5f5;
            color: #c53030;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid #feb2b2;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Pending Users</h2>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <div class="user-list">
        @forelse($users as $user)
            <div class="user-item">
                <span>{{ $user->username }}</span>
                <form class="approve-form" method="POST" action="/approve/{{ $user->id }}">
                    @csrf
                    <button type="submit">Approve</button>
                </form>
            </div>
        @empty
            <p>No pending users.</p>
        @endforelse
    </div>

    <a href="/dashboard" class="back-link">⬅ Back to Dashboard</a>
</div>

</body>
</html>