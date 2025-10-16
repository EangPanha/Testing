<?php
require_once 'init.php';
if (!is_logged_in()) {
    $_SESSION['after_login_redirect'] = 'account.php';
    redirect('login.php');
}
$user = get_user($pdo, $_SESSION['user_id']);
include 'includes/header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

<style>
/* ===== Body & Font ===== */
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f0f4ff, #fdfcfc);
    color: #333;
    padding-bottom: 50px;
}

/* ===== Container ===== */
.account-container {
    max-width: 1000px;
    margin: 80px auto;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    animation: fadeInUp 0.8s ease;
}

@keyframes fadeInUp {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
}

/* ===== Header ===== */
.account-header {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    text-align: center;
    padding: 60px 30px;
    position: relative;
    clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
}

.account-header h2 {
    font-weight: 700;
    font-size: 2.2rem;
}

.account-header p {
    margin-top: 8px;
    font-size: 1.1rem;
    opacity: 0.9;
}

/* ===== Profile Card ===== */
.account-details {
    padding: 40px;
}

.account-details h4 {
    font-weight: 600;
    color: #764ba2;
    margin-bottom: 20px;
}

.info-box {
    background: linear-gradient(135deg, #e0e7ff, #f0f4ff);
    border-radius: 15px;
    padding: 25px 30px;
    margin-bottom: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.info-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
}

.info-box p {
    font-size: 1rem;
    margin-bottom: 8px;
}

.info-box strong {
    color: #222;
}

/* ===== Orders Section ===== */
.order-section h4 {
    font-weight: 600;
    color: #667eea;
    margin-bottom: 20px;
}

.order-card {
    border-radius: 15px;
    background: #fff;
    padding: 20px 25px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
    border-left: 5px solid transparent;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
}

.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
    border-left-color: #667eea;
}

.order-info {
    font-size: 0.95rem;
}

.order-info strong {
    font-weight: 600;
    color: #222;
}

.order-status {
    padding: 8px 16px;
    border-radius: 25px;
    font-weight: 500;
    font-size: 0.85rem;
    text-transform: uppercase;
}

.order-status.pending { background-color: #ffe082; color: #333; }
.order-status.completed { background-color: #81c784; color: #fff; }
.order-status.cancelled { background-color: #e57373; color: #fff; }

.order-icon {
    font-size: 1.5rem;
    margin-right: 10px;
    color: #667eea;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .account-header h2 { font-size: 1.8rem; }
    .account-details { padding: 25px; }
    .order-card { flex-direction: column; align-items: flex-start; gap: 8px; }
}

/* ===== Cool Animations ===== */
.order-card .order-status {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}
</style>

<div class="account-container shadow-lg">
    <div class="account-header">
        <h2>Your Account</h2>
        <p>Welcome back, <strong><?php echo htmlspecialchars($user['username']); ?></strong> 👋</p>
    </div>

    <div class="account-details">
        <h4>Profile Information</h4>
        <div class="info-box">
            <p><i class="fas fa-user me-2"></i><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><i class="fas fa-envelope me-2"></i><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        </div>

        <div class="order-section">
            <h4>Your Orders</h4>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user['id']]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($orders): ?>
                <?php foreach ($orders as $o): 
                    $status = strtolower($o['status']);
                    $badgeClass = ($status == 'completed') ? 'completed' : (($status == 'cancelled') ? 'cancelled' : 'pending');
                ?>
                    <div class="order-card">
                        <div class="order-info d-flex align-items-center">
                            <span class="order-icon"><i class="fas fa-receipt"></i></span>
                            <div>
                                <strong>Order #<?php echo $o['id']; ?></strong><br>
                                <span>💰 <strong>$<?php echo number_format($o['total_amount'], 2); ?></strong></span>
                            </div>
                        </div>
                        <span class="order-status <?php echo $badgeClass; ?>">
                            <?php echo ucfirst($status); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">You haven’t placed any orders yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>
