<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `user` INNER JOIN  `year` ON `user`.`year_Yearid` = `year`.`Yearid`";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `TNo` LIKE '%" . $Search . "%' 
                OR `F_Name` LIKE '%" . $Search . "%' 
                OR `L_Name` LIKE '%" . $Search . "%' 
                OR `NIC` LIKE '%" . $Search . "%'";

    $user_rs = Database::search($query);
    $user_num = $user_rs->num_rows;

    if ($user_num > 0) {
        echo "<ul class='list-group list-group-flush' id='tb'>";
        while ($user_data = $user_rs->fetch_assoc()) {
?>
            <li class="list-group-item d-flex justify-content-between align-items-center mb-2">
                <span><i class="bi bi-person-circle"></i> <?php echo $user_data["F_Name"] . " " . $user_data["L_Name"]; ?></span>
                <span class="badge bg-success rounded-pill"><?php echo $user_data["TNo"]; ?></span>
            </li>
<?php
        }
        echo "</ul>";
    } else {
        echo "<p class='text-danger fw-bold text-center'>No Search Result.</p>";
    }
}
?>