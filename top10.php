<?php
$title="Top 10 & Weakest 10"; require "header.php";
$exams=$pdo->query("SELECT * FROM exams ORDER BY id DESC")->fetchAll();$eid=(int)($_GET['exam_id']??($exams[0]['id']??0));
$q=$pdo->prepare("SELECT s.id,s.full_name,s.gender,c.name class_name,COALESCE(SUM(m.mark),0) total,COALESCE(AVG(m.mark),0) avg FROM students s JOIN classes c ON c.id=s.class_id LEFT JOIN marks m ON m.student_id=s.id AND m.exam_id=? GROUP BY s.id ORDER BY total DESC");$q->execute([$eid]);$rows=$q->fetchAll();$best=array_slice($rows,0,10);$weak=array_slice(array_reverse($rows),0,10);
?>
<div class="card"><form method="get"><select name="exam_id"><?php foreach($exams as $e):?><option value="<?=$e['id']?>" <?=$eid==$e['id']?'selected':''?>><?=e($e['name'])?></option><?php endforeach;?></select><button>Load</button></form></div>
<div class="twocol"><div class="card"><h2>🏆 Top 10 Best</h2><table><tr><th>#</th><th>Name</th><th>Class</th><th>Total</th><th>Avg</th></tr><?php foreach($best as $i=>$r):?><tr><td><?=$i+1?></td><td><?=e($r['full_name'])?></td><td><?=e($r['class_name'])?></td><td><?=$r['total']?></td><td><?=number_format($r['avg'],2)?>%</td></tr><?php endforeach;?></table></div>
<div class="card"><h2>⚠️ Weakest 10</h2><table><tr><th>#</th><th>Name</th><th>Class</th><th>Total</th><th>Avg</th></tr><?php foreach($weak as $i=>$r):?><tr><td><?=$i+1?></td><td><?=e($r['full_name'])?></td><td><?=e($r['class_name'])?></td><td><?=$r['total']?></td><td><?=number_format($r['avg'],2)?>%</td></tr><?php endforeach;?></table></div></div>
<?php require "footer.php"; ?>
