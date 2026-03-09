<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Maria Eduarda | Marketing e Storymaker</title>
  <meta name="description" content="Portfólio profissional de Maria Eduarda. Criação e edição de vídeos, planejamento estratégico de conteúdo, social media e produção visual para marcas e profissionais." />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="bg-orb orb-1"></div>
  <div class="bg-orb orb-2"></div>
  <div class="bg-grid"></div>

  <header class="header glass">
    <div class="container header-wrap">
      <a href="#home" class="brand">
        <div class="brand-logo">
          <span>M</span>
        </div>
        <div class="brand-text">
          <strong>Maria Eduarda</strong>
          <small>Marketing & Storymaker</small>
        </div>
      </a>

      <nav class="nav" id="nav">
        <a href="#home">Início</a>
        <a href="#servicos">Serviços</a>
        <a href="#sobre">Sobre</a>
        <a href="#processo">Como funciona</a>
        <a href="#depoimentos">Depoimentos</a>
        <a href="#contato">Contato</a>
      </nav>

      <div class="header-actions">
        <a href="#contato" class="btn btn-glass">Fale comigo</a>
        <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <main>
    <section class="hero section" id="home">
      <div class="container hero-grid">
        <div class="hero-content reveal">
          <span class="eyebrow glass-inline">
            <i class="fa-solid fa-sparkles"></i>
            Portfólio profissional
          </span>

          <h1>
            Conteúdo com <span>estratégia</span>, estética e presença digital.
          </h1>

          <p class="hero-text">
            Sou Maria Eduarda, estudante de Marketing e criadora de conteúdo visual. Desenvolvo vídeos,
            roteiros, artes e materiais digitais que ajudam marcas e profissionais a comunicar melhor,
            fortalecer posicionamento e gerar mais conexão com o público.
          </p>

          <div class="hero-buttons">
            <a href="#contato" class="btn btn-primary">
              <i class="fa-solid fa-paper-plane"></i>
              Solicitar orçamento
            </a>

            <a href="#servicos" class="btn btn-outline">
              <i class="fa-solid fa-play"></i>
              Ver serviços
            </a>
          </div>

          <div class="hero-mini-cards">
            <div class="mini-card glass reveal-delay-1">
              <i class="fa-solid fa-video"></i>
              <span>Vídeos para redes sociais</span>
            </div>
            <div class="mini-card glass reveal-delay-2">
              <i class="fa-solid fa-bullseye"></i>
              <span>Conteúdo com direção estratégica</span>
            </div>
            <div class="mini-card glass reveal-delay-3">
              <i class="fa-solid fa-wand-magic-sparkles"></i>
              <span>Visual moderno e profissional</span>
            </div>
          </div>
        </div>

        <div class="hero-visual reveal">
          <div class="hero-card glass">
            <div class="hero-card-top">
              <span class="dot"></span>
              <span class="dot"></span>
              <span class="dot"></span>
            </div>

            <div class="hero-image">
              <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=1200&q=80" alt="Profissional de marketing e conteúdo" />
            </div>

            <div class="hero-card-info">
              <div class="info-box">
                <strong>Criação audiovisual</strong>
                <p>Roteiro, captação e edição com foco em performance e comunicação.</p>
              </div>
              <div class="info-box">
                <strong>Presença digital</strong>
                <p>Conteúdos pensados para gerar clareza, valor e percepção profissional.</p>
              </div>
            </div>
          </div>

          <div class="floating-card glass float-card-1">
            <i class="fa-solid fa-chart-line"></i>
            <span>Conteúdo estratégico</span>
          </div>

          <div class="floating-card glass float-card-2">
            <i class="fa-solid fa-film"></i>
            <span>Edição moderna</span>
          </div>
        </div>
      </div>
    </section>







