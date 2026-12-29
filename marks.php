<?php
$title="Enter Marks"; require "header.php";
$exams=$pdo->query("SELECT * FROM exams ORDER BY id DESC")->fetchAll(); $classes=$pdo->query("SELECT * FROM classes ORDER BY name")->fetchAll(); $subjects=$pdo->query("SELECT * FROM subjects ORDER BY name")->fetchAll();
$exam_id=(int)($_GET['exam_id']??($exams[0]['id']??0)); $class_id=(int)($_GET['class_id']??($classes[0]['id']??0));
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_marks'])){
 $exam_id=(int)$_POST['exam_id'];$class_id=(int)$_POST['class_id'];
 foreach($_POST['marks'] as $sid=>$vals){$student_id=(int)$sid;foreach($vals as $subid=>$mark){if($mark==='')continue;$m=max(0,min(100,(float)$mark));$q=$pdo->prepare("INSERT INTO marks(student_id,subject_id,exam_id,mark) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE mark=VALUES(mark)");$q->execute([$student_id,(int)$subid,$exam_id,$m]);}}
 $saved=true;
}
$students=[];if($class_id)$q=$pdo->prepare("SELECT * FROM students WHERE class_id=? ORDER BY full_name");$q->execute([$class_id]);$students=$q->fetchAll();
?>
<div class="card"><h2>Select Exam & Class</h2><form method="get" class="formgrid"><select name="exam_id"><?php foreach($exams as $e):?><option value="<?=$e['id']?>" <?=$exam_id==$e['id']?'selected':''?>><?=e($e['name'])?> - <?=$e['academic_year']?> <?=e($e['term'])?></option><?php endforeach;?></select><select name="class_id"><?php foreach($classes as $c):?><option value="<?=$c['id']?>" <?=$class_id==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select><button>Load</button></form></div>
<?php if(isset($saved)):?><div class="alert success">Marks saved successfully.</div><?php endif;?>
<div class="card"><h2>Marks Entry</h2><div class="tablewrap"><form method="post"><input type="hidden" name="exam_id" value="<?=$exam_id?>"><input type="hidden" name="class_id" value="<?=$class_id?>"><table class="marks"><tr><th>Student</th><?php foreach($subjects as $s):?><th><?=e($s['name'])?></th><?php endforeach;?></tr>
<?php foreach($students as $st):?><tr><td><b><?=e($st['full_name'])?></b><br><small><?=e($st['admission_no'])?></small></td><?php foreach($subjects as $sub):$qq=$pdo->prepare("SELECT mark FROM marks WHERE student_id=? AND subject_id=? AND exam_id=?");$qq->execute([$st['id'],$sub['id'],$exam_id]);$v=$qq->fetchColumn();?><td><input class="markinput" type="number" min="0" max="100" step="0.01" name="marks[<?=$st['id']?>][<?=$sub['id']?>]" value="<?=e($v??'')?>"></td><?php endforeach;?></tr><?php endforeach;?></table><button name="save_marks">Save All Marks</button></form></div></div>
<?php require "footer.php"; ?>
