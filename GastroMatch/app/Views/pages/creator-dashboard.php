<section class="inner-page creator-dashboard">
    <span class="eyebrow">— ÁREA PROFISSIONAL GASTROMATCH</span>
    <h1>Painel do chef</h1>
    <p class="page-lead">Acompanhe a aprovação do seu perfil e o acesso aos recursos profissionais.</p>

    <div class="dashboard-grid">
        <article class="dashboard-card">
            <span class="dashboard-label">PERFIL PROFISSIONAL</span>
            <?php if ($profile): ?>
                <h2><?= e($profile['business_name']) ?></h2>
                <p><?= e($profile['specialty']) ?></p>
                <strong class="status-pill status-<?= e($profile['status']) ?>"><?= e(strtoupper($profile['status'])) ?></strong>
            <?php else: ?>
                <h2>Perfil não cadastrado</h2>
                <p>Envie seus dados para análise da curadoria.</p>
                <a class="btn btn-primary" href="<?= e(url('/quero-ser-criador')) ?>">Solicitar perfil profissional</a>
            <?php endif; ?>
        </article>
        <article class="dashboard-card">
            <span class="dashboard-label">ASSINATURA PROFISSIONAL</span>
            <?php if ((int)$user['is_subscriber'] === 1): ?>
                <h2>Assinatura ativa</h2>
                <p>Os recursos premium de criação estão liberados para esta conta.</p>
                <strong class="status-pill status-approved">ATIVA</strong>
            <?php else: ?>
                <h2>Plano não ativo</h2>
                <p>Esta conta pode consultar o painel, mas não pode publicar conteúdo premium.</p>
                <strong class="status-pill status-pending">SEM ASSINATURA</strong>
                <small>O pagamento online ainda não está integrado. A ativação deve ocorrer após validação administrativa.</small>
            <?php endif; ?>
        </article>
        <article class="dashboard-card">
            <span class="dashboard-label">RECEITAS PUBLICADAS</span>
            <h2><?= (int)$recipeCount ?></h2>
            <p>Receitas vinculadas ao seu perfil.</p>
        </article>
    </div>

    <div class="dashboard-actions">
        <?php if ($profile && $profile['status'] === 'approved' && (int)$user['is_subscriber'] === 1): ?>
            <a class="btn btn-primary" href="<?= e(url('/nova-receita')) ?>">Publicar nova receita</a>
        <?php else: ?>
            <button class="btn btn-disabled" type="button" disabled>Publicação premium indisponível</button>
        <?php endif; ?>
        <a class="btn btn-outline" href="<?= e(url('/')) ?>">Voltar ao catálogo</a>
    </div>
</section>
