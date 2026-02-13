<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student-Teacher Live Session</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            font-family: Arial, sans-serif;
            background-color: rgb(7, 7, 7);
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .top-message {
            font-size: 20px;
            font-weight: bold;
            color: white;
            background-color: rgb(1, 1, 1);
            text-align: center;
            padding: 15px;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 10;
        }

        .video-container {
            width: 100vw;
            height: calc(100vh - 200px);
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 50px;
        }

        #meet {
            width: 100%;
            height: 100%;
        }

        .chat-container {
            width: 100%;
            background-color: rgb(20, 20, 20);
            padding: 10px;
            position: fixed;
            bottom: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        #chatBox {
            width: 80%;
            height: 150px;
            border: 1px solid white;
            overflow-y: scroll;
            background-color: white;
            padding: 5px;
            color: black;
        }

        .input-section {
            width: 100%;
            background-color: rgb(20, 20, 20);
            padding: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            position: fixed;
            bottom: 0;
        }
        
        .input-section input {
            padding: 8px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
        }

        .input-section button {
            padding: 8px 12px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
    <script>
        let ws = new WebSocket("ws://localhost:8080/chat");

        ws.onopen = function() {
            console.log("Connected to WebSocket server");
        };

        ws.onmessage = function(event) {
            let data = JSON.parse(event.data);
            let chatBox = document.getElementById("chatBox");
            chatBox.innerHTML += <p><strong>${data.username}:</strong> ${data.message}</p>;
        };

        function sendMessage() {
            let message = document.getElementById("message").value;
            let username = document.getElementById("username").value;
            if (message.trim() !== "") {
                ws.send(JSON.stringify({ username: username, message: message }));
                document.getElementById("message").value = "";
            }
        }

        function uploadData() {
            const linkInput = document.getElementById("linkUpload").value;
            if (linkInput.trim() !== "") {
                fetch("save_call.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ link: linkInput })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message ? "Success: " + data.message : "Error: " + data.error);
                })
                .catch(error => console.error("Error:", error));
            } else {
                alert("Please enter a link.");
            }
        }
    </script>
</head>
<body>
    <div class="top-message">Welcome to the Live Student-Teacher Session! Engage, Learn, and Collaborate.</div>
    
    <div class="video-container">
        <div id="meet"></div>
    </div>
    <div class="input-section">
        <input type="text" id="linkUpload" placeholder="Enter or paste a link...">
        <button onclick="uploadData()">Upload</button>
    </div>

    <script src="https://meet.jit.si/external_api.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const domain = "meet.jit.si";
            const roomName = "Live_Class_" + Math.floor(Math.random() * 10000);
            const options = {
                roomName: roomName,
                width: "100%",
                height: "100%",
                parentNode: document.querySelector("#meet"),
                interfaceConfigOverwrite: {
                    SHOW_JITSI_WATERMARK: false,
                    SHOW_WATERMARK_FOR_GUESTS: false,
                },
                configOverwrite: {
                    enableWelcomePage: false,
                    prejoinPageEnabled: false,
                }
            };
            const api = new JitsiMeetExternalAPI(domain, options);
            console.log(`Join the live class at: https://meet.jit.si/${roomName}`);
            
        });
        function uploadData() {
    const linkInput = document.getElementById("linkUpload").value;

    if (linkInput.trim() !== "") {
        fetch("save_call.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ link: linkInput })
        })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                alert("Success: " + data.message);
            } else {
                alert("Error: " + data.error);
            }
        })
        .catch(error => console.error("Error:", error));
    } else {
        alert("Please enter a link.");
    }
}
    </script>
</body>
</html>
