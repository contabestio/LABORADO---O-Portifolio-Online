const bot = document.documentElement;

let a = localStorage.getItem('modo') === '1' ? 1 : 0;

if (a === 1) {
  bot.style.setProperty('--fundo', '#242d38');
} else {
  bot.style.setProperty('--fundo', '#D5B893');
}

function modo() {
  if (a === 0) {
    bot.style.setProperty('--fundo', '#242d38');
    a = 1;
  } else {
    bot.style.setProperty('--fundo', '#D5B893');
    a = 0;
  }
  localStorage.setItem('modo', a);
}

