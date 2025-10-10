document.querySelectorAll('.comentario-form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const postId = this.getAttribute('data-post');
        const input = this.querySelector('input[name="comentario"]');
        const comentario = input.value.trim();
        if (!comentario) return;
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        fetch('comentar.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: 'post_id=' + encodeURIComponent(postId) + '&comentario=' + encodeURIComponent(comentario)
        })
        .then(res => res.text())
        .then(html => {
            input.value = '';
            btn.disabled = false;
            // Adiciona o comentário no final da lista
            document.querySelector('#comentarios-' + postId).insertAdjacentHTML('beforeend', html);
        })
        .catch(()=>{ btn.disabled = false; });
    });
});