<?php
use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\RecipeController;
use App\Controllers\KitController;
use App\Controllers\CreatorController;
use App\Controllers\AdminController;

$router = new Router();

// Vitrine Principal e Filtros
$router->get('/', [AuthController::class, 'landing']);
$router->get('/explorar', [HomeController::class, 'index']);

// Autenticação e Assinatura Clube GastroMatch
$router->get('/login', [AuthController::class, 'loginForm']);$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

// Receitas, Videoaulas e Comunidade
$router->get('/receita/{id}', [RecipeController::class, 'show']);
$router->post('/receita/{id}/desbloquear', [RecipeController::class, 'unlock']);$router->post('/receita/{id}/comunidade', [RecipeController::class, 'addPost']);
$router->get('/nova-receita', [RecipeController::class, 'createForm']);$router->post('/nova-receita', [RecipeController::class, 'store']);

// Kits Mise en Place (Validação de Raio km)
$router->get('/kits', [KitController::class, 'index']);$router->post('/kits/pedir', [KitController::class, 'order']);

// Curadoria Profissional (Chefs e Restaurantes)
$router->get('/quero-ser-criador', [CreatorController::class, 'applyForm']);$router->post('/quero-ser-criador', [CreatorController::class, 'submitApplication']);
$router->get('/painel-chef', [CreatorController::class, 'dashboard']);

// Painel Administrativo de Curadoria
$router->get('/admin', [AdminController::class, 'dashboard']);
$router->post('/admin/aprovar/{id}', [AdminController::class, 'approveCreator']);$router->post('/admin/reprovar/{id}', [AdminController::class, 'rejectCreator']);
$router->post('/admin/assinatura/{id}/ativar', [AdminController::class, 'activateSubscription']);
$router->post('/admin/assinatura/{id}/cancelar', [AdminController::class, 'cancelSubscription']);

return $router;