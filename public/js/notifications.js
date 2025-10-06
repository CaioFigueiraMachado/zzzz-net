setInterval(() => {
  fetch('../src/ajax_get_notifications.php')
    .then(r => r.json())
    .then(nots => {
      const bell = document.getElementById('notif-count');
      if (nots.length > 0) {
        bell.innerText = nots.length;
        bell.style.display = 'inline-block';
      } else {
        bell.style.display = 'none';
      }
    });
}, 4000);
