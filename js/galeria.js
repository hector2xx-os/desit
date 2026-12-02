// Carrusel tipo "coverflow": la foto activa al centro y las demás apiladas a los lados,
// más pequeñas y oscuras, tapadas en parte por la del centro.
document.addEventListener('DOMContentLoaded', function () {
    const carrusel = document.getElementById('carruselTrabajos');
    if (!carrusel) return;

    const fotos      = Array.from(carrusel.querySelectorAll('.cf-item'));
    const miniaturas = Array.from(carrusel.querySelectorAll('.miniaturas button'));
    const fondo      = carrusel.querySelector('.cf-fondo');
    const contador   = carrusel.querySelector('.contador');
    const titulo     = carrusel.querySelector('.cf-texto h2');
    const total      = fotos.length;
    let activa = 0;
    let temporizador;

    // Tamaño y brillo según qué tan lejos está cada foto del centro
    const niveles = [
        { escala: 1,   giro: 0,  brillo: 1,   visible: 1    }, // centro
        { escala: .72, giro: 28, brillo: .45, visible: .42 }, // primera a cada lado
        { escala: .55, giro: 34, brillo: .28, visible: .38 }, // segunda a cada lado
    ];

    const dosCifras = n => String(n).padStart(2, '0');

    function acomodar() {
        // ancho real (sin escalar) de cada foto
        const anchos = fotos.map(f => f.offsetWidth);

        fotos.forEach(function (foto, i) {
            // distancia al centro, dando la vuelta (la última queda a la izquierda de la primera)
            let d = i - activa;
            if (d >  total / 2) d -= total;
            if (d < -total / 2) d += total;

            const lado      = Math.sign(d);
            const distancia = Math.abs(d);

            if (distancia > 2) { // las lejanas se esconden detrás
                foto.style.transform = `translate(-50%,-50%) translateX(${lado * 40}%) scale(.4)`;
                foto.style.opacity = 0;
                foto.style.zIndex = 1;
                foto.style.pointerEvents = 'none';
                foto.classList.remove('activa');
                return;
            }

            // posición horizontal: cada foto asoma solo una parte por detrás de la anterior
            let x = 0;
            let bordeAnterior = anchos[activa] / 2;
            for (let paso = 1; paso <= distancia; paso++) {
                const j = (activa + lado * paso + total) % total;
                const anchoVisible = anchos[j] * niveles[paso].escala;
                x = bordeAnterior - anchoVisible / 2 + anchoVisible * niveles[paso].visible;
                bordeAnterior = x + anchoVisible / 2;
            }

            const n = niveles[distancia];
            foto.style.transform =
                `translate(-50%,-50%) translateX(${lado * x}px) scale(${n.escala}) rotateY(${-lado * n.giro}deg)`;
            foto.style.filter = `brightness(${n.brillo}) grayscale(${distancia ? .5 : 0})`;
            foto.style.opacity = 1;
            foto.style.zIndex = 10 - distancia;
            foto.style.pointerEvents = 'auto';
            foto.classList.toggle('activa', distancia === 0);
        });

        miniaturas.forEach((m, i) => m.classList.toggle('activa', i === activa));
        fondo.style.backgroundImage = `url('${fotos[activa].querySelector('img').src}')`;
        contador.textContent = dosCifras(activa + 1) + ' / ' + dosCifras(total);
        titulo.textContent = fotos[activa].dataset.texto;
    }

    function irA(i) {
        activa = (i + total) % total;
        acomodar();
        reiniciarAutoplay();
    }

    // Avanza solo cada 5 segundos; se pausa con el mouse encima
    function reiniciarAutoplay() {
        clearInterval(temporizador);
        temporizador = setInterval(() => irA(activa + 1), 5000);
    }
    carrusel.addEventListener('mouseenter', () => clearInterval(temporizador));
    carrusel.addEventListener('mouseleave', reiniciarAutoplay);

    // Flechas, clic en las fotos de los lados y miniaturas
    carrusel.querySelector('.cf-anterior').addEventListener('click', () => irA(activa - 1));
    carrusel.querySelector('.cf-siguiente').addEventListener('click', () => irA(activa + 1));
    fotos.forEach((f, i) => f.addEventListener('click', () => { if (i !== activa) irA(i); }));
    miniaturas.forEach((m, i) => m.addEventListener('click', () => irA(i)));

    // Teclado: flechas izquierda y derecha
    document.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft')  irA(activa - 1);
        if (e.key === 'ArrowRight') irA(activa + 1);
    });

    // Deslizar con el dedo en el teléfono
    let inicioX = null;
    carrusel.addEventListener('touchstart', e => { inicioX = e.touches[0].clientX; }, { passive: true });
    carrusel.addEventListener('touchend', function (e) {
        if (inicioX === null) return;
        const dx = e.changedTouches[0].clientX - inicioX;
        if (Math.abs(dx) > 40) irA(activa + (dx < 0 ? 1 : -1));
        inicioX = null;
    });

    window.addEventListener('resize', acomodar);
    acomodar();
    reiniciarAutoplay();
});
