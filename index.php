<!DOCTYPE html>
<html lang="pt-br" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="site/subpastas/css/indix.css">
    <title>Site casa - 70</title>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <div id="logo_imagem">
                    <img src="site/subpastas/imagens/logo2.png" alt="logo da casa 70">
                </div>
                CASA 70
            </div>
            <nav id="menu">
                <ul>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#servicos">Serviços</a></li>
                    <li><a href="#eventos">Eventos</a></li>
                    <li><a href="#contactos">Contactos</a></li>
                </ul>
            </nav>
            <div class="menu-mobile">
        <i class="fas fa-bars"></i>
    </div>
        </div>
    </header>

    <section id="hero" class="hero">
        <div class="hero-content">
            <h1>
                Transformamos Momentos em
                Experiências Inesquecíveis
            </h1>
            <p>
                Casamentos, aniversários, eventos corporativos
                e muito mais.
            </p>
            <div class="hero-buttons">
                <a href="site/eventos.php" class="btn">
                    Ver Eventos
                </a>
                <a href="#contactos" class="btn-outline">
                    Contactar
                </a>
            </div>
        </div>
    </section>

    <section id="sobre">
        <div class="container">
            <h2>Sobre a Casa 70</h2>
            <p>
                A Casa 70 é um espaço especializado na
                organização e realização de eventos sociais,
                corporativos e culturais, oferecendo um ambiente
                elegante e acolhedor para momentos memoráveis.
            </p>

            <div class="servicos-grid" style="margin-top: 40px;">
                <div class="servico-card animar esquerda">
                    <i class="fas fa-bullseye"></i>
                    <h3>Missão</h3>
                    <p>
                        Proporcionar uma gestão de eventos eficiente, simplificada e segura, integrando todas as fases do ciclo de vida de um evento numa única plataforma tecnológica. O nosso compromisso é conectar organizadores e público através de uma experiência digital fluida, transparente e inovadora.
                    </p>
                </div>
                <div class="servico-card animar">
                    <i class="fas fa-eye"></i>
                    <h3>Visão</h3>
                    <p>
                        Ser reconhecido como o sistema de referência e a escolha líder no mercado para o planeamento e execução de eventos, destacando-nos pela inovação tecnológica constante, robustez da plataforma e excelência na experiência do utilizador.
                    </p>
                </div>
                <div class="servico-card animar direita">
                    <i class="fas fa-heart"></i>
                    <h3>Valores</h3>
                    <p>
                        Inovação, transparência, excelência, colaboração e compromisso com a satisfação do cliente são os pilares que guiam todas as nossas ações e decisões.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="servicos">
        <div class="container">
            <h2>Nossos Serviços</h2>

            <div class="servicos-grid">
                <div class="servico-card animar esquerda">
                    <i class="fas fa-birthday-cake"></i>
                    <h3>Aniversários</h3>
                    <p>
                        Celebrações personalizadas para todas as idades.
                    </p>
                </div>
                <div class="servico-card animar">
                    <i class="fas fa-ring"></i>
                    <h3>Casamentos</h3>
                    <p>
                        Organização de momentos únicos e inesquecíveis.
                    </p>
                </div>
                <div class="servico-card animar direita">
                    <i class="fas fa-building"></i>
                    <h3>Corporativos</h3>
                    <p>
                        Eventos empresariais, conferências e reuniões.
                    </p>
                </div>
                <div class="servico-card animar">
                    <i class="fas fa-music"></i>
                    <h3>Concertos</h3>
                    <p>
                        Espaço para apresentações musicais e culturais.
                    </p>
                </div>
                <div class="servico-card animar">
                    <i class="fas fa-utensils"></i>
                    <h3>Bufe</h3>
                    <p>
                        Serviços de alimentação para eventos e celebrações.
                    </p>
                </div>
                <div class="servico-card animar">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Formaturas</h3>
                    <p>
                        Celebrações especiais para conquistas académicas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="eventos">
        <div class="container">
            <h2>Eventos em Destaque</h2>

            <div class="eventos-grid">
                <?php
                    include("config/conexao.php");

                    $sql = "
                    SELECT
                        eventos.nome_evento,
                        eventos.data_evento,
                        eventos_site.imagem,
                        eventos_site.descricao
                    FROM eventos_site
                    JOIN eventos
                    ON eventos_site.evento_id = eventos.id
                    WHERE eventos_site.publicado = 1
                    ORDER BY eventos.data_evento DESC
                    LIMIT 3
                    ";
                    $result = $conexao->query($sql);
                    while($evento = $result->fetch_assoc()){
                        echo "
                        <div class='evento-card animar'>
                            <img
                            src='./{$evento['imagem']}'
                            alt='Evento'>

                            <div class='evento-info'>
                                <h3>{$evento['nome_evento']}</h3>
                                <p>
                                    <i class='fa fa-calendar'></i>
                                    {$evento['data_evento']}
                                </p>

                                <p>
                                    {$evento['descricao']}
                                </p>
                            </div>
                        </div>
                        ";
                    }
                ?>
            </div>
            <div class='ver-todos'>
                <a href='site/eventos.php' class='btn'>
                    Ver Todos os Eventos
                </a>
            </div>

        </div>
    </section>

    <section id="galeria">
        <div class="container">
            <h2>Momentos Especiais</h2>
            <p class="subtitulo">
                Alguns dos eventos realizados na Casa 70.
            </p>

            <div class="galeria-grid">
                <?php
                    $sql = "
                    SELECT imagem
                    FROM eventos_site
                    WHERE publicado = 1
                    ORDER BY id DESC
                    LIMIT 6
                    ";

                    $result = $conexao->query($sql);
                    while($foto = $result->fetch_assoc()){
                        echo "
                        <img
                        src='./{$foto['imagem']}'
                        class='foto-galeria animar'
                        alt='Evento'>
                        ";
                    }
                ?>
            </div>

            <div class="instagram-area">
                <a href='https://instagram.com/SEU_INSTAGRAM' target='_blank' class='btn-instagram'>
                    <i class='fab fa-instagram'></i>
                    Ver Mais Fotos
                </a>
            </div>
        </div>
    </section>

    <section id="contactos">
        <div class="container">
            <h2>Entre em Contacto</h2>
            <div class="contactos-todos">
                <div class="contactos-info">
                    <div class="contactos-grid">
                        <div class="contacto-card animar">
                            <i class="fas fa-phone"></i>
                            <h3>Telefone</h3>
                            <p>+244 975 934 949</p>
                        </div>
                        <div class="contacto-card animar">
                            <i class="fas fa-envelope"></i>
                            <h3>Email</h3>
                            <p>geral@casa70.com</p>
                        </div>
                        <div class="contacto-card animar">
                            <i class="fas fa-map-marker-alt"></i>
                            <h3>Localização</h3>
                            <p>R. da liberdade, Luanda, Angola</p>
                        </div>
                    </div>
                </div>
                <div id="mapa" class="mapa animar">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3512.397357474865!2d13.247425804657984!3d-8.829885554759167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1a51f34898763141%3A0x4adc2b93dabac722!2sCasa%2070!5e0!3m2!1spt-PT!2sao!4v1781114245228!5m2!1spt-PT!2sao" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

        <div class="whatsapp-area">
            <a href="https://wa.me/244975934949" target="_blank"
                class="btn-whatsapp">

                <i class="fab fa-whatsapp"></i>
                Falar no WhatsApp
            </a>
        </div>
    </section>

    <div id="modalImagem" class="modal modal-imagem">

        <div class="modal-content">
            <span id="fecharImagem">&times;</span>
            <img id="imagemGrande">
        </div>

    </div>

    <footer>
        <div class="container footer-grid">
            <div class="footer-brand">
                <h3>Casa 70</h3>
                <p>Espaço dedicado a eventos sociais, corporativos e culturais em Luanda.</p>
                <p>Organizamos casamentos, aniversários e encontros empresariais com estilo.</p>
                <div class="footer-social">
                    <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/244975934949" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Links úteis</h4>
                <a href="#sobre">Sobre</a>
                <a href="#servicos">Serviços</a>
                <a href="#eventos">Eventos</a>
                <a href="#contactos">Contactos</a>
            </div>
            <div class="footer-contact">
                <h4>Contacto</h4>
                <p><i class="fas fa-phone"></i> +244 975 934 949</p>
                <p><i class="fas fa-envelope"></i> geral@casa70.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Luanda, Angola</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Casa 70. Todos os direitos reservados.</p>
            <div id="admin-link">
                <a href="admin/login.php" class="admin-link">
                    <i class="fas fa-cog"></i>
                </a>
            </div>
        </div>
    </footer>


    <script>
        const menuMobile = document.querySelector('.menu-mobile');
        const menu = document.querySelector('nav ul');

        if (menuMobile && menu) {
            menuMobile.addEventListener('click', function () {
                menu.classList.toggle('active');
            });
        }
    </script>

    <script>
        const modalImagem = document.getElementById("modalImagem");
        const imagemGrande = document.getElementById("imagemGrande");

        document.querySelectorAll(".foto-galeria").forEach(img => {
            img.addEventListener("click",
            function(){
                imagemGrande.src = this.src;
                modalImagem.style.display ="flex";
            });
        });

        document.getElementById("fecharImagem").onclick = function(){
            modalImagem.style.display = "none";
        }

        modalImagem.addEventListener("click",

        function(e){
            if(e.target === modalImagem){
                modalImagem.style.display = "none";
            }
        });
    </script>

    <!-- script para animação de elementos ao scroll -->
    <script>
        const elementos =
        document.querySelectorAll('.animar');

        function revelarElementos(){
            elementos.forEach(el => {

                const topo = el.getBoundingClientRect().top;

                const alturaTela =
                window.innerHeight;

                if(topo < alturaTela - 100){
                    el.classList.add('mostrar');
                }
            });
        }

        window.addEventListener('scroll', revelarElementos);
        window.addEventListener('load', revelarElementos);

    </script>

    <a href="https://wa.me/244975934949" target="_blank"
     class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>
</body>
</html>