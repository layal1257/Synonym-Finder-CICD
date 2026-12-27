<?php
require 'db.php';

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $word = trim($_POST["word"] ?? "");
    if ($word === "") {
    $result = "Please enter a valid word!";
} else {

  $stmt = $conn->prepare(
    "SELECT CASE
        WHEN word = ? THEN synonym
        ELSE word
     END AS synonym
     FROM synonyms
     WHERE word = ? OR synonym = ?"
);

$stmt->bind_param("sss", $word, $word, $word);
    $stmt->execute();

    $data = $stmt->get_result();

    if ($data->num_rows > 0) {
        $row = $data->fetch_assoc();
        $result = $row["synonym"];
    } else {
        $result = "Word not found!";
    }

    $stmt->close();}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Synonym Finder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Synonym Finder V2</h1>
        <p>Discover another word with the same meaning.</p>

        <form method="POST">
            <input type="text" name="word"
                   placeholder="Enter a word..."
                   required>

            <button type="submit">Search</button>
            <button type="button"
        onclick="window.location.href=window.location.pathname">
    Clear
</button>
        </form>
        <?php if ($result !== ""): ?>
    <div class="result">
        <h3>Search Result</h3>
        <p><?= htmlspecialchars($result) ?></p>
    </div>
<?php endif; ?>
    </div>

</body>
</html>