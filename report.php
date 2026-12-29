<?php
require "config.php"; require_login();
$sid=(int)($_GET['student_id']??0);$eid=(int)($_GET['exam_id']??0);
$q=$pdo->prepare("SELECT s.*,c.name class_name FROM students s JOIN classes c ON c.id=s.class_id WHERE s.id=?");$q->execute([$sid]);$s=$q->fetch();if(!$s)die('Student not found');
$q=$pdo->prepare("SELECT * FROM exams WHERE id=?");$q->execute([$eid]);$exam=$q->fetch();if(!$exam)die('Exam not found');
$q=$pdo->prepare("SELECT sub.name,m.mark FROM subjects sub LEFT JOIN marks m ON m.subject_id=sub.id AND m.student_id=? AND m.exam_id=? ORDER BY sub.name");$q->execute([$sid,$eid]);$marks=$q->fetchAll();
$total=0;$count=0;foreach($marks as $m){if($m['mark']!==null){$total+=(float)$m['mark'];$count++;}}$avg=$count?$total/$count:0;
$q=$pdo->prepare("SELECT s.id,COALESCE(SUM(m.mark),0) total FROM students s LEFT JOIN marks m ON m.student_id=s.id AND m.exam_id=? WHERE s.class_id=? GROUP BY s.id ORDER BY total DESC");$q->execute([$eid,$s['class_id']]);$rank=1;$all=$q->fetchAll();foreach($all as $i=>$r){if($r['id']==$sid){$rank=$i+1;break;}}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Report - <?=e($s['full_name'])?></title><link rel="stylesheet" href="assets/style.css"></head><body class="reportbody">
<div class="report"><div class="schoolhead"><h1>ABC SECONDARY SCHOOL</h1><h3>STUDENT ACADEMIC REPORT</h3><p><?=e($exam['name'])?> — <?=e($exam['term'])?> — <?=$exam['academic_year']?></p></div>
<div class="studentinfo"><b>Name:</b> <?=e($s['full_name'])?> &nbsp; <b>Admission:</b> <?=e($s['admission_no'])?><br><b>Class:</b> <?=e($s['class_name'])?> <?=e($s['stream'])?> &nbsp; <b>Gender:</b> <?=e($s['gender'])?></div>
<table><tr><th>Subject</th><th>Marks</th><th>Grade</th><th>Remarks</th></tr><?php foreach($marks as $m):$mv=$m['mark']===null?0:(float)$m['mark'];?><tr><td><?=e($m['name'])?></td><td><?=number_format($mv,2)?></td><td><?=grade($mv)?></td><td><?=remark($mv)?></td></tr><?php endforeach;?></table>
<div class="summary"><div><b>Total</b><br><?=number_format($total,2)?> / <?=count($marks)*100?></div><div><b>Average</b><br><?=number_format($avg,2)?>%</div><div><b>Grade</b><br><?=grade($avg)?></div><div><b>Position</b><br><?=$rank?> / <?=count($all)?></div></div>
<div class="comment"><b>Class Teacher's Comment:</b><p><?= $avg>=75?'Excellent performance. Keep working hard.':($avg>=60?'Very good performance. Continue improving.':($avg>=45?'Good effort. More practice is needed.':'Needs serious improvement and close support.') ?></p></div>
<div class="signatures"><span>Parent/Guardian: __________________</span><span>Class Teacher: __________________</span><span>Head Teacher: __________________</span></div>
<button class="printbtn" onclick="window.print()">🖨 Print / Save as PDF</button></div></body></html>
