document.addEventListener('DOMContentLoaded', function() {
    
    // Header
    const header = document.querySelector('.main-header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.background = 'rgba(2, 6, 23, 0.98)';
            header.style.padding = '10px 0';
        } else {
            header.style.background = 'rgba(2, 6, 23, 0.8)';
            header.style.padding = '15px 0';
        }
    });

    // FAQ
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {
            const currentItem = btn.parentElement;
            document.querySelectorAll('.faq-item').forEach(item => {
                if(item !== currentItem) item.classList.remove('active');
            });
            currentItem.classList.toggle('active');
        });
    });

    // Swiper Benefits
    new Swiper('.mySwiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: { 
            delay: 4000, 
            disableOnInteraction: false,
            pauseOnMouseEnter: true
        },
        pagination: { 
            el: '.swiper-pagination', 
            clickable: true,
            dynamicBullets: true 
        },
        breakpoints: { 
            768: { slidesPerView: 2 }, 
            1024: { slidesPerView: 3 } 
        },
        grabCursor: true,
        speed: 800
    });

    // Lead Form Handling
    const form = document.getElementById('leadForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = form.querySelector('button');
            const msg = document.getElementById('msgFeedback');
            const originalText = btn.innerText;
            
            btn.innerText = 'ENVIANDO...';
            btn.disabled = true;
            
            fetch('processa-form.php', { method: 'POST', body: new FormData(form) })
            .then(res => res.json())
            .then(data => {
                msg.innerHTML = `<p style="color: ${data.status === 'success' ? '#22d3ee' : '#f87171'}; text-align: center; margin-top: 15px; font-weight: 600;">${data.message}</p>`;
                if(data.status === 'success') {
                    form.reset();
                    msg.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            })
            .catch(() => {
                msg.innerHTML = `<p style="color: #f87171; text-align: center; margin-top: 15px;">Erro na conexão. Tente novamente.</p>`;
            })
            .finally(() => { 
                btn.innerText = originalText; 
                btn.disabled = false;
            });
        });
    }

    // ScrollReveal
    ScrollReveal().reveal('.hero-text, .about-card', { origin: 'left', distance: '60px', duration: 1200, delay: 200 });
    ScrollReveal().reveal('.hero-form-card, .benefit-item', { origin: 'bottom', distance: '40px', duration: 1000, interval: 200 });
    ScrollReveal().reveal('.section-title', { origin: 'top', distance: '30px', duration: 1000 });
});