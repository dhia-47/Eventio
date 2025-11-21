<?php
include "inc/db.php";
require "vendor/phpqrcode/qrlib.php";

$stmt = $conn->prepare("SELECT * FROM events ORDER BY date ASC");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="POST" enctype="multipart/form-data">
    <label>Événement
        <select name="event_id" required>
            <option value="">-- Sélectionner un événement --</option>
            <?php foreach($events as $event): ?>
                <option value="<?php echo $event['id']; ?>">
                    <?php echo htmlspecialchars($event['name'].' | '.$event['date'].' | '.$event['location']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Nom complet
        <input type="text" name="full_name" required>
    </label>

    <label>Email (facultatif)
        <input type="email" name="email">
    </label>

    <label>Photo (facultative)
        <input type="file" name="photo" accept="image/*">
    </label>

    <button type="submit">Ajouter le participant</button>
</form>

<?php
if($_POST){
    $event_id = $_POST['event_id'];
    $full_name = htmlspecialchars($_POST['full_name']);
    $email = !empty($_POST['email']) ? htmlspecialchars($_POST['email']) : null;

    $stmt = $conn->prepare("SELECT * FROM events WHERE id=:id");
    $stmt->execute([':id' => $event_id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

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
    $qr_data = "Name: $full_name\nEvent: ".$event['name']."\nDate: ".$event['date']."\nPass Code: $pass_code";
    QRcode::png($qr_data, $qr_file, QR_ECLEVEL_L, 4);

    $stmt = $conn->prepare("INSERT INTO participants(event_id, full_name, email, pass_code, photo_url, qr_code_url) 
                            VALUES(:event_id, :full_name, :email, :pass_code, :photo_url, :qr_code_url)");
    $stmt->execute([
        ':event_id' => $event_id,
        ':full_name' => $full_name,
        ':email' => $email,
        ':pass_code' => $pass_code,
        ':photo_url' => $photo_url,
        ':qr_code_url' => $qr_file
    ]);

    echo "<p>Participant ajouté avec succès ! Code du pass : <strong>$pass_code</strong></p>";
    echo "<p><a href='pass.php?code=$pass_code'>Voir le pass</a></p>";
}
?>
