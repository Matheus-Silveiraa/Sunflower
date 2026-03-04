const socket = io();

let currentPrivateChat = ''; // Armazena o nome do usuário atual
const userList = document.getElementById('user-list');
const chatWindow = document.getElementById('chat-window');
const messageInput = document.getElementById('message-input');
const chatForm = document.getElementById('chat-form');
const fileInput = document.getElementById('file-input');

// Atualizar a lista de usuários conectados
function updateUserList(users) {
    userList.innerHTML = '';
    users.forEach((user) => {
        if (user !== socket.username) {
            const userElement = document.createElement('div');
            userElement.className = 'user';
            userElement.innerHTML = `
                <img src="Imagens/user.png" class="user-avatar" alt="avatar">
                <span class="user-name">${user}</span>
            `;
            userElement.addEventListener('click', () => {
                currentPrivateChat = user;
                openPrivateChatWindow(user);
                loadMessageHistory(user);
            });
            userList.appendChild(userElement);
        }
    });
}

// Abrir janela de chat privado
function openPrivateChatWindow(username) {
    chatWindow.innerHTML = ''; // Limpa a janela
    const chatHeader = document.createElement('h2');
    chatHeader.textContent = `Chat com ${username}`;
    chatWindow.appendChild(chatHeader);
}

// Adicionar mensagens no chat
function addMessage(message, fromUsername, type = 'text') {
    const messageElement = document.createElement('p');
    const messageClass = (fromUsername === `${username}`) ? 'sent' : 'received';
    messageElement.classList.add(messageClass);
    
    if (type === 'text') {
        messageElement.textContent = `${fromUsername}: ${message}`;
    } else if (type === 'image') {
        const img = document.createElement('img');
        img.src = message;
        img.style.maxWidth = '200px';
        messageElement.innerHTML = `${fromUsername}: `;
        messageElement.appendChild(img);
    }

    chatWindow.appendChild(messageElement);
    chatWindow.scrollTop = chatWindow.scrollHeight;
}

// Função para enviar mensagem
function sendMessage() {
    const message = messageInput.value.trim();
    if (message && currentPrivateChat) {
        socket.emit('privateMessage', { toUsername: currentPrivateChat, message, type: 'text' });
        addMessage(message, `${username}`, 'text');
        messageInput.value = ''; // Limpa a área de texto
    }
}

// Evento de tecla no textarea
messageInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) { // Verifica Enter sem Shift
        e.preventDefault(); // Evita quebra de linha
        sendMessage();
    }
});


// Envio de mensagem privada (texto)
chatForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const message = messageInput.value.trim();
    if (message && currentPrivateChat) {
        socket.emit('privateMessage', { toUsername: currentPrivateChat, message, type: 'text' });
        addMessage(message, `${username}`, 'text');
        messageInput.value = '';
    }
});


// Envio de arquivos (imagens)
fileInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file && currentPrivateChat) {
        const reader = new FileReader();
        reader.onload = () => {
            const fileContent = reader.result; // base64
            socket.emit('privateMessage', {
                toUsername: currentPrivateChat,
                message: fileContent,
                type: 'image'
            });
            addMessage(fileContent, `${username}`, 'image');
        };
        reader.readAsDataURL(file); // Converte para base64
    }
});

// Receber mensagens privadas
socket.on('receivePrivateMessage', ({ fromUsername, message, type }) => {
    if (fromUsername === currentPrivateChat) {
        addMessage(message, fromUsername, type);
    } else {
        notifyUser(fromUsername); // Notifica o usuário
    }
});

// Notificação de nova mensagem
function notifyUser(fromUsername) {
    alert(`Nova mensagem de ${fromUsername}`);
}

// Carregar histórico de mensagens
function loadMessageHistory(withUsername) {
    socket.emit('loadMessageHistory', withUsername);
}

// Exibir histórico de mensagens
socket.on('messageHistory', (history) => {
    history.forEach(({ fromUser, content, type }) => {
        addMessage(content, fromUser, type);
    });
});

// Atualizar a lista de usuários conectados
socket.on('updateUserList', (users) => {
    updateUserList(users);
});

// Registrar o usuário
const username = prompt('Digite seu nome de usuário:');
if (username) {
    socket.emit('registerUser', username);
    socket.username = username;
}
