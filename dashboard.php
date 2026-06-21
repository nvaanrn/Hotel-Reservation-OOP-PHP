<?php
require_once __DIR__ . '/autoload.php';

use App\Controller\ReservationController;
use App\Model\Reservation;
use App\Model\Customer;

session_start();

if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$controller = new ReservationController();
$controller->loadFromFile();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $idx      = (int)$_POST['index'];
    $checkIn  = $_POST['checkin'];
    $checkOut = $_POST['checkout'];

    if ($checkIn >= $checkOut) {
        $alert = ['type' => 'danger', 'msg' => 'Tanggal check‑out harus setelah check‑in'];
    } else {
        $res = $controller->getReservations()[$idx];
        $res->getRoom()->reserve();

        $updated = new Reservation(
            $res->getCustomer(),
            $res->getRoom(),
            $checkIn,
            $checkOut,
            $res->getPaymentMethod()
        );
        $updated->setBuktiPembayaran($res->getBuktiPembayaran());
        $controller->updateReservation($idx, $updated);
        $controller->saveToFile();
        $alert = ['type' => 'success', 'msg' => 'Reservasi berhasil diperbarui'];
    }
}

if (isset($_GET['cancel'])) {
    $controller->cancelReservation((int)$_GET['cancel']);
    $controller->saveToFile();
    header('Location: dashboard.php');
    exit;
}

$reservations = $controller->getReservations();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6fa;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-header {
            background: #212529;
            color: #fff;
            font-weight: bold;
        }
        .badge-pending {
            background:#ffc107;
        }
        .badge-paid {
            background:#28a745;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4 fw-bold">Dashboard Admin</h1>

    <?php if (isset($alert)): ?>
        <div class="alert alert-<?= $alert['type'] ?>"><?= $alert['msg'] ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header">Daftar Reservasi Tamu</div>
        <div class="card-body p-0">
            <?php if (empty($reservations)): ?>
                <p class="p-3 text-muted">Belum ada reservasi.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Kamar</th>
                            <th>Check‑in</th>
                            <th>Check‑out</th>
                            <th>Total Tarif</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($reservations as $i => $r): ?>
                            <?php
                            $checkIn  = new DateTime($r->getCheckInDate());
                            $checkOut = new DateTime($r->getCheckOutDate());
                            $night    = $checkIn->diff($checkOut)->days;
                            $total    = $r->getRoom()->hitungTarif($night);
                            $paid     = $r->getBuktiPembayaran() ? true : false;
                            $booked   = !$r->getRoom()->isAvailable() ? true : false;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($r->getCustomer()->getName()) ?></td>
                                <td><?= htmlspecialchars($r->getCustomer()->getEmail()) ?></td>
                                <td><?= htmlspecialchars($r->getCustomer()->getPhone()) ?></td>
                                <td><?= $r->getRoom()->getRoomNumber() ?> (<?= $r->getRoom()->getType() ?>)</td>
                                <td>
                                    <form method="post" class="d-inline-flex gap-2 align-items-center">
                                        <input type="hidden" name="edit" value="1">
                                        <input type="hidden" name="index" value="<?= $i ?>">
                                        <input type="date" name="checkin" class="form-control form-control-sm" style="min-width:135px" value="<?= $r->getCheckInDate() ?>">
                                </td>
                                <td>
                                        <input type="date" name="checkout" class="form-control form-control-sm" style="min-width:135px" value="<?= $r->getCheckOutDate() ?>">
                                </td>
                                <td>Rp<?= number_format($total,0,',','.') ?></td>
                                <td>
                                    <?php if ($paid): ?>
                                        <span class="badge badge-paid">Lunas</span>
                                        <a href="bukti/<?= $r->getBuktiPembayaran() ?>" target="_blank" class="d-block small">Lihat</a>
                                    <?php else: ?>
                                        <span class="badge badge-pending">Menunggu</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <?php if (!$booked): ?>
                                        <button type="submit" class="btn btn-success btn-sm">Simpan</button>
                                    <?php endif; ?>
                                    </form>
                                    <a href="dashboard.php?cancel=<?= $i ?>" class="btn btn-danger btn-sm mt-1" onclick="return confirm('Batalkan reservasi ini?')">Cancel</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
