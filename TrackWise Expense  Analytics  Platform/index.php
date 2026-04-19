<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db.php';
$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

$total_r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as t FROM expenses WHERE user_id='$user_id'"));
$total    = $total_r['t'] ?? 0;

$month_r  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as t FROM expenses WHERE user_id='$user_id' AND MONTH(expense_date)=MONTH(NOW()) AND YEAR(expense_date)=YEAR(NOW())"));
$month    = $month_r['t'] ?? 0;

$count_r  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM expenses WHERE user_id='$user_id'"));
$count    = $count_r['c'] ?? 0;

$top_r    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT c.name, SUM(e.amount) as t FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id='$user_id' GROUP BY c.name ORDER BY t DESC LIMIT 1"));
$top_cat  = $top_r['name'] ?? '—';

$recent   = mysqli_query($conn, "SELECT e.*, c.name as category FROM expenses e JOIN categories c ON e.category_id=c.id WHERE e.user_id='$user_id' ORDER BY e.created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — TrackWise</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>
<div class="bg-scene"></div>
<div class="bg-grid"></div>
<div class="bg-orb bg-orb-1"></div>
<div class="bg-orb bg-orb-2"></div>
<div class="bg-orb bg-orb-3"></div>

<!-- TOPBAR -->
<nav class="topbar">
    <a href="index.php" class="topbar-brand">
        <div class="icon">💰</div>
        <div class="name">TRACKWISE</div>
    </a>
    <div class="topbar-nav">
        <a href="add_expense.php" class="btn btn-gold btn-sm">+ Add Expense</a>
        <a href="expenses.php" class="btn btn-ghost btn-sm">📋 Expenses</a>
        <a href="analytics.php" class="btn btn-ghost btn-sm">📊 Analytics</a>
        <a href="logout.php" class="btn btn-red btn-sm">Logout</a>
    </div>
    <div class="topbar-user">
        <div class="avatar"><?= strtoupper(substr($username,0,1)) ?></div>
        <span><?= htmlspecialchars($username) ?></span>
    </div>
</nav>

<div class="main-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1>Good <?= (date('H')<12)?'Morning':(date('H')<17?'Afternoon':'Evening') ?>, <span><?= htmlspecialchars($username) ?></span> 👋</h1>
        <p>Here's your financial overview for today — <?= date('l, F j, Y') ?></p>
    </div>

    <!-- HERO BANNER -->
    <div style="
        background: linear-gradient(135deg, rgba(201,168,76,0.15), rgba(120,80,200,0.1));
        border: 1px solid rgba(201,168,76,0.2);
        border-radius: 20px;
        padding: 35px 40px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        position: relative;
        background-image: linear-gradient(135deg, rgba(201,168,76,0.12), rgba(120,80,200,0.08)),
                          url('https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?w=1200&q=60');
        background-size: cover;
        background-position: center;
        animation: fadeSlideUp 0.5s ease;
    ">
        <div style="position:relative; z-index:1;">
            <div style="font-size:13px; color:rgba(201,168,76,0.8); text-transform:uppercase; letter-spacing:2px; margin-bottom:8px;">Total Lifetime Spending</div>
            <div style="font-family:'Playfair Display',serif; font-size:52px; font-weight:900; color:white; line-height:1;">₹<?= number_format($total, 2) ?></div>
            <div style="font-size:14px; color:rgba(255,255,255,0.5); margin-top:8px;"><?= $count ?> transactions recorded</div>
        </div>
        <div style="position:relative; z-index:1; text-align:right;">
            <a href="add_expense.php" class="btn btn-gold" style="font-size:15px; padding:15px 30px;">+ New Expense</a>
        </div>
        <div style="position:absolute; inset:0; background:linear-gradient(135deg, rgba(10,10,15,0.7), rgba(10,10,15,0.5)); z-index:0;"></div>
    </div>

    <!-- STAT CARDS -->
    <div class="stats-grid">
        <div class="stat-card card-gold" style="animation-delay:0.1s">
            <div class="card-icon">💸</div>
            <div class="card-label">This Month</div>
            <div class="card-value">₹<?= number_format($month, 0) ?></div>
            <div class="card-sub"><?= date('F Y') ?></div>
        </div>
        <div class="stat-card card-green" style="animation-delay:0.2s">
            <div class="card-icon">📊</div>
            <div class="card-label">Transactions</div>
            <div class="card-value"><?= $count ?></div>
            <div class="card-sub">Total recorded</div>
        </div>
        <div class="stat-card card-blue" style="animation-delay:0.3s">
            <div class="card-icon">🏆</div>
            <div class="card-label">Top Category</div>
            <div class="card-value" style="font-size:20px; margin-top:4px;"><?= $top_cat ?></div>
            <div class="card-sub">Highest spending</div>
        </div>
        <div class="stat-card card-red" style="animation-delay:0.4s">
            <div class="card-icon">📅</div>
            <div class="card-label">Avg Per Month</div>
            <div class="card-value">₹<?= $count > 0 ? number_format($total / max(1, (int)date('n')), 0) : 0 ?></div>
            <div class="card-sub">Estimated average</div>
        </div>
    </div>

    <!-- RECENT EXPENSES -->
    <div class="panel">
        <div class="panel-header">
            <div class="panel-title">Recent Transactions</div>
            <a href="expenses.php" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <?php if(mysqli_num_rows($recent) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td style="color:var(--text-dim)"><?= date('d M Y', strtotime($row['expense_date'])) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><span class="cat-badge"><?= $row['category'] ?></span></td>
                    <td><span class="amount">₹<?= number_format($row['amount'], 2) ?></span></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty">
            <div class="empty-icon">💳</div>
            <h3>No expenses yet</h3>
            <p>Add your first expense to get started</p>
            <br>
            <a href="add_expense.php" class="btn">+ Add Expense</a>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>