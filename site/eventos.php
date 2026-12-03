<?php
    include("../config/conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../imagens/favicon.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="subpastas/css/indix.css">
    <title>Eventos - Casa 70</title>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <div id="logo_imagem">
                    <img src="subpastas/imagens/logo2.png" alt="logo da casa 70">
                </div>
                CASA 70
            </div>
            <nav>
                <ul>
                    <li><a href="../index.php">Sobre</a></li>
                    <li><a href="../index.php#servicos">Serviços</a></li>
                    <li><a href="../index.php#eventos">Eventos</a></li>
                    <li><a href="../index.php#contactos">Contactos</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="hero" class="hero">
        <div class="hero-content">
            <h1>
                Nossos Eventos
            </h1>
            <p>
                Verifique a nossa seleção de eventos e encontre o cenário perfeito para o seu próximo evento.
            </p>
            <div class="hero-buttons">
                <a href="#eventos" class="btn">
                    Ver Eventos
                </a>
                <a href="../index.php#contactos" class="btn-outline">
                    Contactar
                </a>
            </div>
        </div>
    </section>

    <section id="eventos" class="eventos">
        <h1 class="titulo-pagina" style="text-align: center; margin-bottom: 25px;">
            Todos os Eventos
        </h1>
        <div class="container">
            <div class="eventos-grid">
                <?php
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
                ";
                $result = $conexao->query($sql);
                while($evento = $result->fetch_assoc()){
                    echo "
                    <div class='evento-card'>
                        <img
                        src='../{$evento['imagem']}'
                        alt='Evento'>
                        <div class='evento-info'>
                            <h3>{$evento['nome_evento']}</h3>
                            <p>
                                <i class='fa fa-calendar'></i>
                                {$evento['data_evento']}
                            </p>
                            <p>{$evento['descricao']}</p>
                        </div>
                    </div>
                    ";
                }
                ?>
            </div>
        </div>
    </section>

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
                <a href="../admin/login.php" class="admin-link">
                    <i class="fas fa-cog"></i>
                </a>
            </div>
        </div>
    </footer>
</body>
</html>