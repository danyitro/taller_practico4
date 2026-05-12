let indice = 0;

function mostrarSlide(nuevoIndice){

    const slides = document.querySelectorAll('.slide');

    if(slides.length === 0){
        return;
    }

    slides[indice].classList.remove('active');

    indice = (nuevoIndice + slides.length) % slides.length;

    slides[indice].classList.add('active');
}

function mover(paso){
    mostrarSlide(indice + paso);
}


setInterval(() => {

    const slides = document.querySelectorAll('.slide');

    if(slides.length > 0){
        mover(1);
    }

}, 5000);