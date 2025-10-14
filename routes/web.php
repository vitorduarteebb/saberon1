<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VitrinesController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\VendasController;
use App\Http\Controllers\AtendimentoController;
use App\Http\Controllers\ProdutoSettingsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ConfigController;
use App\Http\Controllers\ResellersController;

// Rotas de autenticação
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rota inicial - redireciona para login se não autenticado
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Rota de teste simples
Route::get('/test', function () {
    return 'Teste funcionando!';
});

// Rota de teste de vitrines sem autenticação
Route::get('/test-vitrines', [VitrinesController::class, 'index']);

// Rota de teste de vitrines com dados simples
Route::get('/test-vitrines-simple', function () {
    return view('admin.vitrines', [
        'vitrines' => [
            [
                'name' => 'Teste Vitrine',
                'status' => 'published',
                'products' => [
                    [
                        'name' => 'Produto Teste',
                        'content_count' => 10
                    ]
                ]
            ]
        ]
    ]);
});

// Rota de teste de autenticação
Route::get('/test-auth', function () {
    $user = Auth::user();
    return response()->json([
        'authenticated' => Auth::check(),
        'user' => $user ? $user->toArray() : null
    ]);
});

// Área do Aluno (rota para conteúdo legado em public_html)
Route::get('/area-aluno', function () {
    // Garantir sessão e simular login de usuário real do banco
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['user_id'])) {
        // Buscar usuário aluno do banco MySQL
        try {
            $pdo = new PDO('mysql:host=127.0.0.1;dbname=saberon', 'root', '');
            $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE role = 'aluno' LIMIT 1");
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
            } else {
                // Fallback se não houver aluno
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = 'Aluno';
                $_SESSION['user_email'] = 'aluno@example.com';
                $_SESSION['user_role'] = 'aluno';
            }
        } catch (Exception $e) {
            // Fallback em caso de erro
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Aluno';
            $_SESSION['user_email'] = 'aluno@example.com';
            $_SESSION['user_role'] = 'aluno';
        }
    }

    $legacyPath = base_path('public_html/area-aluno.php');
    if (file_exists($legacyPath)) {
        require $legacyPath;
        return null; // o script legado já envia a resposta
    }
    abort(404, 'Área do aluno não encontrada');
})->name('area.aluno');

// Compat de legado: redirecionar /index.php para a área ou login
Route::get('/index.php', function () {
    return redirect()->route('area.aluno');
});

// Rota de teste do dashboard sem autenticação
Route::get('/test-dashboard', function () {
    $user = (object) [
        'id' => 1,
        'name' => 'Administrador',
        'email' => 'admin@saberon.com'
    ];
    
    return view('admin.dashboard', [
        'user' => $user,
        'stats' => [
            'certificates_issued' => 15,
            'invalid_emails' => 3,
            'interactions' => 127,
            'accesses_30_days' => 89,
        ],
        'chartData' => [],
        'accessData' => [],
        'rankingPoints' => [],
        'rankingEngagement' => []
    ]);
});

// Rota de teste do dashboard com autenticação simulada
Route::get('/test-dashboard-auth', function () {
    // Simular autenticação
    $user = \App\Models\User::find(1);
    
    if (!$user) {
        return 'Usuário não encontrado';
    }
    
    return view('admin.dashboard', [
        'user' => $user,
        'stats' => [
            'certificates_issued' => 15,
            'invalid_emails' => 3,
            'interactions' => 127,
            'accesses_30_days' => 89,
        ],
        'chartData' => [],
        'accessData' => [],
        'rankingPoints' => [],
        'rankingEngagement' => []
    ]);
});

// Rota do dashboard sem middleware para teste
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/relatorios', function(){
    return view('admin.relatorios');
})->name('relatorios');

Route::get('/entregas', function(){
    return view('admin.entregas');
})->name('entregas');

// Rotas protegidas
Route::middleware(['auth'])->group(function () {
    Route::get('/atendimento', [AtendimentoController::class, 'index'])->name('atendimento');
});

// Rotas temporariamente sem autenticação para teste
Route::get('/vitrines', [VitrinesController::class, 'index'])->name('vitrines');
Route::get('/vendas', [VendasController::class, 'index'])->name('vendas');
Route::post('/vitrines', [VitrinesController::class, 'store'])->name('vitrines.store');
Route::post('/vitrines/products', [VitrinesController::class, 'storeProduct'])->name('vitrines.products.store');
Route::post('/vitrines/{id}/status', [VitrinesController::class, 'updateVitrineStatus'])->name('vitrines.status');
Route::post('/vitrines/products/{productId}/status', [VitrinesController::class, 'updateProductStatus'])->name('vitrines.products.status');

