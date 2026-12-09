<?php $user=current_user(); $flash=get_flash(); ?>
<!doctype html><html lang="pt-BR"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f8f5ef"><meta name="description" content="GastroMatch conecta você a chefs e restaurantes por meio de receitas autorais, aulas e kits gastronômicos.">
<title>GastroMatch — Cozinhe com quem entende</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>"></head><body>
<header class="site-header"><div class="nav-wrap">
<a class="brand" href="<?= e(url('/')) ?>" aria-label="GastroMatch início"><img src="<?= e(url('/assets/img/gastromatch-logo.webp')) ?>" alt="GastroMatch" class="brand-logo"></a>
<button class="mobile-menu" type="button" aria-label="Abrir menu" aria-expanded="false">☰</button>
<nav class="nav-links"><a href="<?= e(url('/explorar')) ?>">Receitas</a><a href="<?= e(url('/kits')) ?>">Kits gastronômicos</a><a href="<?= e(url('/quero-ser-criador')) ?>">Para chefs</a>
<?php if($user && in_array($user['role'],['creator','admin'],true)): ?><a href="<?= e(url('/painel-chef')) ?>">Painel profissional</a><?php endif; ?>
<?php if($user && $user['role']==='admin'): ?><a href="<?= e(url('/admin')) ?>">Curadoria</a><?php endif; ?></nav>
<div class="nav-actions"><?php if($user): ?><span class="user-greeting">Olá, <?= e(explode(' ',$user['name'])[0]) ?></span><form method="post" action="<?= e(url('/logout')) ?>" class="logout-form"><button class="btn btn-outline btn-small" type="submit">Sair</button></form>
<?php else: ?><a class="nav-login" href="<?= e(url('/login')) ?>">Entrar</a><a class="btn btn-primary btn-small" href="<?= e(url('/register')) ?>">Criar conta</a><?php endif; ?></div>
</div></header><main><?php if($flash): ?><div class="flash-wrap"><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div></div><?php endif; ?><?= $content ?></main>
<footer class="site-footer"><div class="footer-inner"><div><a class="footer-logo" href="<?= e(url('/')) ?>"><img src="<?= e(url('/assets/img/gastromatch-logo.webp')) ?>" alt="GastroMatch"></a><p>Receitas autorais, técnicas de chefs e ingredientes selecionados para cozinhar melhor.</p></div>
<div><strong>Explore</strong><a href="<?= e(url('/explorar')) ?>">Receitas</a><a href="<?= e(url('/kits')) ?>">Kits gastronômicos</a><a href="<?= e(url('/quero-ser-criador')) ?>">Seja um parceiro</a></div>
<div><strong>Nosso propósito</strong><p>Conectar pessoas e cozinhas profissionais, valorizar ingredientes e incentivar o aproveitamento integral dos alimentos.</p></div></div>
<div class="footer-bottom">© <?= date('Y') ?> GastroMatch · Plataforma demonstrativa</div></footer><script src="<?= e(url('/assets/js/app.js')) ?>"></script></body></html>
