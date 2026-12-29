<?php
$title="Exams"; require "header.php";
if($_SERVER['REQUEST_METHOD']==='POST'){$pdo->prepare("INSERT INTO exams(name,academic_year,term) VALUES(?,?,?)")->execute([trim($_POST['name']),(int)$_POST['academic_year'],trim($_POST['term'])]);header("Location: exams.php");exit;}
if(isset($_GET['delete'])){$pdo->prepare("DELETE FROM exams WHERE id=?")->execute([(int)$_GET['delete']]);header("Location: exams.php");exit;}
$rows=$pdo->query("SELECT * FROM exams ORDER BY academic_year DESC,id DESC")->fetchAll();?>
<div class="card"><h2>Create Examination</h2><form method="post" class="formgrid"><input name="name" placeholder="Exam name" required><input name="academic_year" type="number" value="<?=date('Y')?>" required><input name="term" placeholder="Term 1 / Midterm / Annual" required><button>Create</button></form></div>
<div class="card"><h2>Examinations</h2><table><tr><th>Name</th><th>Year</th><th>Term</th><th>Action</th></tr><?php foreach($rows as $r):?><tr><td><?=e($r['name'])?></td><td><?=$r['academic_year']?></td><td><?=e($r['term'])?></td><td><a class="btn small dangerbtn" href="?delete=<?=$r['id']?>" onclick="return confirm('Delete exam and marks?')">Delete</a></td></tr><?php endforeach;?></table></div>
<?php require "footer.php"; ?>
