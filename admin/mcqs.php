<?php
require '../config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message = "";

// Add new MCQ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = trim($_POST['question']);
    $opt1 = trim($_POST['opt1']);
    $opt2 = trim($_POST['opt2']);
    $opt3 = trim($_POST['opt3']);
    $opt4 = trim($_POST['opt4']);
    $answer = trim($_POST['answer']);
    $category = trim($_POST['category']);

    $stmt = $pdo->prepare("INSERT INTO mcqs (question,opt1,opt2,opt3,opt4,answer,category) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$question,$opt1,$opt2,$opt3,$opt4,$answer,$category]);

    $message = "✅ MCQ added successfully!";
}

// Delete MCQ
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM mcqs WHERE id = ?");
    $stmt->execute([$id]);
    $message = "🗑 MCQ deleted!";
}

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Fetch MCQs
$mcqs = $pdo->query("SELECT * FROM mcqs ORDER BY created_at DESC LIMIT 50")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manage MCQs - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <h1>Manage MCQs</h1>
  <p><a href="dashboard.php">⬅ Back to Dashboard</a></p>

  <?php if($message): ?><p style="color:green;"><?php echo $message; ?></p><?php endif; ?>

  <h2>Add New MCQ</h2>
  <form method="post">
    <label>Question:</label><br>
    <textarea name="question" rows="3" required></textarea><br><br>

    <label>Option 1:</label><br>
    <input type="text" name="opt1" required><br><br>

    <label>Option 2:</label><br>
    <input type="text" name="opt2" required><br><br>

    <label>Option 3:</label><br>
    <input type="text" name="opt3" required><br><br>

    <label>Option 4:</label><br>
    <input type="text" name="opt4" required><br><br>

    <label>Correct Answer:</label><br>
    <select name="answer" required>
      <option value="1">Option 1</option>
      <option value="2">Option 2</option>
      <option value="3">Option 3</option>
      <option value="4">Option 4</option>
    </select><br><br>

    <label>Category:</label><br>
    <select name="category" required>
      <?php foreach($categories as $c): ?>
        <option value="<?php echo $c['name']; ?>"><?php echo $c['name']; ?></option>
      <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Add MCQ</button>
  </form>

  <h2>Latest MCQs</h2>
  <table border="1" cellpadding="5" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Question</th>
      <th>Answer</th>
      <th>Category</th>
      <th>Action</th>
    </tr>
    <?php foreach($mcqs as $m): ?>
      <tr>
        <td><?php echo $m['id']; ?></td>
        <td><?php echo htmlspecialchars(substr($m['question'],0,50)); ?>...</td>
        <td>Option <?php echo $m['answer']; ?></td>
        <td><?php echo htmlspecialchars($m['category']); ?></td>
        <td>
          <a href="mcqs.php?delete=<?php echo $m['id']; ?>" onclick="return confirm('Delete this MCQ?');">🗑 Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
