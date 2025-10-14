<?php
// Cabeçalho padrão para todas as páginas
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_name = $_SESSION['user_name'] ?? 'Usuário';
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<header class="header">
    <div class="header-inner">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <img src="public/LOGO SABER ON - AZUL.png" alt="Saber ON" class="logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <span style="display: none; font-weight: 800; font-size: 1.25rem;">Saber ON</span>
        </div>
        <nav class="nav">
            <a href="dashboard.php" class="nav-link <?= $current_page === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                Início
            </a>
            <a href="vitrines.php" class="nav-link <?= $current_page === 'vitrines' ? 'active' : '' ?>">
                <i class="fas fa-store"></i>
                Vitrines
            </a>
            <a href="entregas.php" class="nav-link <?= $current_page === 'entregas' ? 'active' : '' ?>">
                <i class="fas fa-truck"></i>
                Entregas
            </a>
            <?php if ($_SESSION['user_role'] === 'revendedor'): ?>
            <a href="area_revendedor.php" class="nav-link <?= $current_page === 'area_revendedor' ? 'active' : '' ?>">
                <i class="fas fa-handshake"></i>
                Minha Área
            </a>
            <?php elseif ($_SESSION['user_role'] === 'aluno'): ?>
            <a href="area_aluno.php" class="nav-link <?= $current_page === 'area_aluno' ? 'active' : '' ?>">
                <i class="fas fa-graduation-cap"></i>
                Meus Cursos
            </a>
            <?php endif; ?>
            <div class="user-dropdown">
                <button class="user-btn" onclick="toggleUserMenu()">
                    <i class="fas fa-user"></i>
                    <?= htmlspecialchars($user_name) ?>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="userMenu">
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user"></i>
                        Meu Perfil
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-cog"></i>
                        Configurações
                    </a>
                    <div class="dropdown-separator"></div>
                    <form method="POST" action="index.php" style="margin: 0;">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="dropdown-item logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            Sair
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </div>
</header>

<style>
.header {
    background: #000;
    border-bottom: 1px solid #333;
    padding: 1rem 2rem;
    position: sticky;
    top: 0;
    z-index: 2000;
    height: 64px;
    max-width: 1080px;
    margin: 0 auto;
    left: 0;
    right: 0;
}

.header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 100%;
}

.logo {
    height: 28px;
}

.nav {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.nav-link {
    color: #9ca3af;
    text-decoration: none;
    font-weight: 600;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    transition: color 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.nav-link:hover {
    color: #60a5fa;
}

.nav-link.active {
    color: #60a5fa;
}

.user-dropdown {
    position: relative;
}

.user-btn {
    background: none;
    border: none;
    color: #9ca3af;
    font-weight: 600;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: color 0.2s;
}

.user-btn:hover {
    color: #60a5fa;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 8px;
    padding: 0.5rem 0;
    min-width: 200px;
    display: none;
    z-index: 1000;
}

.dropdown-menu.active {
    display: block;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: #9ca3af;
    text-decoration: none;
    transition: background 0.2s;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.dropdown-item:hover {
    background: #374151;
    color: #fff;
}

.dropdown-separator {
    height: 1px;
    background: #374151;
    margin: 0.5rem 0;
}

.logout-btn {
    color: #ef4444;
}

.logout-btn:hover {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}
</style>

<script>
function toggleUserMenu() {
    const menu = document.getElementById('userMenu');
    if (menu) {
        menu.classList.toggle('active');
    }
}

// Fechar dropdown ao clicar fora
document.addEventListener('click', function(e) {
    const dropdown = document.querySelector('.user-dropdown');
    if (dropdown && !dropdown.contains(e.target)) {
        const menu = document.getElementById('userMenu');
        if (menu) {
            menu.classList.remove('active');
        }
    }
});
</script>
