<?php 
include_once('config.php');
$conn = connect();

$res = getcategories();

if(!$res){
    echo "Query failed: " . mysqli_error($conn);
    return;
}

while($row = mysqli_fetch_assoc($res)){
?>
    <a class="dropdown-item preview-item" href="index.php?id=<?= $row['id'];?>">
        <div class="preview-item-content flex-grow py-2">
            <p class="preview-subject ellipsis font-weight-medium text-dark">
                <?= htmlspecialchars($row["name"]) ?>
            </p>
            <p class="fw-light small-text mb-0">
                <?= htmlspecialchars($row["description"]) ?>
            </p>
        </div>
    </a>
<?php } ?>