<?php
use App\Core\View;
require __DIR__ . '/../partials/alertas.php';
$filtroStatus = $status ?? ($filtroStatus ?? '');
?>
<div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
    <h1>Chamados Técnicos</h1><a href="?url=chamado/criar" class="btn btn-primary">+ Novo Chamado</a>
</div>
<div style="margin:1rem 0;display:flex;gap:.5rem;flex-wrap:wrap">
    <a href="?url=chamado/index" class="btn" style="background:#e2e8f0">Todos</a>
    <a href="?url=chamado/index&status=Aberto" class="btn" style="background:#e2e8f0">Abertos</a>
    <a href="?url=chamado/index&status=Em%20Andamento" class="btn" style="background:#e2e8f0">Em Andamento</a>
    <a href="?url=chamado/index&status=Concluido" class="btn" style="background:#e2e8f0">Concluídos</a>
</div>
<?php if (empty($chamados)): ?><p>Nenhum chamado técnico registrado no momento.</p>
<?php else: ?>
<table><thead><tr><th>#ID</th><th>Título</th><th>Prioridade</th><th>Status</th><th>Abertura</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($chamados as $c): ?>
<tr>
<td><?= (int) $c['id'] ?></td><td><strong><?= View::escapar($c['titulo'] ?? '') ?></strong></td>
<td><span class="badge <?= View::escapar(strtolower((string)($c['prioridade'] ?? ''))) ?>"><?= View::escapar($c['prioridade'] ?? '') ?></span></td>
<td><?= View::escapar($c['status'] ?? '') ?></td>
<td><?= !empty($c['criado_em']) ? View::escapar(date('d/m/Y H:i', strtotime($c['criado_em']))) : '—' ?></td>
<td><a href="?url=chamado/editar/<?= (int)$c['id'] ?>" class="btn btn-warning">Editar</a>
<form action="?url=chamado/excluir" method="POST" style="display:inline" onsubmit="return confirm('Confirma a exclusão deste chamado?');">
<?= View::csrfField() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
<button type="submit" class="btn btn-danger">Excluir</button></form></td>
</tr>
<?php endforeach; ?></tbody></table><?php endif; ?>
