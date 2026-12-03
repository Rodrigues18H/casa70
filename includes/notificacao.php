<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['mensagem'])) {
    $tipo = isset($_SESSION['tipo_msg']) ? htmlspecialchars($_SESSION['tipo_msg']) : '';
    $mensagem = htmlspecialchars($_SESSION['mensagem']);
    // Limpo as variáveis de sessão logo após capturar
    unset($_SESSION['mensagem'], $_SESSION['tipo_msg']);
    ?>

    <style>
        .notificacao{
            position:fixed;
            top:10px;
            right:10px;
            padding:12px;
            border-radius:6px;
            z-index:9999;
            box-shadow:0 2px 6px rgba(0,0,0,0.15)
        }

        .notificacao.success{
            background:#e6ffed;
            color:#0a7a2e;
            border:1px solid #0a7a2e
        }
        .notificacao.info{
            background:#e6f7ff
            ;color:#007a99;
            border:1px solid #007a99
        }
        .notificacao.error{
            background:#ffe6e6;
            color:#a00;
            border:1px solid #a00
        }
    </style>

    <div class="notificacao <?php echo $tipo; ?>">
        <?php echo $mensagem; ?>
    </div>

    <script>
        setTimeout(() => {
            const notificacao = document.querySelector('.notificacao');
            if (notificacao) notificacao.style.display = 'none';
        }, 3000);
    </script>

    <?php
}

?>