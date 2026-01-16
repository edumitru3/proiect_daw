<?php
session_start();
require '../config/db.php';

/* acces permis doar pentru organizer + admin */
if (
    !isset($_SESSION['role']) ||
    !in_array($_SESSION['role'], ['organizer', 'admin'])
) {
    header("Location: ../auth/login.php");
    exit;
}

/* validare ID */
$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("ID invalid.");
}

/* preluare festival */
if ($_SESSION['role'] === 'admin') {
    $stmt = $pdo->prepare("SELECT * FROM festivals WHERE id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare(
        "SELECT * FROM festivals WHERE id = ? AND organizer_id = ?"
    );
    $stmt->execute([$id, $_SESSION['user_id']]);
}

$festival = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$festival) {
    die("Festival inexistent sau acces interzis.");
}

/* update festival*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* validari */
    $title       = trim($_POST['title']);
    $location    = trim($_POST['location']);
    $description = trim($_POST['description']);
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];

    if (!$title || !$location || !$start_date || !$end_date) {
        die("Câmpuri obligatorii lipsă.");
    }

    if ($_SESSION['role'] === 'admin') {

        $stmt = $pdo->prepare(
            "UPDATE festivals
             SET title = ?, location = ?, description = ?, start_date = ?, end_date = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $title,
            $location,
            $description,
            $start_date,
            $end_date,
            $id
        ]);

    } else {

        $stmt = $pdo->prepare(
            "UPDATE festivals
             SET title = ?, location = ?, description = ?, start_date = ?, end_date = ?
             WHERE id = ? AND organizer_id = ?"
        );

        $stmt->execute([
            $title,
            $location,
            $description,
            $start_date,
            $end_date,
            $id,
            $_SESSION['user_id']
        ]);
    }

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
    <title>Editare Festival</title>
    <link rel="stylesheet" href="/assets/style.css">

</head>
<body>

<h2>Editare Festival</h2>

<form method="POST">
    <label>Titlu</label><br>
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($festival['title']); ?>" required><br><br>

    <label>Locație</label><br>
    <input type="text" name="location"
           value="<?php echo htmlspecialchars($festival['location']); ?>" required><br><br>

    <label>Descriere</label><br>
    <textarea name="description"><?php echo htmlspecialchars($festival['description']); ?></textarea><br><br>

    <label>Data început</label><br>
    <input type="date" name="start_date"
           value="<?php echo $festival['start_date']; ?>" required><br><br>

    <label>Data sfârșit</label><br>
    <input type="date" name="end_date"
           value="<?php echo $festival['end_date']; ?>" required><br><br>

    <button type="submit">Salvează modificările</button>
</form>

<br>
<a href="<?php echo ($_SESSION['role'] === 'admin')
    ? '../admin/dashboard.php'
    : 'dashboard.php'; ?>">
    Înapoi
</a>

</body>
</html>
