<?php
use App\Core\View;
require __DIR__ . '/../partials/alertas.php';
$dadosAntigos = $dadosAntigos ?? [];
?>
<h1>Abrir Novo Chamado Técnico</h1>
<form action="?url=chamado/salvar" method="POST">
    <?= View::csrfField() ?>
    <div class="form-group"><label for="titulo">Título do Problema:</label>
        <input type="text" id="titulo" name="titulo" maxlength="120" required value="<?= View::escapar($dadosAntigos['titulo'] ?? '') ?>">
    </div>
    <div class="form-group"><label for="prioridade">Nível de Prioridade:</label>
        <?php $prioAtual = $dadosAntigos['prioridade'] ?? 'Media'; ?>
        <select id="prioridade" name="prioridade" required>
            <?php foreach (['Baixa','Media','Alta'] as $prio): ?><option value="<?= View::escapar($prio) ?>" <?= $prioAtual === $prio ? 'selected' : '' ?>><?= $prio === 'Media' ? 'Média' : $prio ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="form-group"><label for="descricao">Descrição Detalhada:</label>
        <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($dadosAntigos['descricao'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Salvar Chamado</button>
    <a href="?url=chamado/index" class="btn" style="background:#e2e8f0">Cancelar</a>
</form>
