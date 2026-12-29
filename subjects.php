<?php
$title="Subjects"; require "header.php";
if(isset($_GET['delete'])){$pdo->prepare("DELETE FROM subjects WHERE id=?")->execute([(int)$_GET['delete']]);header("Location: subjects.php");exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){$n=trim($_POST['name']);if($n)$pdo->prepare("INSERT INTO subjects(name) VALUES(?)")->execute([$n]);header("Location: subjects.php");exit;}
$rows=$pdo->query("SELECT * FROM subjects ORDER BY name")->fetchAll();?>
<div class="card"><h2>Add Subject</h2><form method="post" class="inlineform"><input name="name" placeholder="Subject name" required><button>Add</button></form></div>
<div class="card"><h2>Subjects (<?=count($rows)?>)</h2><table><tr><th>#</th><th>Subject</th><th>Action</th></tr><?php foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=e($r['name'])?></td><td><a class="btn small dangerbtn" href="?delete=<?=$r['id']?>" onclick="return confirm('Delete subject?')">Delete</a></td></tr><?php endforeach;?></table></div>
<?php require "footer.php"; ?>
