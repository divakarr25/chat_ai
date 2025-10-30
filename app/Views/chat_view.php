<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- PROJECT TITLE -->
    <title>Justice Engine Chatbot</title>
    <!-- CSS LINK -->
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>" />
</head>

<body>
    <div class="chat-container">
        <div class="chat-header">Justice Engine - Constitution Chatbot</div>
        <div class="chat-body" id="chatBody"></div>
        <div class="chat-footer">
            <input type="text" id="userInput" placeholder="Type a message..." autocomplete="off" />
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>
    <!-- SCRIPT LINK -->
    <script src="<?php echo base_url('assets/js/script.js'); ?>"></script>

</body>
</html>
