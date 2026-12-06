<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `subject` INNER JOIN  `stream` ON `subject`.`stream_Sid` = `stream`.`Sid`";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `Name` LIKE '%" . $Search . "%' 
                OR `SName` LIKE '%" . $Search . "%'";

    $subject_rs = Database::search($query);
    $subject_num = $subject_rs->num_rows;

    if ($subject_num > 0) {
        echo "<tbody id='tb'>";
        while ($subject_data = $subject_rs->fetch_assoc()) {
?>
            <tr>
                <td class="ps-4 fw-bold opacity-75"><?php echo $subject_data["Subjectid"]; ?></td>
                <td><span class="fw-semibold"><?php echo $subject_data["Name"]; ?></span></td>
                <td><span class="badge bg-secondary-subtle text-secondary border border-secondary px-3"><?php echo $subject_data["SName"]; ?></span></td>
                <td class="text-end pe-4">
                    <button class="btn btn-sm btn-action btn-warning" onclick="window.location='editsubject.php?sid=<?php echo $subject_data['Subjectid']; ?>'">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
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