```php
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Box Tự Động</title>

    <!-- Icon -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            margin:0;
            padding:0;
            font-family: Arial, sans-serif;
            background:#f3e8ff;
        }

        /* Nút mở chat */
        .open-chat{
            position:fixed;
            bottom:20px;
            right:20px;
            width:65px;
            height:65px;
            background:#7e22ce;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            color:white;
            font-size:28px;
            cursor:pointer;
            box-shadow:0 4px 12px rgba(0,0,0,0.3);
        }

        /* Khung chat */
        .chat-box{
            position:fixed;
            bottom:100px;
            right:20px;
            width:350px;
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,0.2);
            display:none;
        }

        /* Header */
        .chat-header{
            background:#7e22ce;
            color:white;
            padding:15px;
            font-size:18px;
            font-weight:bold;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .chat-header i{
            font-size:22px;
        }

        /* Nội dung chat */
        .chat-content{
            height:320px;
            padding:10px;
            overflow-y:auto;
            background:#faf5ff;
        }

        /* Tin nhắn */
        .message{
            margin:10px 0;
            padding:10px 14px;
            border-radius:12px;
            max-width:75%;
            word-wrap:break-word;
        }

        .bot{
            background:#e9d5ff;
            color:#4c1d95;
        }

        .user{
            background:#7e22ce;
            color:white;
            margin-left:auto;
        }

        /* Footer */
        .chat-footer{
            display:flex;
            border-top:1px solid #ddd;
        }

        .chat-footer input{
            flex:1;
            border:none;
            padding:14px;
            outline:none;
            font-size:15px;
        }

        .chat-footer button{
            width:60px;
            border:none;
            background:#7e22ce;
            color:white;
            font-size:18px;
            cursor:pointer;
        }

        .chat-footer button:hover{
            background:#6b21a8;
        }

    </style>
</head>
<body>

    <!-- Nút mở chat -->
    <div class="open-chat" onclick="toggleChat()">
        <i class="fa-solid fa-comments"></i>
    </div>

    <!-- Chat Box -->
    <div class="chat-box" id="chatBox">

        <div class="chat-header">
            <i class="fa-solid fa-headset"></i>
            Hỗ trợ khách hàng
        </div>

        <div class="chat-content" id="chatContent">

            <div class="message bot">
                Xin chào 👋<br>
                Tôi có thể hỗ trợ gì cho bạn?
            </div>

        </div>

        <div class="chat-footer">
            <input type="text" id="userInput"
            placeholder="Nhập tin nhắn...">

            <button onclick="sendMessage()">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>

    </div>

<script>

    // Mở / đóng chat
    function toggleChat(){

        let chatBox = document.getElementById("chatBox");

        if(chatBox.style.display == "block"){
            chatBox.style.display = "none";
        }else{
            chatBox.style.display = "block";
        }
    }

    // Gửi tin nhắn
    function sendMessage(){

        let input = document.getElementById("userInput");
        let message = input.value.trim();

        if(message == "") return;

        let chatContent = document.getElementById("chatContent");

        // Tin nhắn người dùng
        let userMessage = document.createElement("div");
        userMessage.className = "message user";
        userMessage.innerHTML = message;

        chatContent.appendChild(userMessage);

        // Auto reply
        let botReply = document.createElement("div");
        botReply.className = "message bot";

        let reply = "";

        let text = message.toLowerCase();

        if(text.includes("xin chào")){
            reply = "Chào bạn 💜 Tôi có thể giúp gì cho bạn?";
        }
        else if(text.includes("giá")){
            reply = "Bạn vui lòng cho biết sản phẩm muốn xem giá nhé.";
        }
        else if(text.includes("liên hệ")){
            reply = "Bạn có thể liên hệ số: 0123 456 789";
        }
        else if(text.includes("cảm ơn")){
            reply = "Rất vui được hỗ trợ bạn ❤️";
        }
        else{
            reply = "Xin lỗi, tôi chưa hiểu câu hỏi của bạn 😅";
        }

        setTimeout(() => {

            botReply.innerHTML = reply;
            chatContent.appendChild(botReply);

            chatContent.scrollTop =
            chatContent.scrollHeight;

        }, 500);

        input.value = "";

        chatContent.scrollTop =
        chatContent.scrollHeight;
    }

    // Enter để gửi
    document.getElementById("userInput")
    .addEventListener("keypress", function(e){

        if(e.key === "Enter"){
            sendMessage();
        }

    });

</script>

</body>
</html>
```
