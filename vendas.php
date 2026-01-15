<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Vendas - Sistema de Estoque</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .bg-primary { background-color: #00AEA7; }
        .bg-secondary { background-color: #002970; }
        .btn-primary { background-color: #00AEA7; color: white; transition: opacity 0.2s; }
        .btn-primary:hover { opacity: 0.9; }
    </style>
</head>
<body class="bg-gray-100 flex">

    <aside class="w-64 bg-secondary min-h-screen text-white p-6">
        <h1 class="text-2xl font-bold mb-10 text-center">Estoque Pro</h1>
        <nav class="space-y-4">
            <a href="index.php" class="block py-2.5 px-4 rounded transition hover:bg-white/10">Dashboard</a>
            <a href="produtos.php" class="block py-2.5 px-4 rounded transition hover:bg-white/10">Produtos</a>
            <a href="vendas.php" class="block py-2.5 px-4 rounded transition bg-white/10">Vendas (Saídas)</a>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Registro de Vendas Diárias</h2>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-white p-6 rounded-lg shadow-sm border-t-4 border-[#00AEA7]">
                <h3 class="text-lg font-semibold mb-4 italic text-gray-600">Nova Saída</h3>
                <form id="formVenda" class="space-y-4">
                    <input type="hidden" name="action" value="registrar_venda">
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Produto</label>
                        <select name="produto_id" id="selectProdutos" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 bg-gray-50 focus:ring-[#00AEA7] focus:border-[#00AEA7]" required>
                            <option value="">Selecione um produto...</option>
                            <?php
                            $stmt = $pdo->query("SELECT id, nome, valor_venda, estoque_atual FROM produtos ORDER BY nome ASC");
                            while($p = $stmt->fetch()) {
                                echo "<option value='{$p['id']}'>{$p['nome']} (Estoque: {$p['estoque_atual']})</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Quantidade Vendida</label>
                        <input type="number" name="quantidade" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 bg-gray-50" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Data da Venda</label>
                        <input type="date" name="data_venda" value="<?php echo date('Y-m-d'); ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 bg-gray-50">
                    </div>

                    <button type="submit" class="w-full btn-primary py-3 rounded-md font-bold shadow-md">
                        Registrar Saída
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold mb-4 text-gray-700">Últimas Vendas Registradas</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qtd</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody id="listaVendas" class="divide-y divide-gray-200">
                            <?php
                            $vendas = $pdo->query("SELECT v.*, p.nome FROM vendas v JOIN produtos p ON v.produto_id = p.id ORDER BY v.created_at DESC LIMIT 10");
                            foreach($vendas as $v): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo date('d/m/Y', strtotime($v['data_venda'])); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo $v['nome']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo $v['quantidade']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">R$ <?php echo number_format($v['valor_total'], 2, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <script>
        $(document).ready(function() {
            $('#formVenda').on('submit', function(e) {
                e.preventDefault();
                const btn = $(this).find('button');
                btn.prop('disabled', true).text('Processando...');

                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        alert(response.message);
                        location.reload(); // Recarrega para atualizar a tabela e o estoque no select
                    },
                    error: function(xhr) {
                        alert("Erro: " + xhr.responseJSON.error);
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Registrar Saída');
                    }
                });
            });
        });
    </script>
</body>
</html>