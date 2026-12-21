(function(){
    const root=document.documentElement;
    const key='bacuri-theme-v3';
    let theme='light';

    try {
        if(localStorage.getItem(key)==='dark') theme='dark';
    } catch(e){}

    root.setAttribute('data-bs-theme',theme);

    document.addEventListener('DOMContentLoaded',function(){
        const btn=document.getElementById('bacuri-theme-toggle');
        if(!btn)return;

        function render(){
            const dark=root.getAttribute('data-bs-theme')==='dark';
            btn.textContent=dark?'☀ Claro':'☾ Escuro';
            btn.setAttribute('aria-pressed',String(dark));
        }

        btn.addEventListener('click',function(){
            const next=root.getAttribute('data-bs-theme')==='dark'
                ?'light':'dark';

            root.setAttribute('data-bs-theme',next);

            try{localStorage.setItem(key,next)}catch(e){}

            render();
        });

        render();
    });
})();
