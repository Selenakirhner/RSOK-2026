document.addEventListener('DOMContentLoaded', function () {
    inicijalizujValidaciju();
    inicijalizujPotvrde();
    sakrijPorukeUspeha();
    inicijalizujPretragu();
});

/* ---------- Validacija forme ---------- */
function inicijalizujValidaciju() {
    document.querySelectorAll('form[data-validate]').forEach(function (forma) {
        forma.addEventListener('submit', function (dogadjaj) {
            var ispravno = true;
            var prvoNeispravno = null;

            forma.querySelectorAll('input, select, textarea').forEach(function (polje) {
                var poruka = proveriPolje(polje);
                prikaziGresku(polje, poruka);

                if (poruka) {
                    ispravno = false;
                    if (!prvoNeispravno) {
                        prvoNeispravno = polje;
                    }
                }
            });

            if (!ispravno) {
                dogadjaj.preventDefault();
                prvoNeispravno.focus();
            } else if (forma.hasAttribute('data-demo')) {
                dogadjaj.preventDefault(); 
                forma.reset();
                prikaziUspeh('Hvala! Vaša poruka je poslata.');
            }
        });

        forma.addEventListener('input', function (dogadjaj) {
            prikaziGresku(dogadjaj.target, '');
        });
    });
}

function proveriPolje(polje) {
    var vrednost = polje.value.trim();

    if (polje.required && vrednost === '') {
        return 'Ovo polje je obavezno.';
    }
    if (polje.type === 'email' && vrednost !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(vrednost)) {
        return 'Unesite ispravnu email adresu.';
    }
    if (polje.minLength > 0 && vrednost !== '' && polje.value.length < polje.minLength) {
        return polje.dataset.porukaMin || 'Unesite najmanje ' + polje.minLength + ' karaktera.';
    }
    if (polje.type === 'date' && vrednost !== '' && polje.min && vrednost < polje.min) {
        return 'Datum ne može biti u prošlosti.';
    }
    if (polje.type === 'date' && vrednost !== '' && polje.hasAttribute('data-bez-nedelje')
        && new Date(vrednost + 'T12:00:00').getDay() === 0) {
        return 'Salon ne radi nedeljom. Izaberite drugi dan.';
    }
    if (polje.type === 'time' && vrednost !== '') {
        if (polje.min && vrednost < polje.min) {
            return 'Najranije vreme je ' + polje.min + '.';
        }
        if (polje.max && vrednost > polje.max) {
            return 'Najkasnije vreme je ' + polje.max + '.';
        }
    }
    return '';
}

function prikaziGresku(polje, poruka) {
    var omot = polje.closest('.polje');
    if (!omot) {
        return;
    }

    var stara = omot.querySelector('.polje-greska');
    if (stara) {
        stara.remove();
    }
    omot.classList.toggle('ima-gresku', poruka !== '');

    if (poruka !== '') {
        var element = document.createElement('span');
        element.className = 'polje-greska';
        element.textContent = poruka;
        omot.appendChild(element);
    }
}

/* ---------- Potvrda brisanja ---------- */
function inicijalizujPotvrde() {

    document.addEventListener('submit', function (dogadjaj) {
        var poruka = dogadjaj.target.dataset ? dogadjaj.target.dataset.confirm : null;
        if (poruka && !confirm(poruka)) {
            dogadjaj.preventDefault();
        }
    });


    document.addEventListener('click', function (dogadjaj) {
        var link = dogadjaj.target.closest('a[data-confirm]');
        if (link && !confirm(link.dataset.confirm)) {
            dogadjaj.preventDefault();
        }
    });
}

/* ---------- Automatsko sakrivanje poruka o uspehu ---------- */
function sakrijPoruku(poruka) {
    setTimeout(function () {
        poruka.classList.add('sakrivena');
        setTimeout(function () {
            poruka.style.display = 'none';
        }, 400); 
    }, 3000);
}

function sakrijPorukeUspeha() {
    document.querySelectorAll('.poruka-uspeh').forEach(sakrijPoruku);
}

/* ---------- Pretraga u tabelama ---------- */
function inicijalizujPretragu() {
    document.querySelectorAll('input[data-pretraga]').forEach(function (unos) {
        var tabela = document.getElementById(unos.dataset.pretraga);
        if (!tabela) {
            return;
        }

        unos.addEventListener('input', function () {
            var trazeno = unos.value.trim().toLowerCase();

            tabela.querySelectorAll('tbody tr').forEach(function (red) {
                var tekst = red.textContent.toLowerCase();
                red.style.display = tekst.indexOf(trazeno) !== -1 ? '' : 'none';
            });
        });
    });
}

/* ---------- Kontakt forma ---------- */
function prikaziUspeh(tekst) {
    var poruka = document.createElement('div');
    poruka.className = 'poruka poruka-uspeh';
    poruka.setAttribute('role', 'status');
    poruka.textContent = tekst;
    document.querySelector('main').prepend(poruka);
    sakrijPoruku(poruka);
}
