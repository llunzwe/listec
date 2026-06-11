<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LISTEC Assistant</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .chat-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #062958;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 30px;
            cursor: pointer;
            z-index: 9999;
        }

        .chatbot {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 380px;
            max-width: calc(100vw - 20px);
            height: 650px;
            max-height: calc(100vh - 100px);

            background: #fff;
            border: 1px solid #ddd;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
            z-index: 9999;

            display: flex;
            flex-direction: column;
        }

        .hidden {
            display: none;
        }

        .chat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #ddd;
            background: #062958;
            color: #fff;
        }

        .chat-header h3 {
            color: #fff;
        }

        .chat-header p {
            font-size: 12px;
            color: #dbe5ff;
        }

        .close-btn {
            border: none;
            background: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        .quick-actions {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .quick-actions button {
            background: #eaf2ff;
            color: #0066cc;
            border: none;
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
        }

        .messages {
            flex: 1;
            overflow-y: auto;
            background: #f8f8f8;
            padding: 15px;
        }

        .message {
            max-width: 85%;
            padding: 10px 14px;
            border-radius: 18px;
            margin-bottom: 10px;
            word-wrap: break-word;
            white-space: pre-line;
            line-height: 1.5;
        }

        .user {
            background: #062958;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .bot {
            background: white;
            border: 1px solid #ddd;
            color: #333;
            margin-right: auto;
            border-bottom-left-radius: 4px;
        }

        .chat-input {
            display: flex;
            gap: 10px;
            padding: 15px;
            border-top: 1px solid #ddd;
        }

        .chat-input input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .chat-input button {
            background: #062958;
            color: #fff;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .size-6 {
            width: 26px;
            height: 26px;
        }

        @media (max-width: 768px) {

            .chatbot {
                width: calc(100vw - 20px);
                height: calc(100vh - 80px);
                left: 10px;
                right: 10px;
                bottom: 10px;
                border-radius: 15px;
            }

            .chat-toggle {
                right: 15px;
                bottom: 15px;
            }

            .quick-actions {
                flex-wrap: nowrap;
                overflow-x: auto;
            }

            .quick-actions button {
                white-space: nowrap;
            }

            .chat-input input {
                font-size: 16px;
            }

            .message {
                max-width: 90%;
            }
        }

    </style>
</head>

<body>

<button id="openChatBtn" class="chat-toggle">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
         class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z"/>
    </svg>
</button>

<div id="chatbot" class="chatbot hidden">

    <div class="chat-header">
        <div>
            <h3>LISTEC Assistant</h3>
            <p>Admissions & Student Information</p>
        </div>

        <button id="closeChatBtn" class="close-btn">×</button>
    </div>

    <div class="quick-actions">
        <button onclick="quickAsk('courses')">Courses</button>
        <button onclick="quickAsk('apply')">Apply</button>
        <button onclick="quickAsk('fees')">Fees</button>
        <button onclick="quickAsk('accreditation')">Accreditation</button>
        <button onclick="quickAsk('contact')">Contact</button>
    </div>

    <div id="messages" class="messages">

        <div class="message bot">
            👋 Welcome to LISTEC (Limpopo Institute of Science and Technology).

            I can help you with:

            • Courses and faculties
            • Online and campus learning
            • Admissions and applications
            • Accreditation information
            • Registration requirements
            • Contact details

            Ask me anything about LISTEC.
        </div>

    </div>

    <div class="chat-input">
        <input type="text" id="messageInput" placeholder="Type your question...">
        <button onclick="sendMessage()">Send</button>
    </div>

</div>

<script>
    // IIFE (Immediately Invoked Function Expression)
    // This creates a local scope and prevents variable redeclaration conflicts
    (function() {
        const chatbot = document.getElementById("chatbot");
        const openBtn = document.getElementById("openChatBtn");
        const closeBtn = document.getElementById("closeChatBtn");
        const messagesDiv = document.getElementById("messages");
        const input = document.getElementById("messageInput");

        openBtn.addEventListener("click", () => {
            chatbot.classList.remove("hidden");
        });

        closeBtn.addEventListener("click", () => {
            chatbot.classList.add("hidden");
        });

        input.addEventListener("keypress", function (e) {
            if (e.key === "Enter") {
                sendMessage();
            }
        });

        function addMessage(sender, text) {
            const div = document.createElement("div");
            div.classList.add("message");
            div.classList.add(sender);
            div.textContent = text;
            messagesDiv.appendChild(div);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        function quickAsk(question) {
            sendMessage(question);
        }

        function sendMessage(customText = null) {
            const text = customText || input.value.trim();
            if (!text) return;

            addMessage("user", text);

            fetch("includes/responses.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "message=" + encodeURIComponent(text)
            })
                .then(response => response.text())
                .then(reply => {
                    addMessage("bot", reply);
                })
                .catch(() => {
                    addMessage("bot", "Sorry, I am unable to connect right now. Please try again.");
                });

            input.value = "";
        }

        // Expose quickAsk and sendMessage to the global scope
        // so inline onclick attributes in HTML still work.
        window.quickAsk = quickAsk;
        window.sendMessage = sendMessage;
    })();
</script>

</body>
</html>