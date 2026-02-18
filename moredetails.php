<?php

if(!isset($_SESSION)){
    session_start();
}

if(isset($_SESSION['Access']) && $_SESSION['Access'] == "administrator"){
    echo "<div class='message success'>Viewing project details. . .</div></div><br/><br/>";
}else{
    echo header("Location: index.php");
}
include_once("connections/connections.php");
    $con = connection();

    $id = isset($_GET['ID']) ? $con->real_escape_string($_GET['ID']) : '';
    if($id === '') die('Invalid project ID');

    $sql = "SELECT * FROM projects WHERE Project_Number = '$id'";
    $projects = $con->query($sql) or die ($con->error);
    $row = $projects->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Projects Database System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="button-container">
    <form action="delete.php" method="post"  onsubmit="return confirm('Are you sure you want to delete this project?');">
    <a href="index.php">Dashboard</a>
    <a href="edit.php?ID=<?php echo $row['Project_Number'];?>">Edit</a>

    </div></form>
<div class="wrapper">
    <h2>Project details: (<?php echo $row['Project_Type'];?>) (<?php echo $row['Project_Status'];?>)</h2><br/>
    <input type="hidden" name="ID" value="<?php echo $row['Project_Number'];?>">
    <br/>

    <table>
        <tr><td>Project Name</td><td><?php echo $row['Project_Name'];?></td></tr>
        <tr><td>Location</td><td><?php echo $row['Project_Location'];?></td></tr>
        <tr><td>Construction Directive</td><td><?php echo $row['Construction_Directive'];?></td></tr>
        <tr><td>Source of Fund</td><td><?php echo $row['Source_of_Fund'];?></td></tr>
        <tr><td>Project Cost</td><td><?php echo $row['Project_Cost'];?></td></tr>
        <tr><td>Contract Amount</td><td><?php echo $row['Bid_Amount'];?></td></tr>
        <tr><td>ABC</td><td><?php echo $row['ABC'];?></td></tr>
        <tr><td>Residual</td><td><?php echo $row['Residual'];?></td></tr>
        <tr><td>CM</td><td><?php echo $row['CM'];?></td></tr>
        <tr><td>CMU</td><td><?php echo $row['CMU'];?></td></tr>
        <tr><td>Supplier/Contractor</td><td><?php echo $row['Supplier_Contractor'];?></td></tr>
        <tr><td>NOA</td><td><?php echo $row['NOA'];?></td></tr>
        <tr><td>NTP</td><td><?php echo $row['NTP'];?></td></tr>
        <tr><td>Duration</td><td><?php echo $row['Duration'];?></td></tr>
        <tr><td>Duration of Construction</td><td><?php echo $row['Duration_Constr'];?></td></tr>
        <tr><td>Date Started</td><td><?php echo $row['Date_Started'];?></td></tr>
        <tr><td>ETOC</td><td><?php echo $row['ETOC'];?></td></tr>
        <tr><td>ETOC Construction</td><td><?php echo $row['ETOC_Constr'];?></td></tr>
        <tr><td>Date Completed</td><td><?php echo $row['Date_Completed'];?></td></tr>
        <tr><td>Percent_Accomplished</td><td><?php echo $row['Percent_Accomplished'];?></td></tr>
        <tr><td>Percent_Accomp_Constr</td><td><?php echo $row['Percent_Accomp_Constr'];?></td></tr>
        <tr><td>Previous_Accomp_Delivery</td><td><?php echo $row['Previous_Accomp_Delivery'];?></td></tr>
        <tr><td>Previous_Accomp_Constr</td><td><?php echo $row['Previous_Accomp_Constr'];?></td></tr>
        <tr><td>Slippage</td><td><?php echo $row['Slippage'];?></td></tr>
        <tr><td>Battalion Remarks</td><td><?php echo $row['Battalion_Remarks'];?></td></tr>
        <tr><td>Brigade Remarks</td><td><?php echo $row['Brigade_Remarks'];?></td></tr>
        <tr><td>Project Status</td><td><?php echo $row['Project_Status'];?></td></tr>
        <tr><td>Mode of Implementation</td><td><?php echo $row['Project_Type'];?></td></tr>
        <tr><td>CTS (Action Taken)</td><td><?php echo $row['AT_CTS'];?></td></tr>
        <tr><td>CTS (Status)</td><td><?php echo $row['R_CTS'];?></td></tr>
        <tr><td>CTE (Action Taken)</td><td><?php echo $row['AT_CTE'];?></td></tr>
        <tr><td>CTE (Status)</td><td><?php echo $row['R_CTE'];?></td></tr>
        <tr><td>VO (Action Taken)</td><td><?php echo $row['AT_VO'];?></td></tr>
        <tr><td>VO (Status)</td><td><?php echo $row['R_VO'];?></td></tr>
        <tr><td>Billing Request (Action Taken)</td><td><?php echo $row['AT_Billing_Request'];?></td></tr>
        <tr><td>Billing Request (Status)</td><td><?php echo $row['R_Billing_Request'];?></td></tr>
        <tr><td>Current Status (Action Taken)</td><td><?php echo $row ['AT_Current_Status'];?></td></tr>
        <tr><td>Current Status (Status)</td><td><?php echo $row['R_Current_Status'];?></td></tr>
        <tr><td>Warning Letter (Action Taken)</td><td><?php echo $row['AT_Warning_Letter'];?></td></tr>
        <tr><td>Warning Letter (Status)</td><td><?php echo $row['R_Warning_Letter'];?></td></tr>
        <tr><td>Project Officer</td><td><?php echo $row['Project_Officer'];?><?php echo $row['PO_On_Off'];?></td></tr>
        <tr><td>Project NCO (Primary)</td><td><?php echo $row['Project_NCO_Primary'];?><?php echo $row['NPrim_OnOff'];?></td></tr>
        <tr><td>Project NCO (Secondary)</td><td><?php echo $row['Project_NCO_Secondary'];?><?php echo $row['NSec_OnOff'];?></td></tr>
    </table><br/><br/>
    
    <?php
    // show project images (if any)
    if(!empty($row['Images'])){
        echo '<strong>Project Images</strong><div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; margin-top: 10px; margin-bottom: 20px;">';
        $images = preg_split('/[\,\r\n]+/', $row['Images']);
        foreach($images as $img){
            $img = trim($img);
            if($img === '') continue;
            $imgpath = 'images/' . $img;
            $fullpath = __DIR__ . '/' . $imgpath;
            if(file_exists($fullpath)){
                echo '<a href="' . htmlspecialchars($imgpath) . '" target="_blank"><img src="' . htmlspecialchars($imgpath) . '" alt="Project image" style="max-width: 100%; height: auto; border: 1px solid #ccc; cursor: pointer;"></a>';
            }
        }
        echo '</div>';
    }
    ?>
</div>
</body>
</html>