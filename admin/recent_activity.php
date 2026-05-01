<?php
include 'connect.php';

$sql = "SELECT * FROM recent_activity ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Recent Activity</title>
</head>
<body>

<h2>Recent Activity List</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>S.NO</th>
        <th>TITLE</th>
        <th>CATEGORY</th>
        <th>DATE</th>
        <th>AUTHOR</th>
        <th>STATUS</th>
    </tr>

    <?php
    $i = 1;
    while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['activity_date']; ?></td>
        <td><?php echo $row['author']; ?></td>
        <td>
<?php if($row['status'] == 1){ ?>
    <a href="change_status.php?id=<?php echo $row['id']; ?>&status=0"
       style="color:green; font-weight:bold;">
       SHOW
    </a>
<?php } else { ?>
    <a href="change_status.php?id=<?php echo $row['id']; ?>&status=1"
       style="color:red; font-weight:bold;">
       HIDE
    </a>
<?php } ?>
</td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
