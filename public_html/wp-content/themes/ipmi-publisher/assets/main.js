

class open_nav{

    constructor() {

        let actions = document.querySelectorAll('.open-nav');
        let context = document.querySelectorAll('.mobile-open');
        
        actions.forEach(action => {
             action.addEventListener('click', (event) => {
                 let target = event.currentTarget.dataset.target;
                    context.forEach( ctx => {
                        let id = ctx.getAttribute('ID');
                        if ( id !== target  ) {
                            ctx.classList.remove('active');
                        }
                    });
                    document.getElementById(target).classList.toggle('active');
                });
        });
    }
}


window.addEventListener( 'load', ()=> {
    new open_nav;
});