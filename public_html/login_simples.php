<?php
// Script de login simples
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Login Simples</h1>";

try {
    require_once 'config/init.php';
    
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($senha, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                
                echo "✅ Login realizado com sucesso!<br>";
                echo "Nome: {$user['name']}<br>";
                echo "Email: {$user['email']}<br>";
                echo "Role: {$user['role']}<br>";
                echo "<br><a href='produto-detalhes.php?id=1'>Ir para Produto Detalhes</a>";
            } else {
                echo "❌ Credenciais inválidas<br>";
            }
        } catch (PDOException $e) {
            echo "❌ Erro no login: " . $e->getMessage() . "<br>";
        }
    }
    
    echo "<form method='POST'>";
    echo "<input type='hidden' name='login' value='1'>";
    echo "Email: <input type='email' name='email' required><br><br>";
    echo "Senha: <input type='password' name='senha' required><br><br>";
    echo "<button type='submit'>Fazer Login</button>";
    echo "</form>";
    
    echo "<h2>Usuários Disponíveis</h2>";
    try {
        $stmt = $pdo->query("SELECT id, name, email, role FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($users) > 0) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Nome</th><th>Email</th><th>Role</th></tr>";
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>{$user['id']}</td>";
                echo "<td>{$user['name']}</td>";
                echo "<td>{$user['email']}</td>";
                echo "<td>{$user['role']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Nenhum usuário encontrado<br>";
        }
    } catch (PDOException $e) {
        echo "❌ Erro ao buscar usuários: " . $e->getMessage() . "<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "<br>";
}
?>
