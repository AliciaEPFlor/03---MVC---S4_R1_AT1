<?php
use App\Core\View;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::escapar($tituloPagina ?? 'LogiTech Sistemas - Suporte') ?></title>
    <style>
        :root{--primary:#0f4c81;--bg:#f4f6f9;--card:#fff;--text:#1e293b}
        body{font-family:system-ui,sans-serif;background:var(--bg);color:var(--text);margin:0}
        header{background:var(--primary);color:#fff;padding:1rem 2rem;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap}
        header a{color:#fff;text-decoration:none;font-weight:600;margin-left:1rem}
        main{max-width:960px;margin:2rem auto;background:var(--card);padding:2rem;border-radius:8px;box-shadow:0 2px 8px #0001}
        table{width:100%;border-collapse:collapse;margin-top:1rem}th,td{padding:.75rem;text-align:left;border-bottom:1px solid #e2e8f0}
        th{background:#f8fafc}.btn{display:inline-block;padding:.5rem 1rem;border-radius:4px;text-decoration:none;border:0;cursor:pointer;font-size:.9rem}
        .btn-primary{background:var(--primary);color:white}.btn-danger{background:#dc2626;color:white}.btn-warning{background:#d97706;color:white}
        .badge{padding:.25rem .6rem;border-radius:999px;font-size:.8rem;font-weight:bold}.alta{background:#fee2e2;color:#991b1b}.media{background:#fef3c7;color:#92400e}.baixa{background:#dcfce7;color:#166534}
        .alert-success{background:#dcfce7;color:#166534;padding:1rem;border-radius:4px;margin-bottom:1rem}.alert-error{background:#fee2e2;color:#991b1b;padding:1rem;border-radius:4px;margin-bottom:1rem}
        .form-group{margin-bottom:1rem}label{display:block;font-weight:600;margin-bottom:.3rem}
        input,select,textarea{width:100%;padding:.6rem;border:1px solid #cbd5e1;border-radius:4px;box-sizing:border-box}
        footer{text-align:center;padding:1.5rem;color:#64748b;font-size:.85rem}
    </style>
</head>
<body>
<header>
    <div><strong>LogiTech Sistemas</strong> | Central de Chamados</div>
    <nav><a href="?url=chamado/index">Chamados</a><a href="?url=chamado/criar">+ Abrir Chamado</a></nav>
</header>
<main><?= $conteudo ?></main>
<footer>LogiTech Sistemas &copy; <?= date('Y') ?> — Projeto Técnico em Desenvolvimento de Sistemas (SENAI)</footer>
</body>
</html>
