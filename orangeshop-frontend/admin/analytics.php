<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/config.php';
require_once '../config/api.php';
requireAuth('admin'); // Only admins

// INITIAL PHP FETCH FOR IMMEDIATE LOAD
$dashboard = apiRequest('/analytics?action=dashboard');
$categoryStock = apiRequest('/analytics?action=category-stock');

// SET DEFENSIVE DEFAULTS FOR ANALYTICS DATA
$categoryStock = is_array($categoryStock) ? $categoryStock : [];
$dashboard = is_array($dashboard) ? $dashboard : [];

$mostSold     = $dashboard['most_sold_products'] ?? [];
$mostViewed   = $dashboard['most_viewed_products'] ?? [];
$mostSearched = $dashboard['most_searched_terms'] ?? [];
$salesStats   = $dashboard['sales_statistics'] ?? ['total_orders'=>0,'revenue'=>0,'shipped'=>0,'cancelled'=>0];

include '../components/header.php';
include '../components/navbar.php';
?>

<div class="max-w-6xl mx-auto p-6">

<h1 class="text-3xl font-bold mb-4">Admin Analytics</h1>

<!-- ORDER STATS -->
<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 shadow rounded">Orders<br><b id="total-orders"><?= $salesStats['total_orders'] ?></b></div>
    <div class="bg-white p-4 shadow rounded">Revenue<br><b id="total-revenue">৳<?= $salesStats['revenue'] ?></b></div>
    <div class="bg-white p-4 shadow rounded">Shipped<br><b id="total-shipped"><?= $salesStats['shipped'] ?></b></div>
    <div class="bg-white p-4 shadow rounded">Cancelled<br><b id="total-cancelled"><?= $salesStats['cancelled'] ?></b></div>
</div>

<!-- TOP PRODUCTS -->
<div class="grid grid-cols-2 gap-6 mb-6">

<div class="bg-white p-4 shadow rounded">
<h2 class="font-semibold mb-2">Top Viewed Products</h2>
<div id="most-viewed">
    <?php foreach ($mostViewed as $p): ?>
    <p><?= htmlspecialchars($p['title']) ?> (<?= $p['views'] ?>)</p>
    <?php endforeach; ?>
</div>
</div>

<div class="bg-white p-4 shadow rounded">
<h2 class="font-semibold mb-2">Top Selling Products</h2>
<div id="most-sold">
    <?php foreach ($mostSold as $p): ?>
    <p><?= htmlspecialchars($p['title']) ?> (<?= $p['sales'] ?>)</p>
    <?php endforeach; ?>
</div>
</div>

</div>

<!-- SEARCH -->
<div class="bg-white p-4 shadow rounded mb-6">
<h2 class="font-semibold mb-2">Search Analytics</h2>
<div id="most-searched">
    <?php foreach ($mostSearched as $s): ?>
    <p><?= htmlspecialchars($s['search_term']) ?> — <?= $s['results_count'] ?></p>
    <?php endforeach; ?>
</div>
</div>

<!-- CATEGORY STOCK -->
<div class="bg-white p-4 rounded shadow mb-6">
<h2 class="text-xl font-semibold mb-4">Category-wise Stock</h2>
<table class="w-full border-collapse border">
    <thead>
        <tr class="bg-gray-100">
            <th class="border p-2 text-left">Category</th>
            <th class="border p-2 text-right">Available Stock</th>
        </tr>
    </thead>
    <tbody id="category-stock-body">
        <?php 
        $totalStock = 0;
        if (!empty($categoryStock)):
            foreach ($categoryStock as $row):
                $stock = (int)($row['total_stock'] ?? 0);
                $totalStock += $stock;
        ?>
        <tr>
            <td class="border p-2"><?= htmlspecialchars($row['category_name']) ?></td>
            <td class="border p-2 text-right"><?= $stock ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr>
            <td colspan="2" class="border p-2 text-center text-gray-500">No stock data available</td>
        </tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr class="bg-gray-200 font-bold">
            <td class="border p-2 text-right">Total</td>
            <td class="border p-2 text-right" id="category-stock-total"><?= $totalStock ?></td>
        </tr>
    </tfoot>
</table>
</div>

<!-- PDF -->
<div class="mt-6">
    <a href="analytics-pdf.php" target="_blank"
       class="bg-orange-600 text-white px-4 py-2 rounded">
       Download Analytics PDF
    </a>
</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    // FUNCTION TO FETCH DASHBOARD DATA DYNAMICALLY
    function fetchDashboard() {
        fetch('/orange/php-backend/api/analytics.php?action=dashboard')
            .then(res => res.json())
            .then(data => {
                if (!data) return;

                // Update stats
                document.getElementById('total-orders').textContent = data.sales_statistics?.total_orders ?? 0;
                document.getElementById('total-revenue').textContent = "৳" + (data.sales_statistics?.revenue ?? 0);
                document.getElementById('total-shipped').textContent = data.sales_statistics?.shipped ?? 0;
                document.getElementById('total-cancelled').textContent = data.sales_statistics?.cancelled ?? 0;

                // Update top viewed
                const mostViewedDiv = document.getElementById('most-viewed');
                mostViewedDiv.innerHTML = '';
                (data.most_viewed_products || []).forEach(p => {
                    const pEl = document.createElement('p');
                    pEl.textContent = `${p.title} (${p.views})`;
                    mostViewedDiv.appendChild(pEl);
                });

                // Update top sold
                const mostSoldDiv = document.getElementById('most-sold');
                mostSoldDiv.innerHTML = '';
                (data.most_sold_products || []).forEach(p => {
                    const pEl = document.createElement('p');
                    pEl.textContent = `${p.title} (${p.sales})`;
                    mostSoldDiv.appendChild(pEl);
                });

                // Update search terms
                const mostSearchedDiv = document.getElementById('most-searched');
                mostSearchedDiv.innerHTML = '';
                (data.most_searched_terms || []).forEach(s => {
                    const sEl = document.createElement('p');
                    sEl.textContent = `${s.search_term} — ${s.results_count}`;
                    mostSearchedDiv.appendChild(sEl);
                });
            })
            .catch(err => console.error("Failed to fetch dashboard data:", err));
    }

    // FUNCTION TO FETCH CATEGORY-STOCK DYNAMICALLY
    function fetchCategoryStock() {
        fetch('/orange/php-backend/api/analytics.php?action=category-stock')
            .then(res => res.json())
            .then(data => {
                if (!Array.isArray(data)) data = [];
                const tbody = document.getElementById('category-stock-body');
                const totalEl = document.getElementById('category-stock-total');
                let totalStock = 0;
                tbody.innerHTML = '';

                if (data.length === 0) {
                    tbody.innerHTML = `<tr>
                        <td colspan="2" class="border p-2 text-center text-gray-500">
                            No stock data available
                        </td>
                    </tr>`;
                    totalEl.textContent = '0';
                    return;
                }

                data.forEach(row => {
                    const stock = parseInt(row.total_stock) || 0;
                    totalStock += stock;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="border p-2">${row.category_name}</td>
                        <td class="border p-2 text-right">${stock}</td>
                    `;
                    tbody.appendChild(tr);
                });

                totalEl.textContent = totalStock;
            })
            .catch(err => console.error("Failed to fetch category stock:", err));
    }

    // PERFORM INITIAL FETCH ON LOAD
    fetchDashboard();
    fetchCategoryStock();

    // AUTO-REFRESH ANALYTICS DATA EVERY 10 SECONDS
    setInterval(() => {
        fetchDashboard();
        fetchCategoryStock();
    }, 10000);
});
</script>

<?php include '../components/footer.php'; ?>
