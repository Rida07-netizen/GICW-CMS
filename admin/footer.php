<!-- Footer -->

<!-- Copyright -->
<div class="container-fluid dim-blue">
    <?php
    include "config.php";
    $sql = "SELECT * FROM settings";

    $result = mysqli_query($conn, $sql) or die("Query Failed.");
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>
            <span><?php echo $row['footerdesc']; ?></span>
    <?php
        }
    }
    ?>
</div>
</div>

<!-- /Footer -->
</body>

</html>