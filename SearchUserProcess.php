<?php
include "connection.php";

$Search = $_GET["search"];

$query = "SELECT * FROM `user` INNER JOIN  `year` ON `user`.`year_Yearid` = `year`.`Yearid`";

if (empty($Search)) {
    // Glassmorphism styled error message
    echo "<div class='p-4 text-center'><p class='text-danger fw-bold' style='letter-spacing:1px;'>Please enter what you want to search.</p></div>";
} else {
    $query .= " WHERE `TNo` LIKE '%" . $Search . "%' 
                OR `F_Name` LIKE '%" . $Search . "%' 
                OR `L_Name` LIKE '%" . $Search . "%' 
                OR `NIC` LIKE '%" . $Search . "%'";

    $user_rs = Database::search($query);
    $user_num = $user_rs->num_rows;

    if ($user_num > 0) {
        // No changes to logic, just applying Liquid Glass UI classes
        echo "<tbody id='tb'>";
        while ($user_data = $user_rs->fetch_assoc()) {
?>
            <tr style="transition: all 0.3s ease;">
                <td class="ps-4 fw-bold text-primary" style="cursor: pointer;">
                    #<?php echo $user_data["TNo"]; ?>
                </td>
                <td>
                    <div class="fw-bold" style="color: var(--text-main);"><?php echo $user_data["F_Name"] . " " . $user_data["L_Name"]; ?></div>
                    <small class="opacity-50" style="font-size: 0.75rem;"><?php echo $user_data["Joined_date"]; ?></small>
                </td>
                <td><code class="text-secondary" style="background: rgba(139, 92, 246, 0.1); padding: 2px 6px; border-radius: 4px;"><?php echo $user_data["NIC"]; ?></code></td>
                <td><span class="badge bg-secondary-subtle text-secondary border border-secondary" style="opacity: 0.8;"><?php echo $user_data["year"]; ?></span></td>
                <td><small><?php echo $user_data["email"]; ?></small></td>
                <td><?php echo $user_data["Mobile"]; ?></td>
                <td onclick="status(<?php echo $user_data['NIC']; ?>);" style="cursor: pointer;">
                    <?php if ($user_data["status_Statusid"] == 1) { ?>
                        <span class="badge bg-success-subtle text-success border border-success">Active</span>
                    <?php } else { ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger">Inactive</span>
                    <?php } ?>
                </td>               
               
                <td>
                    <button class="btn btn-sm btn-warning shadow-sm" style="border-radius: 8px; font-weight: 600;" onclick="window.location='editUser.php?Nicid=<?php echo $user_data['NIC']; ?>'">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>
                </td>
            </tr>
<?php
        }
        echo "</tbody>";
    } else {
        // Glassmorphism styled "No Result" message
        echo "<div class='p-4 text-center'><p class='text-warning fw-bold' style='letter-spacing:1px;'><i class='bi bi-exclamation-circle me-2'></i>No Search Result Found.</p></div>";
    }
}
?>