<?php

$host = "localhost";
$db   = "bank";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Error");
}

$message = "";
$message_type = ""; 

if (isset($_POST['transfer'])) {
    $from   = (int)$_POST['from'];
    $to     = (int)$_POST['to'];
    $amount = (float)$_POST['amount'];

    if ($amount <= 0) {
        $message = "❌ المبلغ غير صالح";
        $message_type = "error";
    } elseif ($from == $to) {
        $message = "⚠️ لا يمكن التحويل لنفس الحساب";
        $message_type = "error";
    } else {
        try {
            $pdo->beginTransaction();

            // Get sender
            $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE id=? FOR UPDATE");
            $stmt->execute([$from]);
            $sender = $stmt->fetch();

            if (!$sender) {
                throw new Exception("الحساب المرسل غير موجود");
            }
            
            if ($sender['balance'] < $amount) {
                throw new Exception("الرصيد غير كافي");
            }

            // Get receiver
            $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE id=? FOR UPDATE");
            $stmt->execute([$to]);
            $receiver = $stmt->fetch();

            if (!$receiver) {
                throw new Exception("الحساب المستلم غير موجود");
            }

            // Deduct from sender
            $stmt = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE id = ?");
            $stmt->execute([$amount, $from]);

            // Add to receiver
            $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$amount, $to]);

            // Insert transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, amount) VALUES (?,?,?)");
            $stmt->execute([$from, $to, $amount]);

            $pdo->commit();
            $message = "✅ تم التحويل بنجاح!";
            $message_type = "success";
            
            // Clear form
            $_POST['amount'] = "";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = "❌ فشل التحويل: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

// ================== FETCH ACCOUNTS ==================
$accounts = $pdo->query("SELECT * FROM accounts ORDER BY name")->fetchAll();
$transactions = $pdo->query("SELECT 
    t.*, 
    s.name as sender_name,
    r.name as receiver_name
    FROM transactions t
    LEFT JOIN accounts s ON t.sender_id = s.id
    LEFT JOIN accounts r ON t.receiver_id = r.id
    ORDER BY t.id DESC LIMIT 10")->fetchAll();

// Get total balance
$total_balance = $pdo->query("SELECT SUM(balance) as total FROM accounts")->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏦 نظام التحويل المصرفي</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            font-size: 2.5rem;
            color: #667eea;
        }
        
        .logo h1 {
            font-size: 1.8rem;
            color: #333;
        }
        
        .stats {
            display: flex;
            gap: 20px;
        }
        
        .stat-box {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            text-align: center;
            min-width: 180px;
        }
        
        .stat-box h3 {
            font-size: 0.9rem;
            margin-bottom: 5px;
            opacity: 0.9;
        }
        
        .stat-box .number {
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            color: #444;
        }
        
        .card-title i {
            color: #667eea;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        select, input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        select:focus, input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 18px 35px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .message {
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
            font-weight: bold;
            animation: slideIn 0.5s ease;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .tables-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        thead {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        
        th {
            padding: 20px;
            text-align: right;
            font-weight: 600;
        }
        
        tbody tr {
            transition: all 0.3s;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tbody tr:hover {
            background-color: #e9ecef;
            transform: scale(1.01);
        }
        
        td {
            padding: 18px 20px;
            border-bottom: 1px solid #eee;
        }
        
        .amount {
            font-weight: bold;
            color: #28a745;
        }
        
        .negative {
            color: #dc3545;
        }
        
        .account-badge {
            background: #e9ecef;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .transaction-type {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .sent {
            background: #ffeaea;
            color: #dc3545;
        }
        
        .received {
            background: #eaffea;
            color: #28a745;
        }
        
        footer {
            text-align: center;
            color: white;
            padding: 20px;
            opacity: 0.8;
            margin-top: 30px;
        }
        
        @media (max-width: 1200px) {
            .main-content,
            .tables-grid {
                grid-template-columns: 1fr;
            }
            
            .stats {
                flex-wrap: wrap;
            }
        }
        
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stat-box {
                min-width: 140px;
            }
            
            th, td {
                padding: 12px 10px;
                font-size: 14px;
            }
        }
        
        .balance-display {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .balance-display h3 {
            margin-bottom: 10px;
            opacity: 0.9;
        }
        
        .balance-display .total {
            font-size: 2rem;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-university"></i>
                <h1>نظام التحويل المصرفي الذكي</h1>
            </div>
            
            <div class="stats">
                <div class="stat-box">
                    <h3>عدد الحسابات</h3>
                    <div class="number"><?php echo count($accounts); ?></div>
                </div>
                <div class="stat-box">
                    <h3>إجمالي الرصيد</h3>
                    <div class="number">$<?php echo number_format($total_balance, 2); ?></div>
                </div>
                <div class="stat-box">
                    <h3>آخر عملية</h3>
                    <div class="number"><?php echo count($transactions) > 0 ? '#' . $transactions[0]['id'] : '--'; ?></div>
                </div>
            </div>
        </header>
        
        <div class="balance-display">
            <h3><i class="fas fa-chart-line"></i> إجمالي الأموال في النظام</h3>
            <div class="total">$<?php echo number_format($total_balance, 2); ?></div>
        </div>
        
        <div class="main-content">
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-exchange-alt"></i>
                    تحويل أموال
                </h2>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="post" id="transferForm">
                    <div class="form-group">
                        <label for="from">
                            <i class="fas fa-user-minus"></i>
                            من الحساب
                        </label>
                        <select name="from" id="from" required>
                            <?php foreach($accounts as $a){ ?>
                                <option value="<?= $a['id'] ?>" 
                                    <?= (isset($_POST['from']) && $_POST['from'] == $a['id']) ? 'selected' : '' ?>>
                                    👤 <?= $a['name'] ?> - 💰 $<?= number_format($a['balance'], 2) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="to">
                            <i class="fas fa-user-plus"></i>
                            إلى الحساب
                        </label>
                        <select name="to" id="to" required>
                            <?php foreach($accounts as $a){ ?>
                                <option value="<?= $a['id'] ?>"
                                    <?= (isset($_POST['to']) && $_POST['to'] == $a['id']) ? 'selected' : '' ?>>
                                    👤 <?= $a['name'] ?> - 💰 $<?= number_format($a['balance'], 2) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="amount">
                            <i class="fas fa-money-bill-wave"></i>
                            المبلغ ($)
                        </label>
                        <input type="number" step="0.01" min="0.01" 
                               name="amount" id="amount" 
                               value="<?= $_POST['amount'] ?? '' ?>" 
                               placeholder="أدخل المبلغ..." 
                               required>
                    </div>
                    
                    <button type="submit" name="transfer" class="btn">
                        <i class="fas fa-paper-plane"></i>
                        إجراء التحويل
                    </button>
                </form>
            </div>
            
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-users"></i>
                    قائمة الحسابات
                </h2>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>الاسم</th>
                            <th>الرصيد</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($accounts as $a){ 
                            $status_color = $a['balance'] > 1000 ? '#28a745' : '#ffc107';
                            $status_text = $a['balance'] > 1000 ? 'جيد' : 'منخفض';
                        ?>
                        <tr>
                            <td><span class="account-badge">#<?= $a['id'] ?></span></td>
                            <td><strong><?= $a['name'] ?></strong></td>
                            <td class="amount">$<?= number_format($a['balance'], 2) ?></td>
                            <td>
                                <span style="color: <?= $status_color ?>">
                                    <i class="fas fa-circle"></i> <?= $status_text ?>
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="tables-grid">
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-history"></i>
                    آخر العمليات
                </h2>
                
                <table>
                    <thead>
                        <tr>
                            <th>الرقم</th>
                            <th>المرسل</th>
                            <th>المستلم</th>
                            <th>المبلغ</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transactions as $t){ ?>
                        <tr>
                            <td><span class="account-badge">#<?= $t['id'] ?></span></td>
                            <td>
                                <span class="transaction-type sent">
                                    <i class="fas fa-arrow-up"></i> <?= $t['sender_name'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="transaction-type received">
                                    <i class="fas fa-arrow-down"></i> <?= $t['receiver_name'] ?>
                                </span>
                            </td>
                            <td class="amount">$<?= number_format($t['amount'], 2) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($t['created_at'])) ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <div class="card">
                <h2 class="card-title">
                    <i class="fas fa-chart-pie"></i>
                    إحصائيات سريعة
                </h2>
                
                <div style="padding: 20px;">
                    <?php
                    $total_transfers = count($transactions);
                    $total_amount = array_sum(array_column($transactions, 'amount'));
                    $avg_transfer = $total_transfers > 0 ? $total_amount / $total_transfers : 0;
                    ?>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div style="background: #e3f2fd; padding: 15px; border-radius: 10px; text-align: center;">
                            <h4 style="color: #1976d2; margin-bottom: 5px;">
                                <i class="fas fa-exchange-alt"></i>
                                إجمالي التحويلات
                            </h4>
                            <div style="font-size: 1.8rem; font-weight: bold; color: #1976d2;">
                                <?= $total_transfers ?>
                            </div>
                        </div>
                        
                        <div style="background: #e8f5e9; padding: 15px; border-radius: 10px; text-align: center;">
                            <h4 style="color: #388e3c; margin-bottom: 5px;">
                                <i class="fas fa-dollar-sign"></i>
                                إجمالي المبالغ
                            </h4>
                            <div style="font-size: 1.8rem; font-weight: bold; color: #388e3c;">
                                $<?= number_format($total_amount, 2) ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="background: #fff3e0; padding: 15px; border-radius: 10px; text-align: center;">
                        <h4 style="color: #f57c00; margin-bottom: 5px;">
                            <i class="fas fa-calculator"></i>
                            متوسط التحويل
                        </h4>
                        <div style="font-size: 1.8rem; font-weight: bold; color: #f57c00;">
                            $<?= number_format($avg_transfer, 2) ?>
                        </div>
                    </div>
                    
                    <div style="margin-top: 25px; padding: 15px; background: #f5f5f5; border-radius: 10px;">
                        <h4 style="color: #666; margin-bottom: 10px;">
                            <i class="fas fa-info-circle"></i>
                            معلومات النظام
                        </h4>
                        <p style="color: #777; font-size: 0.9rem; line-height: 1.6;">
                            نظام التحويل المصرفي الآمن يمكنك من تحويل الأموال بين الحسابات 
                            بكل سهولة وأمان. جميع العمليات مسجلة ومراقبة.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <footer>
            <p>
                <i class="fas fa-code"></i>
                تم التطوير بلغة PHP | 
                <i class="far fa-clock"></i>
                <?php echo date('Y-m-d H:i:s'); ?>
            </p>
        </footer>
    </div>
    
    <script>
        // التحقق قبل الإرسال
        document.getElementById('transferForm').addEventListener('submit', function(e) {
            const from = document.getElementById('from').value;
            const to = document.getElementById('to').value;
            const amount = document.getElementById('amount').value;
            
            if (from === to) {
                alert('⚠️ لا يمكن التحويل لنفس الحساب!');
                e.preventDefault();
                return false;
            }
            
            if (parseFloat(amount) <= 0) {
                alert('❌ الرجاء إدخال مبلغ صحيح!');
                e.preventDefault();
                return false;
            }
            
            if (!confirm(هل أنت متأكد من تحويل $${amount}؟)) {
                e.preventDefault();
                return false;
            }
            
            return true;
        });
        
        // تحديث الساعة
        function updateClock() {
            const now = new Date();
            const dateStr = now.toLocaleString('ar-SA', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.querySelector('footer p').innerHTML = 
                `<i class="fas fa-code"></i> تم التطوير بلغة PHP | ` +
                <i class="far fa-clock"></i> ${dateStr};
        }
        
        setInterval(updateClock, 1000);
    </script>
</body>
</html>

