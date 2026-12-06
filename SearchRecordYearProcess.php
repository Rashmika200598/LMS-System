<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `year`";

if (empty($Search)) {
    echo "<p class='text-danger fw-bold text-center'>Please enter what you want to search.</p>";
} else {
    $query .= " WHERE `year` LIKE '%" . $Search . "%'";

    $year_rs = Database::search($query);
    $year_num = $year_rs->num_rows;

    if ($year_num > 0) {
        echo "<tbody id='tb'>";
        $i = 1;
        while ($yaerData = $year_rs->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $yaerData["year"]; ?></td>
                <td>
                    <button class='btn btn-sm btn-info' onclick="window.location='YearRecordList.php?Yid=<?php echo $yaerData['Yearid']; ?>'">Click Here To Mange Recorde</button>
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