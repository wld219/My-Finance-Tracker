<?php
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='add') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name!=='' && $email!=='' ) {
        $stmt = $pdo->prepare('INSERT INTO users (name,email) VALUES (:n,:e)');
        $stmt->execute([':n'=>$name, ':e'=>$email]);
        header('Location: /?page=users');
        exit;
    }
}
$rows = $pdo->query('SELECT id,name,email,created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<h2>Users</h2>
<form method="post">
  <input type="hidden" name="action" value="add">
  <input type="text" name="name" required placeholder="Name">
  <input type="email" name="email" required placeholder="Email">
  <button type="submit">Add</button>
</form>
<table>
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th></tr></thead>
  <tbody>
    <?php foreach($rows as $r){
      echo '<tr>'
        .'<td>'.(int)$r['id'].'</td>'
        .'<td>'.htmlspecialchars($r['name'],ENT_QUOTES).'</td>'
        .'<td>'.htmlspecialchars($r['email'],ENT_QUOTES).'</td>'
        .'<td>'.htmlspecialchars($r['created_at'],ENT_QUOTES).'</td>'
        .'</tr>'; }
    ?>
  </tbody>
</table>
