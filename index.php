<?php require_once("connection.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>ShoutBox</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #eef2ff, #dbeafe);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        textarea {
            width: 100%;
            height: 100px;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            resize: none;
            font-size: 15px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: 100%;
            margin-top: 15px;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #1d4ed8;
        }

        .message {
            background: #f8fafc;
            border-left: 5px solid #2563eb;
            padding: 12px;
            margin-top: 15px;
            border-radius: 10px;
        }

        .date {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>ShoutBox</h1>
    <p class="subtitle">Write your message below</p>

    <form action="send.php" method="post">
        <textarea name="shout" placeholder="Type your message here..." required></textarea>
        <input type="submit" value="Shout!">
    </form>

    <?php
    $result = mysqli_query($link, "SELECT * FROM shouts ORDER BY shout_date DESC");

    if(mysqli_num_rows($result) > 0){
        while($data = mysqli_fetch_assoc($result)){
            echo "<div class='message'>";
            echo htmlspecialchars($data['shout_text']);
            echo "<div class='date'>" . $data['shout_date'] . "</div>";
            echo "</div>";
        }
    } else {
        echo "<p class='empty'>No messages yet.</p>";
    }
    ?>
</div>

</body>
</html>