<section class="section portfolio-section" id="portfolio">
  <div class="container">
    <div class="section-head reveal">
      <span class="section-tag">Portfólio</span>
      <h2>Projetos criativos que unem estética, estratégia e presença digital</h2>
      <p>
        Uma seleção de trabalhos pensados para diferentes objetivos e formatos.
        Aqui, cada peça representa um olhar atento para comunicação visual, narrativa e posicionamento.
      </p>
    </div>

    <div class="portfolio-top reveal">
      <div class="portfolio-intro glass">
        <div class="portfolio-intro-icon">
          <i class="fa-solid fa-layer-group"></i>
        </div>
        <div>
          <strong>Portfólio por categoria</strong>
          <p>
            Navegue entre criativos, logos, vídeos e projetos de storymaker.
            A estrutura já está pronta para, no futuro, ser alimentada por painel em PHP.
          </p>
        </div>
      </div>

      <div class="portfolio-filters glass">
        <button class="filter-btn active" data-filter="all">Todos</button>
        <button class="filter-btn" data-filter="criativos">Criativos</button>
        <button class="filter-btn" data-filter="logos">Logos</button>
        <button class="filter-btn" data-filter="videos">Vídeos</button>
        <button class="filter-btn" data-filter="storymaker">Storymaker</button>
      </div>
    </div>

    <div class="portfolio-grid">
      <!-- destaque grande -->
      <article class="portfolio-card featured glass reveal" data-category="videos">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=1400&q=80" alt="Projeto em vídeo para redes sociais">
          <div class="portfolio-overlay"></div>
        </div>

        <div class="portfolio-content">
          <span class="portfolio-badge">Vídeos</span>
          <h3>Campanha audiovisual para posicionamento digital</h3>
          <p>
            Projeto com foco em vídeos curtos para redes sociais, combinando captação,
            edição dinâmica e narrativa visual para aumentar percepção de valor da marca.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card tall glass reveal" data-category="criativos">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80" alt="Criativo para social media">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Criativos</span>
          <h3>Peças visuais para campanhas e social media</h3>
          <p>
            Artes criadas para gerar impacto visual, leitura rápida e presença profissional nas redes.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card glass reveal" data-category="logos">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1200&q=80" alt="Criação de logo simples">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Logos</span>
          <h3>Identidade visual simples e funcional</h3>
          <p>
            Desenvolvimento de logos com visual limpo, objetivo e alinhado à proposta de cada cliente.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card glass reveal" data-category="storymaker">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80" alt="Projeto storymaker">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Storymaker</span>
          <h3>Sequência estratégica de stories</h3>
          <p>
            Estruturação de stories com intenção, ritmo e clareza para aproximar marca e público.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card wide glass reveal" data-category="videos">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=1400&q=80" alt="Edição de vídeo comercial">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Vídeos</span>
          <h3>Edição comercial com ritmo e estética moderna</h3>
          <p>
            Vídeo pensado para destacar produto, serviço e percepção de profissionalismo no digital.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card glass reveal" data-category="criativos">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80" alt="Criativos para Instagram">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Criativos</span>
          <h3>Conteúdo visual para Instagram</h3>
          <p>
            Artes e composições visuais criadas para melhorar posicionamento e consistência da marca.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card glass reveal" data-category="logos">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80" alt="Projeto de logotipo minimalista">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Logos</span>
          <h3>Logo minimalista para marca pessoal</h3>
          <p>
            Solução simples, elegante e pensada para boa aplicação em redes e materiais digitais.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>

      <article class="portfolio-card glass reveal" data-category="storymaker">
        <div class="portfolio-media">
          <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80" alt="Projeto de conteúdo storymaker">
          <div class="portfolio-overlay"></div>
        </div>
        <div class="portfolio-content">
          <span class="portfolio-badge">Storymaker</span>
          <h3>Narrativa em stories com foco em conexão</h3>
          <p>
            Planejamento e organização de stories para comunicar valor de forma mais natural e envolvente.
          </p>
          <a href="#" class="portfolio-link">
            Ver projeto
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>
    </div>
  </div>
