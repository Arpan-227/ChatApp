let currentPartner = 0;
const msgBox = document.getElementById('msgBox');
const inputMsg = document.getElementById('input_msg');
const imageInput = document.getElementById('image_input');

// Emoji picker
const button = document.querySelector('#emojiBtn');
const picker = new EmojiButton.EmojiButton();
picker.on('emoji', emoji => {
    inputMsg.value += emoji;
});
button.addEventListener('click', () => picker.togglePicker(button));

// Open chat with a partner
function openChat(partner_id, name) {
    currentPartner = partner_id;
    document.getElementById('chatWith').innerText = name;
    loadMessages();
}

// Load messages
function loadMessages() {
    if(currentPartner == 0) return;
    fetch(`readmsg.php?partner_id=${currentPartner}`)
    .then(r => r.text())
    .then(data => {
        msgBox.innerHTML = data;
        msgBox.scrollTop = msgBox.scrollHeight;
    });
}

// Auto-refresh messages
setInterval(() => {
    if(currentPartner != 0) loadMessages();
}, 1000);

// Send message
function sendMessage() {
    if(currentPartner == 0) return;

    const formData = new FormData();
    formData.append('receiver_id', currentPartner);
    formData.append('msg', inputMsg.value);
    if(imageInput.files[0]) formData.append('image', imageInput.files[0]);

    fetch('addmsg.php', {
        method: 'POST',
        body: formData
    }).then(() => {
        inputMsg.value = '';
        imageInput.value = '';
        loadMessages();
    });
}

// Enter key sends message
inputMsg.addEventListener('keydown', e => {
    if(e.key === 'Enter') sendMessage();
});
