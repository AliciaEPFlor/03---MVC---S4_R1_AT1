<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Chamado;

/** Controller das rotas CRUD de chamados. */
final class ChamadoController
{
    public function __construct(private Chamado $model) {}

    public function index(): void
    {
        $status = isset($_GET['status']) ? trim((string) $_GET['status']) : '';
        $permitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if ($status !== '' && !in_array($status, $permitidos, true)) {
            http_response_code(400);
            $status = '';
            $erros = ['Filtro de status inválido.'];
        } else {
            $erros = [];
        }
        $chamados = $status === '' ? $this->model->listarTodos() : $this->model->listarPorStatus($status);
        View::render('chamados/listar', compact('chamados', 'status', 'erros'));
    }

    public function criar(): void
    {
        View::render('chamados/criar', ['dadosAntigos' => [], 'erros' => [], 'mensagem' => null]);
    }

    public function salvar(): void
    {
        $this->validarCsrf();
        $dados = $this->validarDados($_POST, false);
        if ($dados['erros']) {
            View::render('chamados/criar', ['dadosAntigos' => $_POST, 'erros' => $dados['erros'], 'mensagem' => null]);
            return;
        }
        $this->model->criar($dados['dados']);
        $this->redirecionar('?url=chamado/index');
    }

    public function editar(int $id): void
    {
        $chamado = $this->model->buscarPorId($id);
        if (!$chamado) { http_response_code(404); exit('Chamado não encontrado.'); }
        View::render('chamados/editar', ['chamado' => $chamado, 'erros' => [], 'mensagem' => null]);
    }

    public function atualizar(): void
    {
        $this->validarCsrf();
        $dados = $this->validarDados($_POST, true);
        if ($dados['erros']) {
            $chamado = $_POST;
            View::render('chamados/editar', ['chamado' => $chamado, 'erros' => $dados['erros'], 'mensagem' => null]);
            return;
        }
        if (!$this->model->buscarPorId((int)$dados['dados']['id'])) { http_response_code(404); exit('Chamado não encontrado.'); }
        $this->model->atualizar($dados['dados']);
        $this->redirecionar('?url=chamado/index');
    }

    public function excluir(): void
    {
        $this->validarCsrf();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || !$this->model->buscarPorId((int)$id)) { http_response_code(404); exit('Chamado não encontrado.'); }
        $this->model->excluir((int)$id);
        $this->redirecionar('?url=chamado/index');
    }

    private function validarCsrf(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
        $enviado = (string)($_POST['csrf_token'] ?? '');
        $sessao = (string)($_SESSION['csrf_token'] ?? '');
        if ($enviado === '' || $sessao === '' || !hash_equals($sessao, $enviado)) {
            http_response_code(403);
            exit('403 Forbidden: token CSRF inválido.');
        }
    }

    private function validarDados(array $entrada, bool $edicao): array
    {
        $erros = [];
        $titulo = trim((string)($entrada['titulo'] ?? ''));
        $descricao = trim((string)($entrada['descricao'] ?? ''));
        $prioridade = (string)($entrada['prioridade'] ?? '');
        $status = (string)($entrada['status'] ?? 'Aberto');

        if ($edicao && (filter_var($entrada['id'] ?? null, FILTER_VALIDATE_INT) === false || (int)$entrada['id'] < 1)) $erros[] = 'ID inválido.';

        if ($titulo === '' || mb_strlen($titulo) > 120) $erros[] = 'Título é obrigatório e deve ter até 120 caracteres.';

        if ($descricao === '') $erros[] = 'Descrição é obrigatória.';

        if (!in_array($prioridade, ['Baixa', 'Media', 'Alta'], true)) $erros[] = 'Prioridade inválida.';

        if (!in_array($status, ['Aberto', 'Em Andamento', 'Concluido'], true)) $erros[] = 'Status inválido.';
        
        return ['erros' => $erros, 'dados' => ['id' => (int)($entrada['id'] ?? 0), 'titulo' => $titulo, 'descricao' => $descricao, 'prioridade' => $prioridade, 'status' => $status]];
    }

    private function redirecionar(string $url): never
    {
        header('Location: ' . $url, true, 303);
        exit;
    }
}
