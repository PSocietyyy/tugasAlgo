<?php
// ============================================
// INTERFACE - Kontrak yang harus dipenuhi
// ============================================
interface PaymentInterface {
    public function processPayment(float $amount): array;
    public function getFee(float $amount): float;
}

// ============================================
// ABSTRACT CLASS - Template dasar
// ============================================
abstract class Payment implements PaymentInterface {
    public string $name;
    protected float $balance;
    
    public function __construct(string $name, float $balance) {
        $this->name = $name;
        $this->balance = $balance;
    }
    
    // Concrete method - sudah ada isinya
    public function getBalance(): float {
        return $this->balance;
    }
    
    // Abstract method - harus diisi child class
    abstract protected function validate(float $amount): bool;
    
    // Template method pattern
    public function processPayment(float $amount): array {
        if (!$this->validate($amount)) {
            return ['status' => 'error', 'message' => 'Validasi gagal'];
        }
        
        $fee = $this->getFee($amount);
        $total = $amount + $fee;
        
        if ($this->balance < $total) {
            return ['status' => 'error', 'message' => 'Saldo tidak cukup'];
        }
        
        $this->balance -= $total;
        return [
            'status' => 'success',
            'amount' => $amount,
            'fee' => $fee,
            'total' => $total,
            'balance' => $this->balance
        ];
    }
}

// ============================================
// CONCRETE CLASS - Implementasi BCA
// ============================================
class BCA extends Payment {
    protected function validate(float $amount): bool {
        return $amount >= 10000; // Min Rp 10.000
    }
    
    public function getFee(float $amount): float {
        return $amount * 0.005; // Fee 0.5%
    }
}

// ============================================
// CONCRETE CLASS - Implementasi Gopay
// ============================================
class Gopay extends Payment {
    protected function validate(float $amount): bool {
        return $amount <= 2000000; // Max Rp 2 juta
    }
    
    public function getFee(float $amount): float {
        return $amount * 0.01; // Fee 1%
    }
}

// Data
$payments = [
    'bca' => new BCA(name: 'BCA', balance: 5000000),
    'gopay' => new Gopay(name: 'Gopay', balance: 1000000)
];

// Proses jika ada submit
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = $payments[$_POST['method']];
    $result = $selected->processPayment(floatval($_POST['amount']));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simple Bank Payment</title>
</head>
<body style="margin:0; padding:20px; font-family:Arial; background:#f5f5f5;">

<div style="max-width:600px; margin:0 auto; background:white; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1);">
    
    <h1 style="text-align:center; color:#333;">💳 Bank Payment Demo</h1>
    <p style="text-align:center; color:#666; margin-bottom:30px;">OOP: Interface + Abstract + Concrete Class</p>
    
    <!-- Form -->
    <form method="POST" style="margin-bottom:30px;">
        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Pilih Bank:</label>
            <?php foreach($payments as $key => $p): ?>
            <label style="display:block; padding:10px; margin-bottom:8px; border:2px solid #ddd; border-radius:5px; cursor:pointer;">
                <input type="radio" name="method" value="<?= $key ?>" required>
                <strong><?php echo $p->name ?></strong> - Saldo: Rp <?= number_format($p->getBalance(), 0, ',', '.') ?>
            </label>
            <?php endforeach; ?>
        </div>
        
        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Jumlah:</label>
            <select name="amount" required style="width:100%; padding:10px; border:2px solid #ddd; border-radius:5px;">
                <option value="">-- Pilih --</option>
                <option value="50000">Rp 50.000</option>
                <option value="100000">Rp 100.000</option>
                <option value="500000">Rp 500.000</option>
                <option value="1000000">Rp 1.000.000</option>
            </select>
        </div>
        
        <button type="submit" style="width:100%; padding:12px; background:#4CAF50; color:white; border:none; border-radius:5px; font-size:16px; cursor:pointer;">
            Bayar Sekarang
        </button>
    </form>
    
    <!-- Result -->
    <?php if($result): ?>
    <div style="padding:20px; border-radius:5px; background:<?= $result['status']=='success' ? '#d4edda' : '#f8d7da' ?>; border:1px solid <?= $result['status']=='success' ? '#c3e6cb' : '#f5c6cb' ?>;">
        <?php if($result['status']=='success'): ?>
            <h3 style="margin:0 0 10px 0; color:#155724;">✓ Pembayaran Berhasil</h3>
            <p style="margin:5px 0;">Jumlah: Rp <?= number_format($result['amount'], 0, ',', '.') ?></p>
            <p style="margin:5px 0;">Fee: Rp <?= number_format($result['fee'], 0, ',', '.') ?></p>
            <p style="margin:5px 0;"><strong>Total: Rp <?= number_format($result['total'], 0, ',', '.') ?></strong></p>
            <p style="margin:5px 0;">Sisa Saldo: Rp <?= number_format($result['balance'], 0, ',', '.') ?></p>
        <?php else: ?>
            <h3 style="margin:0 0 10px 0; color:#721c24;">✗ Pembayaran Gagal</h3>
            <p style="margin:0;"><?= $result['message'] ?></p>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <!-- Info Konsep -->
    <div style="margin-top:30px; padding:15px; background:#f8f9fa; border-radius:5px; font-size:14px;">
        <strong>Konsep OOP:</strong><br>
        ✓ Interface: PaymentInterface<br>
        ✓ Abstract: Payment (template)<br>
        ✓ Concrete: BCA & Gopay (implementasi)<br>
        ✓ Polymorphism: processPayment()<br>
        ✓ Encapsulation: protected properties
    </div>
    
    <!-- Karakteristik -->
    <div style="margin-top:15px; display:grid; grid-template-columns:1fr 1fr; gap:10px; font-size:13px;">
        <div style="padding:10px; background:#E3F2FD; border-radius:5px;">
            <strong>BCA</strong><br>
            Min: Rp 10K | Fee: 0.5%
        </div>
        <div style="padding:10px; background:#E8F5E9; border-radius:5px;">
            <strong>Gopay</strong><br>
            Max: Rp 2jt | Fee: 1%
        </div>
    </div>
    
</div>

</body>
</html>