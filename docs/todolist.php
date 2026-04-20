 <?php include_once('config.php');

 

 if($catid>0){
   $res=gettodolist($catid);

 }
 else {
  exit;
 }
 while($row = mysqli_fetch_assoc($res)){
?>
  <li class="d-block">
  <div class="form-check w-100">
  <label class="form-check-label">
  <input class="checkbox" type="checkbox"><?php echo $row['task']?> <i class="input-helper rounded"></i>
  </label>
  <div class="d-flex mt-2">
  <div class="ps-4 text-small me-3"><?php echo $row['duedate']?></div>
<i class="mdi mdi-flag ms-2 flag-color"><?php echo $row['status']?></i>
</div>
</div>
</li>
<?php } ?>
