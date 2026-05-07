<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$other_id = intval($_GET['user_id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$other_id);
$stmt->execute();
$other = $stmt->get_result()->fetch_assoc();

if(!$other) die("User not found");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Chat</title>

<style>
body{margin:0;font-family:Segoe UI;background:#f0f2f5;}

.header{
    background:white;
    padding:12px;
    border-bottom:1px solid #ddd;
    font-weight:bold;
    display:flex;
    justify-content:space-between;
}

.chat-box{
    height:70vh;
    overflow:auto;
    padding:10px;
    display:flex;
    flex-direction:column;
    gap:8px;
}

.msg{
    max-width:70%;
    padding:10px;
    border-radius:15px;
}

.sent{background:#83b89f;color:white;align-self:flex-end;}
.received{background:white;align-self:flex-start;}

.send-box{
    display:flex;
    padding:10px;
    background:white;
    gap:10px;
    border-top:1px solid #ddd;
}

.send-box input{
    flex:1;
    padding:10px;
    border-radius:20px;
    border:1px solid #ccc;
}

.send-box button{
    background:#83b89f;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:20px;
}

.tools{
    display:flex;
    gap:10px;
    padding:8px;
    background:white;
}

.emoji-box{
    display:none;
    position:absolute;
    bottom:80px;
    background:white;
    padding:10px;
    border-radius:10px;
}

</style>
</head>

<body>

<div class="header">
<?= $other['first_name']." ".$other['last_name'] ?>
</div>

<div id="chatBox" class="chat-box"></div>

<div class="tools">
<label>📷<input type="file" id="imgInput" hidden onchange="sendImage()"></label>
<button onclick="startVoice()">🎤</button>
<button onclick="toggleEmoji()">😊</button>
</div>

<div id="emojiBox" class="emoji-box"></div>

<form class="send-box" onsubmit="sendMessage(); return false;">
<input type="text" id="msgInput">
<button>Send</button>
</form>

<script>
let input=document.getElementById("msgInput");

/* emoji */
function toggleEmoji(){
let box=document.getElementById("emojiBox");
box.style.display = box.style.display=="block"?"none":"block";

box.innerHTML="";
["😀","😂","😍","😎","😭","👍","❤️","🔥"].forEach(e=>{
let s=document.createElement("span");
s.innerHTML=e;
s.onclick=()=>input.value+=e;
box.appendChild(s);
});
}

/* send message */
function sendMessage(){
let msg=input.value.trim();
if(msg=="")return;

fetch("send_message.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:"message="+encodeURIComponent(msg)+"&user_id=<?= $other_id ?>"
});

input.value="";
loadMessages();
}

/* image */
function sendImage(){
let file=document.getElementById("imgInput").files[0];
let form=new FormData();
form.append("image",file);
form.append("user_id","<?= $other_id ?>");

fetch("send_image.php",{method:"POST",body:form})
.then(()=>loadMessages());
}

/* voice */
let mediaRecorder;
let chunks=[];
function startVoice(){
navigator.mediaDevices.getUserMedia({audio:true})
.then(stream=>{
mediaRecorder=new MediaRecorder(stream);
mediaRecorder.start();

mediaRecorder.ondataavailable=e=>chunks.push(e.data);

mediaRecorder.onstop=()=>{
let blob=new Blob(chunks,{type:"audio/webm"});
let form=new FormData();
form.append("audio",blob);
form.append("user_id","<?= $other_id ?>");

fetch("send_voice.php",{method:"POST",body:form})
.then(()=>loadMessages());

chunks=[];
};

setTimeout(()=>mediaRecorder.stop(),4000);
});
}

/* load messages */
function loadMessages(){
fetch("load_messages.php?user_id=<?= $other_id ?>")
.then(r=>r.text())
.then(d=>{
let box=document.getElementById("chatBox");
box.innerHTML=d;
box.scrollTop=box.scrollHeight;
});
}

setInterval(loadMessages,1500);
</script>

</body>
</html>