<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Popular People Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #FF6B6B;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 0 0 5px 5px;
        }
        .person-card {
            background-color: white;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #FF6B6B;
            border-radius: 3px;
        }
        .person-name {
            font-weight: bold;
            font-size: 18px;
            color: #FF6B6B;
        }
        .likes-count {
            color: #666;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔥 Popular People Notification</h1>
        </div>
        <div class="content">
            <p>Hello Admin,</p>
            <p>The following people have received more than 50 likes:</p>

            @foreach($popularPeople as $person)
            <div class="person-card">
                <div class="person-name">{{ $person->name }}</div>
                <div class="likes-count">
                    ❤️ Total Likes: <strong>{{ $person->likes_count }}</strong>
                </div>
                <div>📍 {{ $person->location }}</div>
                <div>👤 Age: {{ $person->age }} years old</div>
            </div>
            @endforeach

            <p style="margin-top: 20px;">
                Total popular people: <strong>{{ count($popularPeople) }}</strong>
            </p>
        </div>
        <div class="footer">
            <p>This email was sent automatically by Tinder Clone system</p>
            <p>© {{ date('Y') }} Tinder Clone. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
