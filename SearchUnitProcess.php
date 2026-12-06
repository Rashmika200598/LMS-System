<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `sub_unit` INNER JOIN `subject` ON `sub_unit`.`subject_Subjectid` = `subject`.`Subjectid`";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `sub_unit`.`name` LIKE '%" . $Search . "%' 
                OR `subject`.`Name` LIKE '%" . $Search . "%'";

    $subunit_rs = Database::search($query);
    $subunit_num = $subunit_rs->num_rows;

    if ($subunit_num > 0) {
        echo "<tbody id='tb'>";
        while ($subunit_data = $subunit_rs->fetch_assoc()) {
?>
            <tr>
                <td class="fw-bold text-muted"><?php echo $subunit_data["SubUnitid"]; ?></td>
                <td class="fw-semibold"><?php echo $subunit_data["name"]; ?></td>
                <td>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">
                        <i class="bi bi-bookmark-fill me-1 small"></i> <?php echo $subunit_data["Name"]; ?>
                    </span>
                </td>
                <td class="text-end">
                    <button class="btn btn-sm btn-action btn-warning" onclick="window.location='editsubunits.php?sid=<?php echo $subunit_data['SubUnitid']; ?>'">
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