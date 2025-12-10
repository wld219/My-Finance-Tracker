<?php
$rows = $pdo->query("SELECT DATE_FORMAT(created_at,'%Y-%m') AS ym, COUNT(*) AS c, COALESCE(SUM(amount),0) AS s FROM transactions GROUP BY ym ORDER BY ym DESC")->fetchAll();
?>
<h2>Reports</h2>
<table>
  <thead><tr><th>Month</th><th>Transactions</th><th>Total</th></tr></thead>
  <tbody>
    <?php foreach($rows as $r){
      echo '<tr>'
        .'<td>'.htmlspecialchars($r['ym'],ENT_QUOTES).'</td>'
        .'<td>'.(int)$r['c'].'</td>'
        .'<td>$'.number_format((float)$r['s'],2).'</td>'
        .'</tr>'; }
    ?>
  </tbody>
</table>
