document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const textElements = document.querySelectorAll('.reveal-text');
    const mediaElements = document.querySelectorAll('.reveal-media');
    const progress = document.getElementById('scrollProgress');

    function splitText(element) {
        if (element.dataset.split === 'true' || element.children.length > 0) {
            const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) {
                if (walker.currentNode.nodeValue.trim()) nodes.push(walker.currentNode);
            }
            nodes.forEach(node => {
                const fragment = document.createDocumentFragment();
                [...node.nodeValue].forEach(char => {
                    if (char === ' ' || char === '\n' || char === '\t') {
                        fragment.appendChild(document.createTextNode(char));
                    } else {
                        const span = document.createElement('span');
                        span.className = 'typing-char';
                        span.textContent = char;
                        span.style.setProperty('--char-delay', `${element.dataset.charIndex || 0}ms`);
                        element.dataset.charIndex = Number(element.dataset.charIndex || 0) + 18;
                        fragment.appendChild(span);
                    }
                });
                node.parentNode.replaceChild(fragment, node);
            });
        } else {
            const text = element.textContent;
            element.textContent = '';
            [...text].forEach((char, index) => {
                if (char === ' ' || char === '\n' || char === '\t') {
                    element.appendChild(document.createTextNode(char));
                } else {
                    const span = document.createElement('span');
                    span.className = 'typing-char';
                    span.textContent = char;
                    span.style.setProperty('--char-delay', `${index * 18}ms`);
                    element.appendChild(span);
                }
            });
        }
        element.dataset.split = 'true';
    }

    function showElement(element) {
        if (element.classList.contains('is-visible')) return;
        element.classList.add('is-visible');
        if (element.classList.contains('reveal-text') && !reduceMotion) {
            splitText(element);
        }
    }

    if (!reduceMotion && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    showElement(entry.target);
                    currentObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.14,
            rootMargin: '0px 0px -45px 0px'
        });

        [...textElements, ...mediaElements].forEach((element, index) => {
            element.style.transitionDelay = `${(index % 3) * 90}ms`;
            observer.observe(element);
        });
    } else {
        [...textElements, ...mediaElements].forEach(showElement);
    }

    function updateProgress() {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const amount = scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0;
        if (progress) progress.style.width = `${Math.min(100, Math.max(0, amount))}%`;
    }

    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();

    const video = document.getElementById('presentationVideo');
    const placeholder = document.querySelector('.video-placeholder');

    if (video && placeholder) {
        const showVideo = () => {
            video.style.display = 'block';
            placeholder.style.display = 'none';
        };
        const showPlaceholder = () => {
            video.style.display = 'none';
            placeholder.style.display = 'flex';
        };
        video.addEventListener('loadeddata', showVideo);
        video.addEventListener('error', showPlaceholder);
        if (video.readyState >= 2) showVideo();
        else if (video.error) showPlaceholder();
    }

    const audio = document.getElementById('engineAudio');
    const button = document.getElementById('soundButton');
    const icon = document.getElementById('soundIcon');
    const label = document.getElementById('soundText');

    if (audio && button && icon && label) {
        button.addEventListener('click', async () => {
            if (audio.paused) {
                try {
                    await audio.play();
                    icon.textContent = 'Ⅱ';
                    label.textContent = 'PAUSAR MOTOR';
                    button.classList.add('playing');
                } catch {
                    label.textContent = 'ÁUDIO INDISPONÍVEL';
                }
            } else {
                audio.pause();
            }
        });

        const resetAudio = () => {
            icon.textContent = '▶';
            label.textContent = 'OUVIR O MOTOR';
            button.classList.remove('playing');
        };

        audio.addEventListener('pause', resetAudio);
        audio.addEventListener('ended', resetAudio);
    }

    document.querySelectorAll('.wind-lines i').forEach((line, index) => {
        line.style.animationDelay = `${index * -0.38}s`;
    });

    // Vídeos de túnel de vento e apresentação final: mantém o placeholder
    // até que o navegador consiga carregar o primeiro quadro.
    document.querySelectorAll('.media-video').forEach(media => {
        const placeholder = media.parentElement.querySelector('.media-placeholder');
        const showMedia = () => {
            media.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        const showFallback = () => {
            media.style.display = 'none';
            if (placeholder) placeholder.style.display = 'flex';
        };
        media.addEventListener('loadeddata', showMedia, { once: true });
        media.addEventListener('error', showFallback);
        if (media.readyState >= 2) showMedia();
        else showFallback();
    });

});
