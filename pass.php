<?php
include "inc/db.php";
require "vendor/phpqrcode/qrlib.php";

$participant = null;

if(isset($_GET['code']) && !empty($_GET['code'])){
    $stmt = $conn->prepare("SELECT p.*, e.name as event_name, e.date as event_date, e.location as event_location 
                            FROM participants p 
                            JOIN events e ON p.event_id=e.id 
                            WHERE p.pass_code=:code");
    $stmt->execute([':code' => $_GET['code']]);
    $participant = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$participant){
        die("Pass introuvable. Vérifiez votre code.");
    }

} elseif($_SERVER['REQUEST_METHOD'] === 'POST'){

    $fullname = htmlspecialchars($_POST['fullname']);
    $role = htmlspecialchars($_POST['role']);
    $event_id = $_POST['event_id'];

    $stmt = $conn->prepare("SELECT * FROM events WHERE id=:id");
    $stmt->execute([':id' => $event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    $event_name = $event['name'];
    $event_date = $event['date'];
    $event_location = $event['location'];

    $photo_url = 'assets/qr/default.png';
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] === 0){
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $target_file = $target_dir . uniqid() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
        $photo_url = $target_file;
    }

    $pass_code = uniqid("PASS_");
    $qr_file = "assets/qr/".uniqid().".png";
    $qr_data = "Name: $fullname\nEvent: $event_name\nDate: $event_date\nPass Code: $pass_code";
    QRcode::png($qr_data, $qr_file, QR_ECLEVEL_L, 4);

    $stmt = $conn->prepare("INSERT INTO participants(full_name, role, pass_code, photo_url, qr_code_url, event_id) 
                            VALUES(:full_name, :role, :pass_code, :photo_url, :qr_code_url, :event_id)");
    $stmt->execute([
        ':full_name' => $fullname,
        ':role' => $role,
        ':pass_code' => $pass_code,
        ':photo_url' => $photo_url,
        ':qr_code_url' => $qr_file,
        ':event_id' => $event_id
    ]);

    $participant = [
        'full_name' => $fullname,
        'role' => $role,
        'photo_url' => $photo_url,
        'pass_code' => $pass_code,
        'qr_code_url' => $qr_file,
        'event_name' => $event_name,
        'event_date' => $event_date,
        'event_location' => $event_location
    ];

} else {
    die("Veuillez fournir un code de pass ou remplir le formulaire.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pass Généré</title>
<link rel="stylesheet" href="assets/style.css">
<style>
.pass-card { max-width:600px;margin:40px auto;padding:20px;border-radius:12px;background:linear-gradient(135deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02)); display:flex;gap:20px;align-items:center;}
.pass-photo { width:120px;height:120px;border-radius:12px;object-fit:cover;border:3px solid rgba(255,255,255,0.04);}
.pass-info { flex:1; }
.pass-title { font-size:20px;margin:0; }
.pass-meta { color:#9aa4b2;margin-top:6px; }
.role-participant { color:#6ee7b7; font-weight:bold; }
.role-vip { color:#facc15; font-weight:bold; }
.role-staff { color:#f87171; font-weight:bold; }
.download-btn { display:inline-block;margin-top:12px;padding:8px 12px;background:#6ee7b7;color:#0f1724;border-radius:6px;text-decoration:none;font-weight:bold; }
</style>
</head>
<body>
<div class="pass-card">
    <img src="<?php echo htmlspecialchars($participant['photo_url']); ?>" alt="Photo" class="pass-photo">
    <div class="pass-info">
        <h2 class="pass-title"><?php echo htmlspecialchars($participant['full_name']); ?></h2>
        <p class="pass-meta <?php echo 'role-' . htmlspecialchars($participant['role']); ?>">
            Rôle: <?php echo ucfirst(htmlspecialchars($participant['role'])); ?>
        </p>
        <p class="pass-meta">Événement: <?php echo htmlspecialchars($participant['event_name']); ?> | <?php echo htmlspecialchars($participant['event_location']); ?></p>
        <p class="pass-meta">Date: <?php echo htmlspecialchars($participant['event_date']); ?></p>
        <p class="pass-meta">Pass Code: <?php echo htmlspecialchars($participant['pass_code']); ?></p>
        <img src="<?php echo htmlspecialchars($participant['qr_code_url']); ?>" alt="QR Code" class="pass-photo">
        <br>
        <a href="<?php echo htmlspecialchars($participant['qr_code_url']); ?>" class="download-btn" download="QR_<?php echo htmlspecialchars($participant['pass_code']); ?>.png">Télécharger QR Code</a>
    </div>
</div>
</body>
</html>
