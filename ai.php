<?php
session_start();

// Initialize chat session
if (!isset($_SESSION['chat'])) {
    $_SESSION['chat'] = [];
}

// Handle user message
if (isset($_POST['user_msg'])) {
    $user_msg = trim($_POST['user_msg']);
    $_SESSION['chat'][] = ["user", $user_msg];

    $response = "I'm not sure about that. Can you rephrase?";

    // Simple keyword responses
    if (stripos($user_msg, "hello") !== false) {
        $response = "Hello! How can I assist you today?";
    } elseif (stripos($user_msg, "appointment") !== false) {
        $response = "You can book appointments in the Appointments section.";
    } elseif (stripos($user_msg, "doctor") !== false) {
        $response = "We have many specialized doctors. Please check the Doctors page.";
    } elseif (stripos($user_msg, "bill") !== false || stripos($user_msg, "payment") !== false) {
        $response = "Billing information is available in the Billing section.";
    } 
    // Fetch live COVID data
    elseif (stripos($user_msg, "covid") !== false || stripos($user_msg, "corona") !== false) {
        $data = file_get_contents("https://disease.sh/v3/covid-19/all");
        if ($data) {
            $json = json_decode($data, true);
            $cases = number_format($json['cases']);
            $deaths = number_format($json['deaths']);
            $recovered = number_format($json['recovered']);
            $todayCases = number_format($json['todayCases']);
            $response = "🌍 Global COVID-19 Stats:\nCases: $cases\nDeaths: $deaths\nRecovered: $recovered\nNew Today: $todayCases";
        } else {
            $response = "Sorry, I couldn’t fetch live data right now.";
        }
    }
    // Country-specific COVID data
    elseif (stripos($user_msg, "india") !== false && stripos($user_msg, "covid") !== false) {
        $data = file_get_contents("https://disease.sh/v3/covid-19/countries/india");
        if ($data) {
            $json = json_decode($data, true);
            $cases = number_format($json['cases']);
            $deaths = number_format($json['deaths']);
            $recovered = number_format($json['recovered']);
            $todayCases = number_format($json['todayCases']);
            $response = "🇮🇳 India COVID-19 Stats:\nCases: $cases\nDeaths: $deaths\nRecovered: $recovered\nNew Today: $todayCases";
        } else {
            $response = "Sorry, I couldn’t fetch India’s data right now.";
        }
    }

    $_SESSION['chat'][] = ["bot", nl2br($response)];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Assistant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fa;
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .chatbox {
            width: 80%;
            max-width: 700px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .messages {
            height: 300px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 10px;
            background: #fafafa;
        }
        .msg-user {
            text-align: right;
            color: blue;
            margin: 5px 0;
        }
        .msg-bot {
            text-align: left;
            color: green;
            margin: 5px 0;
        }
        form {
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background: #4CAF50;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>🤖 AI Assistant</h2>

<div class="chatbox">
    <div class="messages" id="messages">
        <?php
        foreach ($_SESSION['chat'] as $msg) {
            if ($msg[0] == "user") {
                echo "<div class='msg-user'><b>You:</b> {$msg[1]}</div>";
            } else {
                echo "<div class='msg-bot'><b>AI:</b> {$msg[1]}</div>";
            }
        }
        ?>
    </div>

    <form method="post">
        <input type="text" name="user_msg" placeholder="Type your message..." required>
        <button type="submit">Send</button>
    </form>
</div>

<a class="back-link" href="index.php">⬅ Back</a>

</body>
</html>
q