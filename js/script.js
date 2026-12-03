const bot = document.documentElement;
    let a = 0;
    function modo() {
      if (a == 0) {
        bot.style.setProperty('--fundo', '#242d38')
        ;
        a = 1;
      } else {
        ;
        bot.style.setProperty('--fundo', '#D5B893')
        a = 0;
      }
    }