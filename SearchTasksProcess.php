<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `tasks` 
INNER JOIN  `sub_unit` ON `tasks`.`sub_unit_SubUnitid` = `sub_unit`.`SubUnitid`
INNER JOIN  `year` ON `tasks`.`year_Yearid` = `year`.`Yearid`";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `tasks`.`Name` LIKE '%" . $Search . "%' 
                OR `sub_unit`.`name` LIKE '%" . $Search . "%'";

    $Tasks_rs = Database::search($query);
    $Tasks_num = $Tasks_rs->num_rows;

    if ($Tasks_num > 0) {
        echo "<tbody id='tb'>";
        while ($TaskData = $Tasks_rs->fetch_assoc()) {
?>
            <tr>
                                            <td><?php echo $TaskData["Tid"]; ?></td>
                                            <td><?php echo $TaskData["Name"]; ?></td>
                                            <td><?php echo $TaskData["name"]; ?></td>
                                            <td><?php echo $TaskData["year"]; ?></td>
                                            <td><?php echo $TaskData["Date_pulish"]; ?></td>
                                            <td><?php echo $TaskData["End Date"]; ?></td>
                                            <td onclick="Tstatus(<?php echo $TaskData['Tid']; ?>);">
                                                <?php
                                                if ($TaskData["status_Statusid"] == 1) {
                                                ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php
                                                } else if ($TaskData["status_Statusid"] == 2) {
                                                ?>
                                                    <span class="badge bg-danger">Inactive</span>
                                                <?php
                                                }
                                                ?>

                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-warning" onclick="window.location='editUser.php?Nicid=<?php echo $user_data['NIC']; ?>'">Edit</button>
                                            </td>
                                        </tr>
<?php
        }
        echo "</tbody>";
    } else {
        echo "<p class='text-danger fw-bold text-center'>No Search Result.</p>";
    }
}
?>