<?php
/**
 * PROJETO ACADÊMICO: SISTEMA DE LOGIN
 * Objetivo: Demonstração de uma interface elegante, funcional e organizada.
 */

session_start();

// Configurações de acesso (Simulando um banco de dados)
require_once 'config.php';

$mensagem = "";
$status = ""; // 'sucesso' ou 'erro'

/**
 * Função para validar as credenciais de login
 */
function validarLogin($email, $senha, $conn) {

    $sql = "SELECT * FROM usuarios 
            WHERE email = ? 
            AND senha = MD5(?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss", $email, $senha);

    $stmt->execute();

    $resultado = $stmt->get_result();

    return $resultado->fetch_assoc();
}

// Processamento do formulário quando enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailInformado = $_POST['email'] ?? '';
    $senhaInformada = $_POST['senha'] ?? '';

    if (validarLogin($emailInformado, $senhaInformada, $credenciais)) {
        // Salva na sessão
        $_SESSION['usuario_nome'] = $credenciais['nome'];
        $_SESSION['usuario_email'] = $credenciais['email'];
        
        // Redireciona para o dashboard após 1 segundo (para o usuário ver a mensagem ou direto)
        header("Location: dashboard.php");
        exit();
    } else {
        $mensagem = "E-mail ou senha incorretos. Tente novamente.";
        $status = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login do Sistema | Acadêmico</title>
    
    <!-- Importação de fonte moderna -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* CSS Moderno e Organizado - Tema Soft Dark */
        :root {
            --bg-body: #0f172a; /* Azul escuro profundo moderno */
            --bg-card: #1e293b; /* Azul ardósia suave para o card */
            --primary-color: #6366f1; /* Indigo vibrante */
            --primary-hover: #4f46e5;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --error-color: #f87171;
            --success-color: #4ade80;
            --border-color: #334155;
            --input-bg: #1e293b;
        }

        /* Reset e Configurações de Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Animação de Entrada */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Card Centralizado */
        .login-container {
            background-color: var(--bg-card);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.6s ease-out;
            border: 1px solid var(--border-color);
        }

        /* Títulos */
        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .header p {
            font-size: 14px;
            color: var(--text-muted);
        }

        /* Estilização dos Grupos de Input */
        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .input-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: all 0.2s ease;
            background-color: #0f172a;
            color: #fff;
        }

        .input-group input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        /* Botão de Envio */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        /* Mensagens de Retorno */
        .alert {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
            animation: slideUp 0.3s ease-out;
        }

        .alert-erro {
            background-color: rgba(248, 113, 113, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(248, 113, 113, 0.2);
        }

        .alert-sucesso {
            background-color: rgba(74, 222, 128, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(74, 222, 128, 0.2);
        }

        /* Responsividade */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="header">
            <h1>Login Administrador </h1>
            <p>Gerenciamento de Livros </p>
        </div>

        <!-- Formulário HTML -->
        <form id="loginForm" method="POST" action="">
            <div class="input-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="nome@exemplo.com" autocomplete="email">
            </div>

            <div class="input-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Sua senha segura" autocomplete="current-password">
            </div>

            <button type="submit" class="btn-submit" id="btnEntrar">
                Entrar
            </button>
        </form>

        <!-- Exibição de mensagens via PHP -->
        <?php if (!empty($mensagem)): ?>
            <div class="alert alert-<?php echo $status; ?>">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        /**
         * Lógica JavaScript para interações na tela
         */
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('loginForm');
            const btn = document.getElementById('btnEntrar');

            // Validação de campos vazios
            form.addEventListener('submit', (e) => {
                const email = document.getElementById('email').value.trim();
                const senha = document.getElementById('senha').value.trim();

                if (email === "" || senha === "") {
                    e.preventDefault();
                    alert("Por favor, preencha todos os campos antes de prosseguir.");
                } else {
                    // Feedback visual ao clicar
                    btn.innerText = "Processando...";
                    btn.style.opacity = "0.7";
                }
            });

            // Pequeno efeito visual adicional no botão
            btn.addEventListener('mousedown', () => {
                btn.style.transform = "scale(0.95)";
            });

            btn.addEventListener('mouseup', () => {
                btn.style.transform = "scale(1)";
            });
        });
    </script>
</body>
</html>
