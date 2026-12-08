<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/** Model de chamados. Recebe a conexão PDO já configurada pela aplicação. */
final class Chamado
{
    public function __construct(private PDO $pdo) {}

    public function listarTodos(): array
    {
        $sql = 'SELECT * FROM chamados ORDER BY criado_em DESC';
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorStatus(string $status): array
    {
        $permitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $permitidos, true)) {
            return [];
        }
        $stmt = $this->pdo->prepare('SELECT * FROM chamados WHERE status = :status ORDER BY criado_em DESC');
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM chamados WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);
        return $registro ?: null;
    }

    public function criar(array $dados): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO chamados (titulo, descricao, prioridade, status, criado_em) VALUES (:titulo, :descricao, :prioridade, :status, NOW())');
        return $stmt->execute([
            'titulo' => $dados['titulo'], 'descricao' => $dados['descricao'],
            'prioridade' => $dados['prioridade'], 'status' => $dados['status'] ?? 'Aberto',
        ]);
    }

    public function atualizar(array $dados): bool
    {
        $stmt = $this->pdo->prepare('UPDATE chamados SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade, status = :status WHERE id = :id');
        return $stmt->execute([
            'id' => (int) $dados['id'], 'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'], 'prioridade' => $dados['prioridade'],
            'status' => $dados['status'],
        ]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM chamados WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
