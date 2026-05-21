<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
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

        .dashboard-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        h2 {
            color: #1a202c;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 30px;
            letter-spacing: -0.025em;
        }

        .dashboard-links a {
            display: block;
            background-color: #2563eb;
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 15px;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .dashboard-links a:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
        }

        .logout-link {
            margin-top: 30px;
        }

        .logout-link a {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: color 0.2s ease;
        }

        .logout-link a:hover {
            color: #ef4444;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h2>Welcome, {{ session('user')->username }}!</h2>

    <div class="dashboard-links">
        <a href="/chat">💬 Enter Chat</a>

        @if(session('user')->role == 'admin')
            <a href="/admin">⚙️ Admin Panel</a>
        @endif
    </div>

    <div class="logout-link">
        <a href="/logout">Logout</a>
    </div>
</div>

</body>
</html>