<?php
declare(strict_types=1);

require_once 'config/db.php';

header('Content-Type: application/json');

// Captura a ação enviada pelo jQuery
$action = $_REQUEST['action'] ?? '';

try {
    $response = match ($action) {
        'salvar_produto' => salvarProduto($pdo),
        'registrar_venda' => registrarVenda($pdo),
        'listar_produtos' => listarProdutos($pdo),
        default => throw new Exception('Ação não definida ou inválida.'),
    };
    echo json_encode($response);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}

/**
 * Lógica para Criar ou Editar Produto
 */
function salvarProduto(PDO $pdo): array {
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $codigo = $_POST['codigo'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $custo = (float)($_POST['custo'] ?? 0);
    $venda = (float)($_POST['venda'] ?? 0);
    $estoque_inicial = (int)($_POST['estoque_inicial'] ?? 0);

    if ($id) {
        $sql = "UPDATE produtos SET codigo = ?, nome = ?, custo_unitario = ?, valor_venda = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$codigo, $nome, $custo, $venda, $id]);
    } else {
        $sql = "INSERT INTO produtos (codigo, nome, custo_unitario, valor_venda, estoque_atual) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$codigo, $nome, $custo, $venda, $estoque_inicial]);
    }

    return ['status' => 'success', 'message' => 'Produto salvo com sucesso!'];
}

/**
 * Lógica de Venda com Baixa Automática de Estoque
 */
function registrarVenda(PDO $pdo): array {
    $produto_id = (int)$_POST['produto_id'];
    $quantidade = (int)$_POST['quantidade'];
    $data_venda = $_POST['data_venda'] ?: date('Y-m-d');

    // 1. Verificar se há estoque disponível
    $stmt = $pdo->prepare("SELECT estoque_atual, valor_venda FROM produtos WHERE id = ?");
    $stmt->execute([$produto_id]);
    $produto = $stmt->fetch();

    if (!$produto || $produto['estoque_atual'] < $quantidade) {
        throw new Exception("Estoque insuficiente! Disponível: " . ($produto['estoque_atual'] ?? 0));
    }

    $valor_total = $quantidade * $produto['valor_venda'];

    // Iniciar Transação para garantir que as duas operações ocorram ou nenhuma
    $pdo->beginTransaction();

    try {
        // 2. Registrar a Venda
        $sqlVenda = "INSERT INTO vendas (produto_id, quantidade, valor_unitario_no_momento, valor_total, data_venda) VALUES (?, ?, ?, ?, ?)";
        $pdo->prepare($sqlVenda)->execute([
            $produto_id, 
            $quantidade, 
            $produto['valor_venda'], 
            $valor_total, 
            $data_venda
        ]);

        // 3. Atualizar Estoque
        $sqlEstoque = "UPDATE produtos SET estoque_atual = estoque_atual - ? WHERE id = ?";
        $pdo->prepare($sqlEstoque)->execute([$quantidade, $produto_id]);

        $pdo->commit();
        return ['status' => 'success', 'message' => 'Venda registrada e estoque atualizado!'];
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Listagem simples para alimentar tabelas ou Selects
 */
function listarProdutos(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome ASC");
    return $stmt->fetchAll();
}