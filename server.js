const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const path = require('path');
const fs = require('fs');
const sqlite3 = require('sqlite3').verbose();

const app = express();
const server = http.createServer(app);
const io = socketIo(server);

const db = new sqlite3.Database('./chat.db');

// Cria a tabela de mensagens caso não exista
db.run(`
  CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    fromUser TEXT,
    toUser TEXT,
    content TEXT,
    type TEXT,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
  )
`);

const users = {}; // Mapeia username -> socket.id

app.use(express.static(path.join(__dirname, 'public')));

io.on('connection', (socket) => {
    console.log('Usuário conectado:', socket.id);

    socket.on('registerUser', (username) => {
        users[username] = socket.id;
        socket.username = username;
        io.emit('updateUserList', Object.keys(users));
    });

    // Envio de mensagem privada (texto ou imagem)
    socket.on('privateMessage', ({ toUsername, message, type }) => {
        const recipientSocketId = users[toUsername];
        if (recipientSocketId) {
            io.to(recipientSocketId).emit('receivePrivateMessage', {
                fromUsername: socket.username,
                message,
                type
            });

            // Armazenar no banco de dados
            storeMessage(socket.username, toUsername, message, type);
        }
    });

    // Solicitar mensagens antigas ao trocar de chat
    socket.on('loadMessageHistory', (withUsername) => {
        db.all(`
          SELECT * FROM messages
          WHERE (fromUser = ? AND toUser = ?) OR (fromUser = ? AND toUser = ?)
          ORDER BY timestamp ASC
        `, [socket.username, withUsername, withUsername, socket.username], (err, rows) => {
            if (err) {
                console.error(err);
                return;
            }
            socket.emit('messageHistory', rows);
        });
    });

    socket.on('disconnect', () => {
        if (socket.username) {
            delete users[socket.username];
            io.emit('updateUserList', Object.keys(users));
        }
    });

    function storeMessage(from, to, content, type) {
        db.run(`
          INSERT INTO messages (fromUser, toUser, content, type)
          VALUES (?, ?, ?, ?)
        `, [from, to, content, type], (err) => {
            if (err) {
                console.error('Erro ao salvar mensagem no banco de dados', err);
            }
        });
    }
});

const PORT = process.env.PORT || 3000;
server.listen(PORT, () => {
    console.log(`Servidor rodando na porta ${PORT}`);
});
