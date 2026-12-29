<?php
$title="Students"; require "header.php";
if(isset($_GET['delete'])){$pdo->prepare("DELETE FROM students WHERE id=?")->execute([(int)$_GET['delete']]);header("Location: students.php");exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0); $data=[trim($_POST['admission_no']),trim($_POST['full_name']),$_POST['gender'],(int)$_POST['class_id'],trim($_POST['stream']), (int)$_POST['academic_year']];
 if($id){$pdo->prepare("UPDATE students SET admission_no=?,full_name=?,gender=?,class_id=?,stream=?,academic_year=? WHERE id=?")->execute([...$data,$id]);}
 else {$pdo->prepare("INSERT INTO students(admission_no,full_name,gender,class_id,stream,academic_year) VALUES(?,?,?,?,?,?)")->execute($data);}
 header("Location: students.php");exit;
}
$classes=$pdo->query("SELECT * FROM classes ORDER BY name")->fetchAll();
$edit=null;if(isset($_GET['edit'])){$s=$pdo->prepare("SELECT * FROM students WHERE id=?");$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
?>
<div class="card"><h2><?=$edit?'Edit':'Add'?> Student</h2><form method="post" class="formgrid">
<input type="hidden" name="id" value="<?=e($edit['id']??0)?>">
<input name="admission_no" placeholder="Admission No." value="<?=e($edit['admission_no']??'')?>" required>
<input name="full_name" placeholder="Full Name" value="<?=e($edit['full_name']??'')?>" required>
<select name="gender" required><option value="">Gender</option><option <?=($edit['gender']??'')==='Male'?'selected':''?>>Male</option><option <?=($edit['gender']??'')==='Female'?'selected':''?>>Female</option></select>
<select name="class_id" required><option value="">Class</option><?php foreach($classes as $c):?><option value="<?=$c['id']?>" <?=($edit['class_id']??'')==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select>
<input name="stream" placeholder="Stream e.g. A" value="<?=e($edit['stream']??'')?>">
<input type="number" name="academic_year" value="<?=e($edit['academic_year']??date('Y'))?>" required>
<button>Save Student</button></form></div>
<div class="card"><h2>Student List <small>(A–Z)</small></h2><input id="search" onkeyup="filterTable()" placeholder="Search student..."><div class="tablewrap"><table id="data"><tr><th>#</th><th>Admission</th><th>Name</th><th>Gender</th><th>Class</th><th>Year</th><th>Actions</th></tr>
<?php $rows=$pdo->query("SELECT s.*,c.name class_name FROM students s JOIN classes c ON c.id=s.class_id ORDER BY s.full_name ASC")->fetchAll();foreach($rows as $i=>$r):?><tr><td><?=$i+1?></td><td><?=e($r['admission_no'])?></td><td><?=e($r['full_name'])?></td><td><?=e($r['gender'])?></td><td><?=e($r['class_name'])?> <?=e($r['stream'])?></td><td><?=$r['academic_year']?></td><td><a class="btn small" href="?edit=<?=$r['id']?>">Edit</a> <a class="btn small dangerbtn" href="?delete=<?=$r['id']?>" onclick="return confirm('Delete student?')">Delete</a></td></tr><?php endforeach;?></table></div></div>
<script src="assets/app.js"></script><?php require "footer.php"; ?>
