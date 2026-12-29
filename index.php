<?php
$title="Dashboard"; require "header.php";
$students=$pdo->query("SELECT COUNT(*) c FROM students")->fetch()['c'];
$boys=$pdo->query("SELECT COUNT(*) c FROM students WHERE gender='Male'")->fetch()['c'];
$girls=$pdo->query("SELECT COUNT(*) c FROM students WHERE gender='Female'")->fetch()['c'];
$subjects=$pdo->query("SELECT COUNT(*) c FROM subjects")->fetch()['c'];
$exams=$pdo->query("SELECT COUNT(*) c FROM exams")->fetch()['c'];
?>
<div class="grid">
<div class="stat"><span>Students</span><b><?=$students?></b></div><div class="stat"><span>Boys</span><b><?=$boys?></b></div><div class="stat"><span>Girls</span><b><?=$girls?></b></div><div class="stat"><span>Subjects</span><b><?=$subjects?></b></div><div class="stat"><span>Exams</span><b><?=$exams?></b></div>
</div>
<div class="card"><h2>Quick Actions</h2><div class="actions"><a class="btn" href="students.php?add=1">+ Add Student</a><a class="btn" href="marks.php">Enter Marks</a><a class="btn" href="reports.php">Student Reports</a><a class="btn" href="top10.php">Top 10</a></div></div>
<?php require "footer.php"; ?>
