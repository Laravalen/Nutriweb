<section>
    <h2>Painel de Curadoria Profissional</h2>
    <p class="muted">Aprove ou reprove solicitações de chefs e restaurantes verificando CNPJ, Alvará Sanitário e Diploma.</p>

    <table class="data-table">
        <thead>
            <tr>
                <th>Profissional / Estabelecimento</th>
                <th>Credenciais</th>
                <th>Raio Kit</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($profiles as $p): ?>
                <tr>
                    <td>
                        <strong><?= e($p['business_name']) ?></strong><br>
                        <small><?= e($p['name']) ?> (<?= e($p['city']) ?>)</small>
                    </td>
                    <td>
                        CNPJ: <?= e($p['cnpj'] ?: '—') ?><br>
                        Alvará: <?= e($p['alvara_number'] ?: '—') ?><br>
                        Diploma: <?= e($p['diploma_code'] ?: '—') ?>
                    </td>
                    <td><?= (int)$p['delivery_radius_km'] ?> km</td>
                    <td><span class="badge badge-exclusive"><?= strtoupper(e($p['status'])) ?></span></td>
                    <td>
                        <?php if ($p['status'] === 'pending'): ?>
                            <form method="POST" action="<?= e(url('/admin/aprovar/' . (int)$p['id'])) ?>" style="display:inline;">
                                <button type="submit" class="btn btn-primary">Aprovar</button>
                            </form>
                            <form method="POST" action="<?= e(url('/admin/reprovar/' . (int)$p['id'])) ?>" style="display:inline;">
                                <button type="submit" class="btn btn-outline">Reprovar</button>
                            </form>
                        <?php else: ?>
                            <span>Revisado</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<section class="inner-page">
    <span class="eyebrow">— CONTROLE DE ACESSO</span>
    <h2>Assinaturas GastroMatch</h2>
    <p class="muted">Ative ou desative o acesso premium somente depois de validar a assinatura fora da plataforma. O checkout ainda não está integrado.</p>
    <table class="data-table">
        <thead><tr><th>Usuário</th><th>Perfil</th><th>Assinatura</th><th>Ação administrativa</th></tr></thead>
        <tbody>
        <?php foreach (($users ?? []) as $account): ?>
            <tr>
                <td><strong><?= e($account['name']) ?></strong><br><small><?= e($account['email']) ?></small></td>
                <td><?= e($account['role']) ?></td>
                <td><?= (int)$account['is_subscriber'] === 1 ? 'Ativa' : 'Inativa' ?></td>
                <td>
                    <?php if ((int)$account['is_subscriber'] === 1): ?>
                        <form method="post" action="<?= e(url('/admin/assinatura/' . (int)$account['id'] . '/cancelar')) ?>"><button class="btn btn-outline" type="submit">Desativar</button></form>
                    <?php else: ?>
                        <form method="post" action="<?= e(url('/admin/assinatura/' . (int)$account['id'] . '/ativar')) ?>"><button class="btn btn-primary" type="submit">Ativar após validação</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
