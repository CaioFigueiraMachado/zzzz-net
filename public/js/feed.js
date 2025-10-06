document.addEventListener('DOMContentLoaded', () => {
    function attachEvents() {
        document.querySelectorAll('.curtir-btn').forEach(btn => {
            if (btn.dataset.bound) return;
            btn.dataset.bound = '1';
            btn.addEventListener('click', () => {
                const postId = btn.dataset.id;
                fetch(`../src/ajax_like.php`, {
                    method: 'POST',
                    headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body: `post_id=${postId}`
                }).then(()=> {
                    const countEl = document.querySelector(`#like-count-${postId}`);
                    let count = parseInt(countEl.innerText) || 0;
                    countEl.innerText = count + 1;
                });
            });
        });

        document.querySelectorAll('.comentario-form').forEach(form => {
            if (form.dataset.bound) return;
            form.dataset.bound = '1';
            form.addEventListener('submit', e => {
                e.preventDefault();
                const postId = form.dataset.post;
                const input = form.querySelector('input[name="comentario"]');
                const conteudo = input.value.trim();
                if (!conteudo) return;
                fetch(`../src/ajax_comment.php`, {
                    method: 'POST',
                    headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body: `post_id=${postId}&conteudo=${encodeURIComponent(conteudo)}`
                }).then(() => {
                    const lista = document.querySelector(`#comentarios-${postId}`);
                    const li = document.createElement('li');
                    li.innerHTML = `<strong>Você:</strong> ${conteudo}`;
                    lista.appendChild(li);
                    input.value = '';
                });
            });
        });
    }

    attachEvents();

    function refreshLikes() {
        const posts = Array.from(document.querySelectorAll('.post')).map(p => p.dataset.postId).filter(Boolean);
        if (posts.length===0) return;
        fetch(`../src/ajax_get_likes.php?post_ids=${posts.join(',')}`)
        .then(res => res.json())
        .then(data => {
            posts.forEach(id => {
                const el = document.querySelector(`#like-count-${id}`);
                if (el && data[id]) el.innerText = data[id];
            });
        });
    }

    setInterval(refreshLikes, 3000);
    setInterval(attachEvents, 1000);
});
