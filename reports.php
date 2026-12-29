<?php
$title="Student Reports"; require "header.php";
$q=trim($_GET['q']??'');$params=[];$sql="SELECT s.*,c.name class_name FROM students s JOIN classes c ON c.id=s.class_id";if($q){$sql.=" WHERE s.full_name LIKE ? OR s.admission_no LIKE ?";$params=["%$q%","%$q%"];} $sql.=" ORDER BY s.full_name";$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();$exams=$pdo->query("SELECT * FROM exams ORDER BY id DESC")->fetchAll();$eid=(int)($exams[0]['id']??0);?>
<div class="card"><h2>Find Student Report</h2><form class="inlineform"><input name="q" value="<?=e($q)?>" placeholder="Name or admission number"><button>Search</button></form></div>
<div class="card"><table><tr><th>Name</th><th>Admission</th><th>Class</th><th>Gender</th><th>Report</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['full_name'])?></td><td><?=e($r['admission_no'])?></td><td><?=e($r['class_name'])?></td><td><?=e($r['gender'])?></td><td><a class="btn small" href="report.php?student_id=<?=$r['id']?>&exam_id=<?=$eid?>">View / Print</a></td></tr><?php endforeach;?></table></div>
<?php require "footer.php"; ?>
