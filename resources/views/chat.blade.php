<!DOCTYPE html>
<html>
<head>
    <title>Group Chat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Header */
        .chat-header {
            background: #2563eb;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .header-info h2 {
            margin: 0;
            font-size: 18px;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.9;
        }

        /* Chat Box */
        .chat-box {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* Message Bubbles */
        .message {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            position: relative;
            font-size: 15px;
            line-height: 1.4;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .message strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
            opacity: 0.8;
        }

        .message .time {
            display: block;
            font-size: 10px;
            text-align: right;
            margin-top: 4px;
            opacity: 0.6;
        }

        .my-message {
            align-self: flex-end;
            background-color: #2563eb;
            color: white;
            border-bottom-right-radius: 4px;
        }

        .my-message .time { color: #e0e7ff; }

        .other-message {
            align-self: flex-start;
            background-color: white;
            color: #1a202c;
            border-bottom-left-radius: 4px;
        }

        .message-attachment {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 8px;
            display: block;
        }

        .reactions {
            display: flex;
            gap: 4px;
            margin-top: 6px;
            flex-wrap: wrap;
        }

        .reaction-badge {
            background: rgba(0,0,0,0.05);
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 12px;
            cursor: pointer;
        }

        .message-actions {
            display: none;
            position: absolute;
            top: 0;
            right: -40px;
            flex-direction: column;
            gap: 5px;
        }

        /* Input Area */
        .input-area {
            background: white;
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .input-area input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 25px;
            outline: none;
            font-size: 15px;
        }
        
        .icon-btn {
            background: none;
            border: none;
            color: #64748b;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
        }

        .input-area button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .input-area button:hover {
            background: #1d4ed8;
        }

        .emoji-picker {
            display: none;
            position: absolute;
            bottom: 80px;
            left: 20px;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            padding: 10px;
            border-radius: 8px;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
            z-index: 100;
        }

        .emoji-picker span {
            cursor: pointer;
            font-size: 20px;
            padding: 5px;
        }

        .edited-label {
            font-size: 10px;
            opacity: 0.7;
            margin-left: 5px;
        }

        .delete-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }
    </style>
</head>
<body>

<div class="chat-header">
    <div class="header-info">
        <h2>💬 Global Chat</h2>
        <a href="/dashboard" class="back-link">⬅ Back to Dashboard</a>
    </div>

    @if(session('user') && session('user')->role == 'admin')
        <form method="POST" action="/chat/delete-all" onsubmit="return confirm('Delete ALL messages?');">
            @csrf
            <button type="submit" class="delete-btn">🗑 Clear All</button>
        </form>
    @endif
</div>

<div class="chat-box" id="chatBox"></div>
<div class="emoji-picker" id="emojiPicker">
    <span onclick="addEmoji('❤️')">❤️</span>
    <span onclick="addEmoji('👍')">👍</span>
    <span onclick="addEmoji('😂')">😂</span>
    <span onclick="addEmoji('😮')">😮</span>
    <span onclick="addEmoji('🔥')">🔥</span>
</div>

<form class="input-area" method="POST" action="/chat/send" enctype="multipart/form-data">
    @csrf
    <button type="button" class="icon-btn" onclick="toggleEmoji()"><i class="far fa-smile"></i></button>
    <label class="icon-btn" style="cursor:pointer">
        <i class="fas fa-paperclip"></i>
        <input type="file" name="attachment" style="display:none">
    </label>
    <input type="text" name="message" id="messageInput" required placeholder="Type a message..." autocomplete="off">
    <button>Send</button>
</form>
<script>
const currentUsername = "{{ session('user')->username ?? '' }}";
const csrfToken = "{{ csrf_token() }}";

function toggleEmoji() {
    const p = document.getElementById('emojiPicker');
    p.style.display = p.style.display === 'grid' ? 'none' : 'grid';
}

function addEmoji(emoji) {
    document.getElementById('messageInput').value += emoji;
    toggleEmoji();
}

function loadMessages() {
    fetch('/chat/messages')
        .then(response => response.json())
        .then(messages => {
            let chatBox = document.getElementById('chatBox');
            chatBox.innerHTML = '';

            messages.forEach(msg => {
                let alignmentClass = (msg.user.username === currentUsername) ? 'my-message' : 'other-message';
                let date = new Date(msg.created_at);
                let timeString = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                chatBox.innerHTML += `
                    <div class="message ${alignmentClass}">
                        ${msg.user.username !== currentUsername ? `<strong>${msg.user.username}</strong>` : ''}
                        <div class="text">${msg.message}</div>
                        <span class="time">${timeString}</span>
                    </div>
                `;
            });

            chatBox.scrollTop = chatBox.scrollHeight;
        });
}

setInterval(loadMessages, 2000);

loadMessages();


</script>

</body>
</html>