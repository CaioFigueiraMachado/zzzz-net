let currentChatUserId = null;
let pollingInterval = null;

document.querySelectorAll('.usuario').forEach(function(userItem) {
    userItem.onclick = function() {
        currentChatUserId = this.getAttribute('data-id');
        document.getElementById('to_user_id').value = currentChatUserId;
        carregarMensagens(currentChatUserId);

        // Limpa polling anterior, se houver
        if (pollingInterval) clearInterval(pollingInterval);

        // Inicia polling
        pollingInterval = setInterval(function() {
            carregarMensagens(currentChatUserId);
        }, 2000);
    };
});

function carregarMensagens(toUserId) {
    fetch('carregar_mensagens.php?to=' + toUserId)
        .then(res => res.text())
        .then(html => {
            document.getElementById('mensagens').innerHTML = html;
        });
}

document.getElementById('chatForm').onsubmit = function(e) {
    e.preventDefault();
    let toUserId = document.getElementById('to_user_id').value;
    let msg = document.getElementById('msg').value;
    if (!toUserId) return alert('Selecione um usuário!');
    fetch('enviar_mensagem.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'to=' + encodeURIComponent(toUserId) + '&msg=' + encodeURIComponent(msg)
    }).then(() => {
        document.getElementById('msg').value = '';
        carregarMensagens(toUserId);
    });
};