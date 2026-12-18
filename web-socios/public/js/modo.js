// Modo claro, oscuro o el del sistema. Se carga en el <head> para que no parpadee.
(() => {
    const sistema = matchMedia('(prefers-color-scheme: dark)');
    const leer = () => localStorage.getItem('modo') || 'sistema';
    const aplicar = () => {
        const modo = leer() === 'sistema' ? (sistema.matches ? 'oscuro' : 'claro') : leer();
        document.documentElement.dataset.modo = modo;
    };
    aplicar();
    sistema.addEventListener('change', aplicar);
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-elegir-modo]').forEach(lista => {
            lista.value = leer();
            lista.addEventListener('change', () => { localStorage.setItem('modo', lista.value); aplicar(); });
        });
    });
})();
