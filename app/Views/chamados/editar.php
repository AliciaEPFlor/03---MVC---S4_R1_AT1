<?php
use App\Core\View;
require __DIR__ . '/../partials/alertas.php';
?>
<h1>Editar Chamado Técnico #<?= (int) $chamado['id'] ?></h1>
<form action="?url=chamado/atualizar" method="POST">
    <?= View::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">
    <div class="form-group">
        <label for="titulo">Título do Problema:</label>
        <input type="text" id="titulo" name="titulo" required maxlength="120" value="<?= View::escapar($chamado['titulo'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="prioridade">Nível de Prioridade:</label>
        <select id="prioridade" name="prioridade" required>
            <?php foreach (['Baixa', 'Media', 'Alta'] as $prio): ?>
                <option value="<?= View::escapar($prio) ?>" <?= ($chamado['prioridade'] ?? '') === $prio ? 'selected' : '' ?>><?= $prio === 'Media' ? 'Média' : $prio ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="status">Status do Atendimento:</label>
        <select id="status" name="status" required>
            <?php foreach (['Aberto', 'Em Andamento', 'Concluido'] as $st): ?>
                <option value="<?= View::escapar($st) ?>" <?= ($chamado['status'] ?? '') === $st ? 'selected' : '' ?>><?= View::escapar($st) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <label for="descricao">Descrição Detalhada:</label>
        <textarea id="descricao" name="descricao" rows="5" required><?= View::escapar($chamado['descricao'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    <a href="?url=chamado/index" class="btn" style="background:#e2e8f0">Cancelar</a>
</form>
