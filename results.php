<?php
$title="Results"; require "header.php";
$exams=$pdo->query("SELECT * FROM exams ORDER BY id DESC")->fetchAll();$classes=$pdo->query("SELECT * FROM classes ORDER BY name")->fetchAll();
$exam_id=(int)($_GET['exam_id']??($exams[0]['id']??0));$class_id=(int)($_GET['class_id']??($classes[0]['id']??0));
$st=$pdo->prepare("SELECT s.*,c.name class_name FROM students s JOIN classes c ON c.id=s.class_id WHERE s.class_id=? ORDER BY s.full_name");$st->execute([$class_id]);$students=$st->fetchAll();
function student_total($pdo,$sid,$eid){$q=$pdo->prepare("SELECT COALESCE(SUM(mark),0) total,COALESCE(AVG(mark),0) avg FROM marks WHERE student_id=? AND exam_id=?");$q->execute([$sid,$eid]);return $q->fetch();}
$data=[];foreach($students as $s){$x=student_total($pdo,$s['id'],$exam_id);$data[]=[$s,$x['total'],$x['avg']];}usort($data,fn($a,$b)=>$b[1]<=>$a[1]);
?>
<div class="card"><h2>Class Results</h2><form method="get" class="formgrid"><select name="exam_id"><?php foreach($exams as $e):?><option value="<?=$e['id']?>" <?=$exam_id==$e['id']?'selected':''?>><?=e($e['name'])?></option><?php endforeach;?></select><select name="class_id"><?php foreach($classes as $c):?><option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select><button>Show</button></form></div>
<div class="card"><h2>Ranking</h2><div class="tablewrap"><table><tr><th>Pos</th><th>Student</th><th>Gender</th><th>Total</th><th>Average</th><th>Grade</th><th>Report</th></tr><?php $pos=0;$last=-1;foreach($data as $i=>$r){if($r[1]!=$last)$pos=$i+1;$last=$r[1];?><tr><td><?=$pos?></td><td><?=e($r[0]['full_name'])?></td><td><?=e($r[0]['gender'])?></td><td><?=number_format($r[1],2)?></td><td><?=number_format($r[2],2)?>%</td><td><?=grade($r[2])?></td><td><a class="btn small" href="report.php?student_id=<?=$r[0]['id']?>&exam_id=<?=$exam_id?>">View</a></td></tr><?php }?></table></div></div>
<?php require "footer.php"; ?>
