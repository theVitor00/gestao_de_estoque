<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Produtos - Estoque Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .bg-primary { background-color: #00AEA7; }
        .bg-secondary { background-color: #002970; }
        .border-primary { border-color: #00AEA7; }
    </style>
</head>
<body class="bg-gray-100 flex">

    <aside class="w-64 bg-secondary min-h-screen text-white p-6">
        <h1 class="text-2xl font-bold mb-10 text-center">Estoque Pro</h1>
        <nav class="space-y-4">
            <a href="index.php" class="block py-2.5 px-4 rounded transition hover:bg-white/10">Dashboard</a>
            <a href="produtos.php" class="block py-2.5 px-4 rounded transition bg-white/10">Produtos</a>
            <a href="vendas.php" class="block py-2.5 px-4 rounded transition hover:bg-white/10">Vendas (Saídas)</a>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <header class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Cadastro de Produtos</h2>
            <button onclick="$('#modalProduto').removeClass('hidden')" class="bg-primary text-white px-6 py-2 rounded-lg font-bold shadow-md hover:opacity-90">
                + Novo Produto
            </button>
        </header>

        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Código</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Custo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Venda</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estoque</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
                    while($row = $stmt->fetch()): 
                    ?>
                    <tr>
                        <td class="px-6 py-4 text-sm font-mono text-gray-600"><?= $row['codigo'] ?></td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900"><?= $row['nome'] ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600">R$ <?= number_format($row['custo_unitario'], 2, ',', '.') ?></td>
                        <td class="px-6 py-4 text-sm text-gray-900 font-semibold">R$ <?= number_format($row['valor_venda'], 2, ',', '.') ?></td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 rounded <?= $row['estoque_atual'] <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>">
                                <?= $row['estoque_atual'] ?> un
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <button onclick='editarProduto(<?= json_encode($row) ?>)' class="text-blue-600 hover:text-blue-900 mr-3">Editar</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalProduto" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-lg w-full max-w-md p-8 shadow-2xl">
            <h3 id="modalTitle" class="text-xl font-bold mb-6 text-[#002970]">Novo Produto</h3>
            <form id="formProduto" class="space-y-4">
                <input type="hidden" name="action" value="salvar_produto">
                <input type="hidden" name="id" id="prod_id">
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium">Nome do Produto</label>
                        <input type="text" name="nome" id="prod_nome" class="w-full border p-2 rounded mt-1 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Código/SKU</label>
                        <input type="text" name="codigo" id="prod_codigo" class="w-full border p-2 rounded mt-1 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Estoque Inicial</label>
                        <input type="number" name="estoque_inicial" id="prod_estoque" class="w-full border p-2 rounded mt-1 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Custo Unitário</label>
                        <input type="number" step="0.01" name="custo" id="prod_custo" class="w-full border p-2 rounded mt-1 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Valor de Venda</label>
                        <input type="number" step="0.01" name="venda" id="prod_venda" class="w-full border p-2 rounded mt-1 bg-gray-50" required>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-8">
                    <button type="button" onclick="fecharModal()" class="px-4 py-2 text-gray-500 hover:underline">Cancelar</button>
                    <button type="submit" class="bg-primary text-white px-6 py-2 rounded font-bold">Salvar Produto</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function fecharModal() {
            $('#modalProduto').addClass('hidden');
            $('#formProduto')[0].reset();
            $('#prod_id').val('');
            $('#modalTitle').text('Novo Produto');
            $('#prod_estoque').prop('readonly', false);
        }

        function editarProduto(data) {
            $('#modalTitle').text('Editar Produto');
            $('#prod_id').val(data.id);
            $('#prod_nome').val(data.nome);
            $('#prod_codigo').val(data.codigo);
            $('#prod_custo').val(data.custo_unitario);
            $('#prod_venda').val(data.valor_venda);
            $('#prod_estoque').val(data.estoque_atual).prop('readonly', true);
            $('#modalProduto').removeClass('hidden');
        }

        $('#formProduto').submit(function(e) {
            e.preventDefault();
            $.post('api.php', $(this).serialize(), function(res) {
                alert(res.message);
                location.reload();
            });
        });
    </script>
</body>
</html>