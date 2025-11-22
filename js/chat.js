let currentChatId = null;
const msgDiv = document.getElementById('msg');
const inputMsg = document.getElementById('input_msg');
const headerName = document.getElementById('chat-header-name');
const headerStatus = document.getElementById('chat-header-status');
const headerPic = document.getElementById('chat-header-pic');

// Emoji picker
const button = document.querySelector('.emoji-btn');
const picker = new EmojiButton();
picker.on('emoji', emoji => {
    inputMsg.value += emoji;
});
button.addEventListener('click', () => picker.togglePicker(button));

function openChat(userId, userName){
    currentChatId = userId;
    headerName.textContent = userName;

    // Fetch user status
    fetch(`get_status.php?user_id=${userId}`)
    .then(r=>r.json())
    .then(d=>{
        headerStatus.textContent = d.status==='online' ? 'Online' : `Last seen: ${d.last_seen}`;
        headerPic.src = 'uploads/'+d.profile_pic;
    });

    loadMessages();
}

function loadMessages(){
    if(!currentChatId) return;
    fetch(`readmsg.php?receiver_id=${currentChatId}`)
    .then(r=>r.text())
    .then(d=>{
        msgDiv.innerHTML = d;
        msgDiv.scrollTop = msgDiv.scrollHeight;
    });
}

// Send message
function sendMsg(){
    if(!currentChatId || !inputMsg.value) return;
    const msg = inputMsg.value;
    inputMsg.value = '';
    fetch(`addmsg.php?receiver_id=${currentChatId}&msg=${encodeURIComponent(msg)}`)
    .then(r=>loadMessages());
}

// Auto refresh every 1s
setInterval(()=>{ if(currentChatId) loadMessages(); }, 1000);

// Enter key send
inputMsg.addEventListener('keydown', (e)=>{
    if(e.key==='Enter') sendMsg();
});
