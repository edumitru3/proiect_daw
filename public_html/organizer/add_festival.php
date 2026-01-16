<?php
session_start();
require '../config/db.php';

/* acces permis */
if (
    !isset($_SESSION['role']) ||
    !in_array($_SESSION['role'], ['organizer', 'admin'])
) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['title']);
    $location    = trim($_POST['location']);
    $description = trim($_POST['description']);
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];

    if (!$title || !$location || !$start_date || !$end_date) {
        die("Câmpuri obligatorii lipsă.");
    }

    /* cine devine organizer-ul festivalului */
    if ($_SESSION['role'] === 'admin') {
        $organizer_id = $_POST['organizer_id'] ?? null;

        if (!$organizer_id || !is_numeric($organizer_id)) {
            die("Organizer invalid.");
        }
    } else {
        $organizer_id = $_SESSION['user_id'];
    }

    $stmt = $pdo->prepare(
        "INSERT INTO festivals
         (title, location, description, start_date, end_date, organizer_id)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $title,
        $location,
        $description,
        $start_date,
        $end_date,
        $organizer_id
    ]);

    /* redirect */
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă festival</title>
    <link rel="stylesheet" href="/assets/add_festival.css">

</head>
<body>

<div>
<h2>Adaugă festival</h2>

<form method="POST">
    <label>Titlu</label><br>
    <input type="text" name="title" required><br><br>

    <label>Locație</label><br>
    <input type="text" name="location" required><br><br>

    <label>Descriere</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Data început</label><br>
    <input type="date" name="start_date" required><br><br>

    <label>Data sfârșit</label><br>
    <input type="date" name="end_date" required><br><br>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <label>Organizer</label><br>
    <select name="organizer_id" required>
        <?php
        $stmt = $pdo->prepare(
            "SELECT id, email 
             FROM users 
             WHERE TRIM(LOWER(role)) = 'organizer'"
        );
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($users)) {
            echo "<option disabled>Niciun organizer găsit</option>";
        } else {
            foreach ($users as $u) {
                echo "<option value='{$u['id']}'>
                        {$u['email']}
                      </option>";
            }
        }
        ?>
    </select><br><br>
<?php endif; ?>


    <button type="submit">Salvează</button>
</form>

<br>
<a href="<?php echo ($_SESSION['role'] === 'admin')
    ? '../admin/dashboard.php'
    : 'dashboard.php'; ?>">
    Înapoi
</a>
</div>

</body>
</html>
