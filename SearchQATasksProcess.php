<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `tasks`";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `tasks`.`Name` LIKE '%" . $Search . "%'";

    $Tasks_rs = Database::search($query);
    $Tasks_num = $Tasks_rs->num_rows;

    if ($Tasks_num > 0) {
        echo "<tbody id='tbh'>";
        $i = 1;
        while ($TaskData = $Tasks_rs->fetch_assoc()) {
?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $TaskData["Name"]; ?></td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="window.location='Question&AnswersList.php?Tid=<?php echo $TaskData['Tid']; ?>'">Click Here To Check Question & Answers</button>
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
?>