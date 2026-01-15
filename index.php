<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Estoque</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .bg-primary { background-color: #00AEA7; }
        .bg-secondary { background-color: #002970; }
        .text-primary { color: #00AEA7; }
    </style>
</head>
<body class="bg-gray-100 flex">

    <aside class="w-64 bg-secondary min-h-screen text-white p-6">
        <h1 class="text-2xl font-bold mb-10">Estoque Pro</h1>
        <nav class="space-y-4">
            <a href="index.php" class="block py-2.5 px-4 rounded transition bg-white/10">Dashboard</a>
            <a href="produtos.php" class="block py-2.5 px-4 rounded transition hover:bg-white/10">Produtos</a>
            <a href="vendas.php" class="block py-2.5 px-4 rounded transition hover:bg-white/10">Vendas</a>
        </nav>
    </aside>

    <main class="flex-1 p-10">
        <header class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Dashboard de Visão Geral</h2>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-[#00AEA7]">
                <p class="text-gray-500 text-sm">Vendas do Mês</p>
                <h3 class="text-2xl font-bold">R$ 12.450,00</h3>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-[#002970]">
                <p class="text-gray-500 text-sm">Produtos em Estoque</p>
                <h3 class="text-2xl font-bold">842 itens</h3>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-yellow-400">
                <p class="text-gray-500 text-sm">Valor em Mercadoria</p>
                <h3 class="text-2xl font-bold">R$ 45.200,00</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-bold mb-4">Vendas por Período</h3>
            <canvas id="vendasChart" height="100"></canvas>
        </div>
    </main>

    <script>
        const ctx = document.getElementById('vendasChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab', 'Dom'],
                datasets: [{
                    label: 'Vendas Semanais',
                    data: [12, 19, 3, 5, 2, 3, 7],
                    borderColor: '#00AEA7',
                    tension: 0.1
                }]
            }
        });
    </script>
</body>
</html>