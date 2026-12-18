// Las animaciones empiezan paradas. El botón [data-play] arranca o pausa la de su tarjeta.
document.querySelectorAll('[data-play]').forEach(boton => {
    const img = boton.parentElement.querySelector('img[data-imagenes]');
    const imagenes = JSON.parse(img.dataset.imagenes);
    let paso = 0;
    let reloj = null;

    boton.addEventListener('click', () => {
        if (reloj) {
            clearInterval(reloj);
            reloj = null;
            boton.textContent = '▶ Play';
            return;
        }
        reloj = setInterval(() => {
            paso = (paso + 1) % imagenes.length;
            img.src = imagenes[paso];
        }, 450);
        boton.textContent = '⏸ Pausa';
    });
});
