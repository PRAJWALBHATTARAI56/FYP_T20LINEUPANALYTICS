const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function rise() {
    if (reduceMotion) {
        return;
    }

    document.querySelectorAll('main > *').forEach((node, index) => {
        node.classList.add('rise');
        node.style.animationDelay = `${Math.min(index, 8) * 45}ms`;
    });
}

function tilt() {
    if (reduceMotion || window.matchMedia('(pointer: coarse)').matches) {
        return;
    }

    document.querySelectorAll('.tilt').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const box = card.getBoundingClientRect();
            const x = (event.clientX - box.left) / box.width;
            const y = (event.clientY - box.top) / box.height;
            const rotateY = (x - 0.5) * 10;
            const rotateX = (0.5 - y) * 8;
            card.style.transform = `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(8px)`;
        });

        card.addEventListener('pointerleave', () => {
            card.style.transform = '';
        });
    });
}

rise();
tilt();
