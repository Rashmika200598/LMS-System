<?php
// Secure session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS-ChatBot</title>
    <link rel="icon" href="Resources/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.4);
            --glass-border: rgba(255, 255, 255, 0.2);
            --body-bg: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            --text-color: #333;
        }

        [data-bs-theme="dark"] {
            --glass-bg: rgba(20, 20, 20, 0.6);
            --glass-border: rgba(255, 255, 255, 0.1);
            --body-bg: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            --text-color: #f8f9fa;
        }

        body {
            background: var(--body-bg);
            background-attachment: fixed;
            height: 100vh;
            color: var(--text-color);
            transition: all 0.5s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        .glass-container {
            background: var(--glass-bg);
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            height: 90vh;
            margin-top: 5vh;
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Styling for the new Back Button */
        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid var(--glass-border);
            color: var(--text-color);
            border-radius: 12px;
            padding: 5px 12px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 0.9rem;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.4);
            transform: translateX(-3px);
            color: var(--text-color);
        }

        #chat-window {
            flex-grow: 1;
            overflow-y: auto;
            padding: 20px;
            scrollbar-width: thin;
        }

        .message {
            margin-bottom: 20px;
            max-width: 80%;
            padding: 12px 18px;
            border-radius: 18px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-message {
            background: rgba(13, 110, 253, 0.2);
            align-self: flex-end;
            margin-left: auto;
            border-bottom-right-radius: 4px;
            border: 1px solid rgba(13, 110, 253, 0.3);
        }

        .bot-message {
            background: var(--glass-bg);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
            border: 1px solid var(--glass-border);
        }

        .input-area {
            padding: 20px;
            background: rgba(0, 0, 0, 0.05);
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(5px);
            border: 1px solid var(--glass-border) !important;
            color: inherit !important;
            border-radius: 12px !important;
        }

        .typing-indicator {
            font-size: 0.8rem;
            opacity: 0.7;
            margin-bottom: 10px;
            display: none;
        }
    </style>
</head>

<body>
    <?php
    if (isset($_SESSION["u"])) {
    ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="glass-container">
                        <div class="chat-header">
                            <div class="d-flex align-items-center">
                                <!-- BACK BUTTON: Update 'home.php' to your actual dashboard link -->
                                <a href="StartingPage.php" class="btn-back me-3">
                                    <i class="bi bi-arrow-left me-1"></i> Back
                                </a>
                                <h4 class="mb-0"><i class="bi bi-robot me-2"></i>LMS-ChatBot</h4>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="themeSwitch">
                                <label class="form-check-label" for="themeSwitch"><i class="bi bi-moon-stars"></i></label>
                            </div>
                        </div>

                        <div id="chat-window" class="d-flex flex-column">
                            <div class="message bot-message">
                                Hello! I am your LMS assistant. How can I help you today?
                            </div>
                        </div>

                        <div id="typing" class="px-4 typing-indicator">
                            <span class="spinner-grow spinner-grow-sm me-1"></span> Bot is thinking...
                        </div>

                        <div class="input-area">
                            <div class="input-group">
                                <input type="text" id="userInput" class="form-control glass-input" placeholder="Ask something..." autocomplete="off">
                                <button class="btn btn-primary px-4" type="button" id="sendBtn">
                                    <i class="bi bi-send"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else {
        echo "<div class='container text-center mt-5'><p class='text-danger fw-bold'>Please Login First To Use this Option.</p></div>";
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const API_KEY = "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";
        const MODEL_ID = "stepfun/step-3.5-flash:free";

        const chatWindow = document.getElementById('chat-window');
        const userInput = document.getElementById('userInput');
        const sendBtn = document.getElementById('sendBtn');
        const themeSwitch = document.getElementById('themeSwitch');
        const typingIndicator = document.getElementById('typing');

        themeSwitch.addEventListener('change', () => {
            const theme = themeSwitch.checked ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
        });

        async function sendMessage() {
            const text = userInput.value.trim();
            if (!text) return;

            appendMessage(text, 'user');
            userInput.value = '';

            typingIndicator.style.display = 'block';
            chatWindow.scrollTop = chatWindow.scrollHeight;

            try {
                const response = await fetch("https://openrouter.ai/api/v1/chat/completions", {
                    method: "POST",
                    headers: {
                        "Authorization": `Bearer ${API_KEY}`,
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        "model": MODEL_ID,
                        "messages": [{
                            "role": "user",
                            "content": text
                        }]
                    })
                });

                const data = await response.json();
                const botReply = data.choices[0].message.content;
                appendMessage(botReply, 'bot');
            } catch (error) {
                appendMessage("Error: Could not connect to the AI.", 'bot');
            } finally {
                typingIndicator.style.display = 'none';
            }
        }

        function appendMessage(text, sender) {
            const msgDiv = document.createElement('div');
            msgDiv.classList.add('message');
            msgDiv.classList.add(sender === 'user' ? 'user-message' : 'bot-message');
            msgDiv.innerText = text;
            chatWindow.appendChild(msgDiv);
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }

        sendBtn.addEventListener('click', sendMessage);
        userInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });
    </script>
</body>

</html>