</section>







    

    <section class="section" id="servicos">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">Serviços</span>
          <h2>O que eu posso criar para a sua marca</h2>
          <p>
            Soluções visuais e estratégicas para fortalecer sua comunicação no digital com mais consistência,
            impacto e profissionalismo.
          </p>
        </div>

        <div class="services-grid">
          <article class="service-card glass reveal">
            <div class="icon-box"><i class="fa-solid fa-clapperboard"></i></div>
            <h3>Roteirização, criação e edição de vídeos</h3>
            <p>
              Desenvolvimento de vídeos com narrativa, ritmo e identidade, pensados para atrair atenção,
              comunicar com clareza e valorizar sua marca.
            </p>
          </article>

          <article class="service-card glass reveal">
            <div class="icon-box"><i class="fa-solid fa-lightbulb"></i></div>
            <h3>Planejamento estratégico de conteúdo</h3>
            <p>
              Organização de ideias, formatos e direcionamento criativo para que seu conteúdo tenha objetivo,
              coerência e mais resultado.
            </p>
          </article>

          <article class="service-card glass reveal">
            <div class="icon-box"><i class="fa-solid fa-image"></i></div>
            <h3>Edição de imagens no Canva</h3>
            <p>
              Ajustes visuais, composições e materiais gráficos com aparência profissional para reforçar
              a identidade da sua comunicação.
            </p>
          </article>

          <article class="service-card glass reveal">
            <div class="icon-box"><i class="fa-solid fa-pen-ruler"></i></div>
            <h3>Criação de logo simples</h3>
            <p>
              Desenvolvimento de logos simples, funcionais e alinhadas à proposta visual de pequenos negócios,
              marcas pessoais e perfis profissionais.
            </p>
          </article>

          <article class="service-card glass reveal">
            <div class="icon-box"><i class="fa-solid fa-hashtag"></i></div>
            <h3>Artes para social media</h3>
            <p>
              Criação de peças para redes sociais com foco em estética, clareza da mensagem e apresentação
              mais forte da marca no ambiente digital.
            </p>
          </article>

          <article class="service-card glass reveal">
            <div class="icon-box"><i class="fa-solid fa-mobile-screen-button"></i></div>
            <h3>Conteúdo para posicionamento digital</h3>
            <p>
              Produção de materiais que ajudam profissionais e empresas a se posicionarem com mais autoridade,
              consistência e conexão com o público.
            </p>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="sobre">
      <div class="container about-grid">
        <div class="about-image reveal">
          <div class="about-card glass">
            <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&fit=crop&w=1200&q=80" alt="Maria Eduarda profissional de marketing" />
          </div>
        </div>







        <div class="about-content reveal">
          <span class="section-tag">Sobre</span>
          <h2>Marketing, criatividade e experiência prática com produção de conteúdo</h2>

          <p>
            Sou Maria Eduarda, tenho 22 anos e curso Marketing, atualmente no 2º ano pela plataforma Descomplica.
            Minha trajetória une aprendizado acadêmico com vivência prática em comunicação digital e produção audiovisual.
          </p>

          <p>
            Já atuei como analista de marketing e desenvolvi projetos de criação e edição de vídeos tanto
            profissionalmente quanto para minha própria marca de roupas, o que ampliou minha visão sobre
            posicionamento, estética, narrativa e comportamento do público nas redes sociais.
          </p>

          <p>
            Hoje trabalho com criação e edição de vídeos focados em comunicar com clareza, estética e estratégia,
            ajudando marcas e profissionais a construírem uma presença digital mais forte, atual e relevante.
          </p>

          <div class="about-stats">
            <div class="stat glass">
              <strong>Marketing</strong>
              <span>Visão estratégica de conteúdo</span>
            </div>
            <div class="stat glass">
              <strong>Storymaker</strong>
              <span>Criação com direção visual</span>
            </div>
            <div class="stat glass">
              <strong>Social Media</strong>
              <span>Peças e vídeos para presença digital</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="processo">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">Como funciona</span>
          <h2>Um processo simples, organizado e pensado para entregar resultado</h2>
          <p>
            Cada etapa é conduzida com atenção aos objetivos da marca, ao contexto do conteúdo
            e à entrega final para a plataforma certa.
          </p>
        </div>

        <div class="timeline">
          <article class="timeline-item glass reveal">
            <div class="timeline-number">01</div>
            <div class="timeline-content">
              <h3>Contato e briefing</h3>
              <p>
                O cliente entra em contato e apresenta sua ideia, objetivo do vídeo e onde o material será utilizado,
                como redes sociais, divulgação, apresentação ou evento.
              </p>
            </div>
          </article>

          <article class="timeline-item glass reveal">
            <div class="timeline-number">02</div>
            <div class="timeline-content">
              <h3>Planejamento do conteúdo</h3>
              <p>
                Defino o formato ideal e o tipo de gravação mais adequado para cada necessidade,
                seja vídeo falando para a câmera, vídeo de evento ou vídeo comercial de produtos e serviços.
              </p>
            </div>
          </article>

          <article class="timeline-item glass reveal">
            <div class="timeline-number">03</div>
            <div class="timeline-content">
              <h3>Gravação no local</h3>
              <p>
                Vou até o local combinado para realizar a captação. A gravação é feita pelo celular,
                com atenção à iluminação, enquadramento e dinâmica das cenas para garantir um material de qualidade.
              </p>
            </div>
          </article>

          <article class="timeline-item glass reveal">
            <div class="timeline-number">04</div>
            <div class="timeline-content">
              <h3>Edição e ajustes</h3>
              <p>
                Realizo a edição com cortes, ritmo, textos e ajustes visuais. O material é enviado para aprovação
                e, se necessário, são feitos ajustes para alinhar o resultado à expectativa do cliente.
              </p>
            </div>
          </article>

          <article class="timeline-item glass reveal">
            <div class="timeline-number">05</div>
            <div class="timeline-content">
              <h3>Entrega final</h3>
              <p>
                Após a aprovação, os vídeos são entregues prontos para publicação, no formato ideal
                para a plataforma escolhida e com foco em performance visual e clareza da mensagem.
              </p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="depoimentos">
      <div class="container">
        <div class="section-head reveal">
          <span class="section-tag">Depoimentos</span>
          <h2>Resultados percebidos por quem já confiou no meu trabalho</h2>
          <p>
            Espaço ideal para destacar a experiência dos clientes e reforçar credibilidade.
          </p>
        </div>

        <div class="testimonials-grid">
          <article class="testimonial glass reveal">
            <div class="stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p>
              “O conteúdo ficou muito mais profissional e alinhado com a imagem que eu queria transmitir.
              O resultado superou minhas expectativas.”
            </p>
            <strong>Cliente 01</strong>
            <span>Marca pessoal</span>
          </article>

          <article class="testimonial glass reveal">
            <div class="stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p>
              “Além de bonito, o material teve estratégia. Ficou claro, atual e muito mais atrativo para o meu público.”
            </p>
            <strong>Cliente 02</strong>
            <span>Negócio local</span>
          </article>

          <article class="testimonial glass reveal">
            <div class="stars">
              <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
            <p>
              “A edição trouxe ritmo, estética e identidade. Foi essencial para melhorar meu posicionamento nas redes.”
            </p>
            <strong>Cliente 03</strong>
            <span>Profissional autônomo</span>
          </article>
        </div>
      </div>
    </section>

    <section class="section" id="contato">
      <div class="container contact-grid">
        <div class="contact-info reveal">
          <span class="section-tag">Contato</span>
          <h2>Vamos criar algo estratégico para a sua presença digital?</h2>
          <p>
            Me envie sua ideia, objetivo ou necessidade. Posso ajudar com vídeos, peças visuais
            e conteúdo pensado para valorizar sua marca.
          </p>

          <div class="contact-cards">
            <div class="contact-card glass">
              <i class="fa-brands fa-whatsapp"></i>
              <div>
                <strong>WhatsApp</strong>
                <span>Seu número aqui</span>
              </div>
            </div>

            <div class="contact-card glass">
              <i class="fa-solid fa-envelope"></i>
              <div>
                <strong>E-mail</strong>
                <span>seuemail@exemplo.com</span>
              </div>
            </div>

            <div class="contact-card glass">
              <i class="fa-brands fa-instagram"></i>
              <div>
                <strong>Instagram</strong>
                <span>@seuinstagram</span>
              </div>
            </div>
          </div>
        </div>

        <div class="contact-form-wrap reveal">
          <form class="contact-form glass" action="#" method="post">
            <div class="form-group">
              <label for="nome">Seu nome</label>
              <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>

            <div class="form-group">
              <label for="email">Seu e-mail</label>
              <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>
            </div>

            <div class="form-group">
              <label for="servico">Serviço de interesse</label>
              <select id="servico" name="servico">
                <option value="">Selecione</option>
                <option>Criação e edição de vídeos</option>
                <option>Planejamento de conteúdo</option>
                <option>Edição de imagens</option>
                <option>Logo simples</option>
                <option>Artes para social media</option>
              </select>
            </div>

            <div class="form-group">
              <label for="mensagem">Mensagem</label>
              <textarea id="mensagem" name="mensagem" rows="5" placeholder="Conte um pouco sobre o que você precisa"></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
              <i class="fa-solid fa-paper-plane"></i>
              Enviar mensagem
            </button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-wrap">
      <div>
        <strong>Maria Eduarda</strong>
        <p>Marketing e Storymaker</p>
      </div>

      <div class="footer-links">
        <a href="#home">Início</a>
        <a href="#servicos">Serviços</a>
        <a href="#sobre">Sobre</a>
        <a href="#contato">Contato</a>
      </div>
    </div>
  </footer>

  <script src="script.js"></script>
</body>
</html>