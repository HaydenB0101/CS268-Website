const toggleButton = document.getElementById('theme-toggle');

const savedTheme = localStorage.getItem('theme');
const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
  document.body.setAttribute('data-theme', 'dark');
} else {
  document.body.setAttribute('data-theme', 'light');
}

toggleButton.addEventListener('click', () => {
  const currentTheme = document.body.getAttribute('data-theme');
  let newTheme = 'light';

  if (currentTheme === 'light') {
    newTheme = 'dark';
  }

  document.body.setAttribute('data-theme', newTheme);

  localStorage.setItem('theme', newTheme);
});
