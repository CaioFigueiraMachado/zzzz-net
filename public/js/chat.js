let selectedUser = null;
let me = null;

document.addEventListener('click', (e) => {
    if (e.target && e.target.classList.contains('usuario')) {
        selectedUser = e.target.dataset.id;
        document.getElementById('to_user_id').value = selectedUser;
        carregarMensagens();
    }
});

document.addEventListener('submit', (e) => {
    if (e.target && e.target.id === 'chatForm') {
        e.preventDefault();
        const msg = document.getElementById('msg').value.trim();
        if (!selectedUser || !msg) return;
        fetch('../src/ajax_send_message.php', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`to_user_id=${selectedUser}&conteudo=${encodeURIComponent(msg)}`
        }).then(()=> {
            document.getElementById('msg').value='';
            carregarMensagens();
        });
    }
});

function carregarMensagens() {
    if (!selectedUser) return;
    fetch(`../src/ajax_get_messages.php?user_id=${selectedUser}`)
    .then(res=>res.json())
    .then(data => {
        me = data.me;
        const box = document.getElementById('mensagens');
        box.innerHTML = '';
        data.messages.forEach(m => {
            const p = document.createElement('div');
            p.className = 'message-bubble';
            if (m.from_user_id == data.me) {
                p.classList.add('own');
                p.innerHTML = `<div class="msg-text">${escapeHtml(m.conteudo)}</div><small>${m.data_envio}</small>`;
            } else {
                p.classList.add('other');
                p.innerHTML = `<strong>${escapeHtml(m.de)}</strong><div class="msg-text">${escapeHtml(m.conteudo)}</div><small>${m.data_envio}</small>`;
            }
            box.appendChild(p);
        });
        box.scrollTop = box.scrollHeight;
    });
}

setInterval(carregarMensagens, 2000);

function escapeHtml(unsafe) {
    return unsafe.replace(/[&<"']/g, function(m){ return {'&':'&amp;','<':'&lt;','"':'&quot;',"'":'&#039;'}[m]; });
}
