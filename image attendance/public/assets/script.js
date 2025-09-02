// Simple tab switching for index.php
const links = document.querySelectorAll('.tab-link');
const tabs = document.querySelectorAll('.tab');

links.forEach(link => {
  link.addEventListener('click', (e) => {
    e.preventDefault();
    const id = link.dataset.tab;
    links.forEach(l=>l.classList.remove('active'));
    link.classList.add('active');
    tabs.forEach(t=>t.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    history.replaceState(null, '', `#${id}`);
  });
});

// Open tab from URL hash on load
const hash = location.hash.replace('#','');
if (hash && document.getElementById(hash)) {
  document.querySelector(`.tab-link[data-tab="${hash}"]`)?.click();
}
