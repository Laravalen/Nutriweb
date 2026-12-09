<section class="auth-box">
    <span class="eyebrow">SABORES QUE CONTAM HISTÓRIAS</span>
    <h2>Bem-vindo ao GastroMatch</h2>
    <p class="muted">Entre para acessar receitas, videoaulas, kits gastronômicos e a comunidade. Chefs assinantes têm acesso às ferramentas profissionais e à publicação de conteúdo premium.</p>
    <p class="muted">Entre como cliente ou profissional. O sistema identifica automaticamente seu perfil e libera apenas os recursos correspondentes à sua conta.</p>
    <form method="POST" action="<?= e(url('/login')) ?>" class="form-stack">
        <label>E-mail
            <input type="email" name="email" required placeholder="seu@email.com">
        </label>
        <label>Senha
            <input type="password" name="password" required placeholder="••••••">
        </label>
        <button type="submit" class="btn btn-primary">Entrar</button>
    </form>
    <p class="muted" style="margin-top:16px">Ainda não tem cadastro? <a href="<?= e(url('/register')) ?>">Criar minha conta</a></p>
    <div class="demo-accounts">
        <strong>Contas demonstrativas (senha: password):</strong>
        <ul>
            <li>Admin Curadoria: <code>admin@nutriweb.com.br</code></li>
            <li>Chef Aprovada: <code>helena@osteriamansur.com.br</code></li>
            <li>Cliente Joinville (Kit liberado): <code>mariana@gmail.com</code></li>
            <li>Cliente Curitiba (Kit bloqueado por km): <code>rafael@gmail.com</code></li>
        </ul>
    </div>
</section>