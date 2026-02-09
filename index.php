<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso Full-Stack Master | Vinícius Santana</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;600;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/scss/style.css">

    <script src="https://unpkg.com/scrollreveal"></script>
</head>
<body>

    <header class="main-header">
        <div class="container header-flex">
            <div class="logo">VINI<span>DEV</span></div>
            <nav class="nav-menu">
                <a href="https://wa.me/5513996772869" class="btn-contact">
                    <i class="fab fa-whatsapp"></i> CONTATO
                </a>
            </nav>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="container hero-flex">
            <div class="hero-text">
                <span class="badge">TURMA 2026 - VAGAS LIMITADAS</span>
                <h1>Domine o código que <span class="highlight">constrói o futuro.</span></h1>
                <p>Aprenda a arquitetar soluções robustas do zero ao deploy com a metodologia que as grandes empresas exigem.</p>
                <div class="hero-stats">
                    <span><i class="fas fa-terminal"></i> Projetos Reais</span>
                    <span><i class="fas fa-code-branch"></i> Suporte VIP</span>
                </div>
            </div>
            
            <div class="hero-form-card" id="registro">
                <h3>Lista VIP</h3>
                <p>Garanta condições exclusivas de lançamento.</p>
                <form id="leadForm">
                    <div class="form-group">
                        <label>NOME COMPLETO</label>
                        <input type="text" name="nome" placeholder="Seu nome" required>
                    </div>
                    <div class="form-group">
                        <label>E-MAIL</label>
                        <input type="email" name="email" placeholder="seu@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>WHATSAPP</label>
                        <input type="tel" name="telefone" placeholder="(00) 00000-0000" required>
                    </div>
                    <div class="form-group">
                        <label>MOMENTO ATUAL</label>
                        <select name="objetivo">
                            <option value="primeiro_emprego">Buscando Primeiro Emprego</option>
                            <option value="transicao">Transição de Carreira</option>
                            <option value="freelance">Trabalhar como Freelancer</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-submit">QUERO GARANTIR MINHA VAGA</button>
                </form>
                <div id="msgFeedback"></div>
            </div>
        </div>
    </section>

    <section class="about" id="sobre">
        <div class="container about-container">
            <div class="about-card">
                <span class="top-subtitle">Seu Mentor</span>
                <h2>Vinícius <span class="highlight">Santana Lima</span></h2>
                <div class="description">
                    <p>Com mais de 3 anos de experiência no mercado de tecnologia, desenvolvi soluções que impactam milhares de usuários. Minha jornada me ensinou que programar é resolver problemas de forma eficiente.</p>
                    <p>Decidi criar este curso para entregar o mapa exato que as empresas exigem, eliminando o ruído e focando no que realmente gera contratação.</p>
                </div>
                
                <div class="social-links">
                    <a href="https://www.linkedin.com/in/vinivsl-dev/" target="_blank"><i class="fab fa-linkedin"></i> LinkedIn</a>
                    <a href="https://github.com/ViniVSL" target="_blank"><i class="fab fa-github"></i> GitHub</a>
                    <a href="https://vinidev.com.br/" target="_blank"><i class="fas fa-globe"></i> Portfolio</a>
                </div>
            </div>
        </div>
    </section>

    <section class="benefits" id="beneficios">
        <div class="container">
            <h2 class="section-title">O que você vai <span class="highlight">dominar</span></h2>
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="benefit-item">
                            <div class="icon-box"><i class="fas fa-laptop-code"></i></div>
                            <h4>Projetos Reais</h4>
                            <p>Desenvolva aplicações do mundo real: de E-commerces a Dashboards complexos.</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="benefit-item">
                            <div class="icon-box"><i class="fas fa-database"></i></div>
                            <h4>Backend Master</h4>
                            <p>Domine PHP, Arquitetura SQL e APIs RESTful com foco em performance.</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="benefit-item">
                            <div class="icon-box"><i class="fab fa-react"></i></div>
                            <h4>Frontend Moderno</h4>
                            <p>Aprenda a biblioteca mais requisitada do mercado para interfaces escaláveis.</p>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="benefit-item">
                            <div class="icon-box"><i class="fas fa-shield-alt"></i></div>
                            <h4>Segurança</h4>
                            <p>Proteja suas aplicações contra as principais vulnerabilidades da web (OWASP).</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </section>

    <section class="faq">
        <div class="container">
            <h2 class="section-title">Dúvidas Frequentes</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question">O curso serve para iniciantes? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Sim! Levamos você do zero absoluto até o deploy de aplicações complexas, com lógica de programação e fundamentos sólidos.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Qual o tempo de acesso ao conteúdo? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Você terá acesso vitalício a todas as aulas e atualizações da turma 2026, permitindo que estude no seu próprio ritmo.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Terei suporte técnico em caso de erros no código? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Com certeza. Temos uma comunidade exclusiva e suporte direto para tirar dúvidas técnicas e destravar seu desenvolvimento.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">Recebo certificado ao concluir? <i class="fas fa-chevron-down"></i></button>
                    <div class="faq-answer"><p>Sim, após a conclusão dos módulos e do projeto final, você recebe um certificado de especialista Full-Stack.</p></div>
                </div>
            </div>
        </div>
    </section>

    <section class="final-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Pronto para elevar seu <span class="highlight">nível profissional?</span></h2>
                <p>Não perca a oportunidade de entrar na turma de 2026 com bônus exclusivos.</p>
                <div class="cta-actions">
                    <a href="#home" class="btn-main-cta">
                        <i class="fas fa-rocket"></i> QUERO ME INSCREVER AGORA
                    </a>
                    <span class="pulse-indicator">Vagas restantes: 12</span>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-grid">
            <div class="logo">VINI<span>DEV</span></div>
            <p>ViniDev © 2026 | Teste Prático Ellos Design</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>