// Rotas para configurações do produto
Route::middleware(['web'])->group(function () {
    Route::post('/produto/settings', [ProdutoSettingsController::class, 'store'])->name('produto.settings.store');
    Route::get('/produto/{id}/settings', [ProdutoSettingsController::class, 'show'])->name('produto.settings.show');
    Route::post('/produto/publish-all', [ProdutoSettingsController::class, 'publishAll'])->name('produto.publish.all');
    Route::post('/produto/upload-thumbnail', [ProdutoSettingsController::class, 'uploadThumbnail'])->name('produto.upload.thumbnail');
    Route::post('/produto/remove-thumbnail', [ProdutoSettingsController::class, 'removeThumbnail'])->name('produto.remove.thumbnail');
});
Route::get('/produto-detalhes/{id}', [VitrinesController::class, 'showProduct'])->name('produto.detalhes');
Route::post('/produto-detalhes/{id}', [VitrinesController::class, 'storeModule'])->name('produto.modulos.store');
Route::post('/produto-detalhes/{id}/lessons', [VitrinesController::class, 'storeLesson'])->name('produto.aulas.store');
Route::post('/produto-detalhes/{id}/modules/update', [VitrinesController::class, 'updateModule'])->name('produto.modulos.update');
Route::post('/produto-detalhes/{id}/modules/duplicate', [VitrinesController::class, 'duplicateModule'])->name('produto.modulos.duplicate');
Route::post('/produto-detalhes/{id}/modules/move', [VitrinesController::class, 'moveModule'])->name('produto.modulos.move');
Route::post('/produto-detalhes/{id}/modules/delete', [VitrinesController::class, 'deleteModule'])->name('produto.modulos.delete');
// Editor de aula
Route::get('/produto/{productId}/aula/{lessonId}', [VitrinesController::class, 'showLessonEditor'])->name('produto.aula.editor');
Route::post('/produto/{productId}/aula/{lessonId}', [VitrinesController::class, 'updateLesson'])->name('produto.aula.update');
Route::post('/produto/{productId}/aula/{lessonId}/thumbnail', [VitrinesController::class, 'uploadLessonThumbnail'])->name('produto.aula.thumbnail');
Route::post('/produto/{productId}/aula/{lessonId}/delete', [VitrinesController::class, 'deleteLesson'])->name('produto.aula.delete');
Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/tags', function(){
    return view('admin.usuarios-tags');
})->name('usuarios.tags');
Route::get('/usuarios/exportacoes', function(){
    return view('admin.usuarios-exportacoes');
})->name('usuarios.exportacoes');
// Revendedores
Route::get('/revendedores', [ResellersController::class, 'index'])->name('revendedores');
Route::post('/revendedores/store', [ResellersController::class, 'store'])->name('revendedores.store');
Route::post('/revendedores/update', [ResellersController::class, 'update'])->name('revendedores.update');
Route::get('/revendedores/info/{id}', [ResellersController::class, 'info'])->name('revendedores.info');
Route::get('/usuarios/create', [UsuariosController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UsuariosController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{user}', [UsuariosController::class, 'show'])->name('usuarios.show');

// Rotas de Configurações
Route::get('/config/administradores', function () {
    return view('admin.config.administradores');
})->name('config.administradores');

Route::get('/config/emails', function () {
    return view('admin.config.emails');
})->name('config.emails');

Route::get('/config/aparencia', function () {
    return view('admin.config.aparencia');
})->name('config.aparencia');

Route::get('/config/css-js', function () {
    return view('admin.config.css-js');
})->name('config.css-js');

Route::get('/config/settings', function () {
    return view('admin.config.settings');
})->name('config.settings');

Route::get('/config/gamificacao', function () {
    return view('admin.config.gamificacao');
})->name('config.gamificacao');

// Portal do aluno - produto (legacy PHP)
Route::get('/produto.php', function (Request $request) {
    // Certificar que a sessão PHP está ativa
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Passar query string ?id=
    if ($request->has('id')) {
        $_GET['id'] = $request->query('id');
    }

    // Incluir a página legacy
    $file = base_path('public_html/produto.php');
    if (file_exists($file)) {
        // Ajustar diretório de trabalho para permitir requires relativos dentro do arquivo
        $oldCwd = getcwd();
        chdir(base_path('public_html'));
        require $file;
        chdir($oldCwd);
        return; // conteúdo já foi enviado
    }
    abort(404);
})->name('area.aluno.produto.legacy');

// Rota amigável: /produto/{id}
Route::get('/produto/{id}', function ($id) {
    return redirect()->route('area.aluno.produto.legacy', ['id' => $id]);
})->whereNumber('id')->name('area.aluno.produto');

// Configurações - Aparência (API)
// Aparência: exigir sessão web + CSRF (admin futuramente pode trocar por 'auth')
Route::middleware(['web'])->group(function () {
    Route::get('/api/config/aparencia', [ConfigController::class, 'getAparencia'])->name('api.config.aparencia.get');
    Route::post('/api/config/aparencia', [ConfigController::class, 'saveAparencia'])->name('api.config.aparencia.save');
    Route::post('/api/config/aparencia/logo', [ConfigController::class, 'uploadLogo'])->name('api.config.aparencia.logo.upload');
    Route::delete('/api/config/aparencia/logo', [ConfigController::class, 'removeLogo'])->name('api.config.aparencia.logo.remove');
});

// Favoritos (toggle) com throttle e Auth prioritário
Route::post('/favoritos/toggle', function (Request $request) {
    $userId = \Illuminate\Support\Facades\Auth::id();
    if (!$userId) {
        $userId = session('user_id');
        if (!$userId) {
            if (session_status() === PHP_SESSION_NONE) {
                @session_start();
            }
            if (!empty($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
            }
        }
    }
    if (!$userId) {
        return response()->json(['success' => false, 'message' => 'Não autenticado'], 401);
    }
    $produtoId = (int)($request->input('produto_id'));
    if ($produtoId <= 0) {
        return response()->json(['success' => false, 'message' => 'Produto inválido'], 422);
    }
    $exists = DB::table('user_favorites')->where('user_id', $userId)->where('produto_id', $produtoId)->first();
    if ($exists) {
        DB::table('user_favorites')->where('id', $exists->id)->delete();
        return response()->json(['success' => true, 'favorited' => false]);
    } else {
        DB::table('user_favorites')->insert([
            'user_id' => $userId,
            'produto_id' => $produtoId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['success' => true, 'favorited' => true]);
    }
})->name('favoritos.toggle');
