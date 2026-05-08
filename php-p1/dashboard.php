<?php
/**
 * PROJETO ACADÊMICO
 * Sidebar lateral simples
 */

session_start();

// Usuário logado
$usuario_nome = $_SESSION['usuario_nome'] ?? 'Estudante';

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BiblioTech</title>

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>

        /* Cores padrão */
        :root{
            --bg-body: #0f172a;
            --bg-sidebar: #1e293b;
            --primary: #6366f1;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border: #334155;
        }

        /* Reset */
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Inter', sans-serif;
            background: var(--bg-body);
            min-height:100vh;
        }

        /* Sidebar */
        .sidebar{
            width:260px;
            height:100vh;
            background: var(--bg-sidebar);
            position:fixed;
            left:0;
            top:0;
            display:flex;
            flex-direction:column;
            border-right:1px solid var(--border);
        }

        /* Logo */
        .side-header{
            padding:30px 20px;
            border-bottom:1px solid var(--border);
        }

        .logo{
            color:var(--text-main);
            text-decoration:none;
            font-size:24px;
            font-weight:600;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .logo span{
            color:var(--primary);
        }

        /* Navegação */
        .side-nav{
            list-style:none;
            padding:20px 15px;
            flex:1;
        }

        .side-link{
            display:flex;
            align-items:center;
            gap:12px;
            text-decoration:none;
            color:var(--text-muted);
            padding:12px 15px;
            border-radius:10px;
            margin-bottom:10px;
            transition:0.3s;
            font-size:15px;
        }

        .side-link:hover{
            background:rgba(99,102,241,0.1);
            color:var(--primary);
            padding-left:20px;
        }

        .side-link.active{
            background:var(--primary);
            color:white;
        }

        /* Rodapé */
        .side-footer{
            padding:20px;
            border-top:1px solid var(--border);
        }

        .user-label{
            color:var(--text-muted);
            font-size:11px;
            text-transform:uppercase;
            margin-bottom:5px;
            display:block;
        }

        .user-name{
            color:var(--text-main);
            font-weight:600;
            margin-bottom:15px;
            display:block;
        }

        /* Botão sair */
        .btn-sair{
            display:block;
            width:100%;
            text-align:center;
            padding:10px;
            background:rgba(248,113,113,0.1);
            color:#f87171;
            text-decoration:none;
            border-radius:8px;
            transition:0.3s;
            border:1px solid rgba(248,113,113,0.2);
        }

        .btn-sair:hover{
            background:#f87171;
            color:white;
        }

        /* Responsividade */
        @media(max-width:768px){

            .sidebar{
                width:100%;
                position:relative;
                height:auto;
            }

        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <!-- Logo -->
        <div class="side-header">

            <a href="#" class="logo">
                <span>📚</span> BiblioTech
            </a>

        </div>

        <!-- Menu -->
        <ul class="side-nav">

            <li>
                <a href="dashboard.php" class="side-link active">
                    🏠 Dashboard
                </a>
            </li>

            <li>
                <a href="livros.php" class="side-link">
                    📚 Livros Cadastrados
                </a>
            </li>

              <li>
                <a href="livros.php" class="side-link">
                   📄 Cadastrar Livros 
                </a>
            </li>
            <a href="livros.php" class="side-link">
                   👥 Cadastrar Usuário
                </a>
            </li>

            <li>
                <a href="perfil.php" class="side-link">
                    👤 Perfil
                </a>
            </li>

            <li>
                <a href="sobre.php" class="side-link">
                    ℹ️ Sobre
                </a>
            </li>

        </ul>

        <!-- Usuário -->
        <div class="side-footer">

            <span class="user-label">
                Usuário Logado
            </span>

            <span class="user-name">
                <?= htmlspecialchars($usuario_nome) ?>
            </span>

            <a href="logout.php" class="btn-sair">
                Sair
            </a>

        </div>

    </aside>

    <script>

        // Pequeno efeito ao clicar no menu
        const links = document.querySelectorAll('.side-link');

        links.forEach(link => {

            link.addEventListener('mousedown', () => {
                link.style.transform = 'scale(0.97)';
            });

            link.addEventListener('mouseup', () => {
                link.style.transform = 'scale(1)';
            });

        });

    </script>

</body>
</html>