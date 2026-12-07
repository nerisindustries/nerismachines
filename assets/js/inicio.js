
const cards = document.querySelectorAll('.car-card');

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.animate(
                [
                    { opacity: 0, transform: 'translateY(35px)' },
                    { opacity: 1, transform: 'translateY(0)' }
                ],
                {
                    duration: 1000,
                    easing: 'ease-out',
                    fill: 'forwards'
                }
            );

            observer.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.15
});
const aboutObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            aboutObserver.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.2
});

document.querySelectorAll('.about-heading, .about-content').forEach(element => {
    aboutObserver.observe(element);
});

const typingElement = document.querySelector('#typingText');

const typingText = 'AS MÁQUINAS MUDAM. A PAIXÃO PERMANECE...';

let typingIndex = 0;

function startTyping() {
    if (typingIndex < typingText.length) {
        typingElement.textContent += typingText.charAt(typingIndex);
        typingIndex++;

        setTimeout(startTyping, 75);
    }
}

const typingObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            startTyping();
            typingObserver.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.5
});

typingObserver.observe(typingElement);


cards.forEach(card => observer.observe(card));

