<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `add_user_tasks` 
INNER JOIN `user` ON `add_user_tasks`.`user_TNo` = `user`.`TNo` ";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `user`.`F_Name` LIKE '%" . $Search . "%' 
                OR `user`.`L_Name` LIKE '%" . $Search . "%'
                OR `user`.`TNo` LIKE '%" . $Search . "%'";

    $Tasks_rs = Database::search($query);
    $Tasks_num = $Tasks_rs->num_rows;

    if ($Tasks_num > 0) {
        // Group tasks by user
        $users = [];
        while ($TaskData = $Tasks_rs->fetch_assoc()) {
            $username = $TaskData["F_Name"] . " " . $TaskData["L_Name"];
            if (!isset($users[$username])) {
                $users[$username] = $TaskData["TNo"]; // store NIC once
            }
        }

        echo "<tbody id='tb'>";
        $i = 1;
        foreach ($users as $username => $tno) {
?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $username; ?></td>
                <td><?php echo $tno; ?></td>
                <td>
                    <button class='btn btn-sm btn-info' onclick="window.location='UserAddedTaskList.php?NUTid=<?php echo $tno; ?>'">Click Here To Check Question & Answers</button>
                </td>
            </tr>
<?php
            $i++;
        }
        echo "</tbody>";
    } else {
        echo "<p class='text-danger fw-bold text-center'>No Search Result.</p>";
    }
}
