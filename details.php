<?php

if(!isset($_SESSION)){
    session_start();
}

if(isset($_SESSION['Access']) && $_SESSION['Access'] == "administrator"){
    echo "<div class='message success'>Viewing project details. . .</div><br/><br/>";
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
    <style>
        .justify-text {
            text-align: justify;
            text-justify: inter-word;
        }
        .details-table td {
            padding: 8px;
            vertical-align: top;
        }
        .details-table td:nth-child(2) {
            text-align: justify;
        }
        table ul {
            margin: 0;
            padding-left: 20px;
            list-style-position: inside;
        }
        table li {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <div class="button-container">
    <form action="delete.php" method="post"  onsubmit="return confirm('Are you sure you want to delete this project?');">
    <a href="index.php">Dashboard</a>
    <a href="edit.php?ID=<?php echo $row['Project_Number'];?>">Edit</a>

    </div></form>
<div class="wrapper">
    <h2>Status of Project <?php echo $row['Project_Type'];?> (<?php echo $row['Project_Status'];?>)</h2><br/>
    <input type="hidden" name="ID" value="<?php echo $row['Project_Number'];?>">
    <br/>

<!-- table by admin -->
 <?php if(isset($row['Project_Type']) && $row['Project_Type'] == "By Admin"){?>
    <table class="details-table">
        <tr><td>Project Name</td><td><?php echo $row['Project_Name'];?></td></tr>
        <tr><td>Location</td><td><?php echo $row['Project_Location'];?></td></tr>
        <tr><td>Contract Amount</td><td><?php echo $row['Bid_Amount'];?></td></tr>
        <tr><td>Date Started</td><td><?php echo $row['Date_Started'];?></td></tr>
        <tr><td>Duration</td><td><?php echo $row['Duration'];?></td></tr>
        <tr><td>ETOC</td><td><?php echo $row['ETOC'];?></td></tr>
    </table><br/><br/>

    <table>
    <thead><tr>
        <th rowspan = 2>Project Name</th>
        <th colspan = 2>Accomplishment</th>
        <th rowspan = 2>Duration</th>
        <th rowspan = 2>ETOC</th>
        <th rowspan = 2>Remarks</th>
        <th rowspan = 2>Action Taken</th></tr>

        <tr><th>Previous</th>
        <th>Present</th></tr>
    </thead>
    <tbody><tr>
        <td rowspan = 2><?php echo $row['Project_Name'];?></td>
        <td><?php echo $row['Previous_Accomp_Delivery'];?></td>
        <td><?php echo $row['Percent_Accomplished'];?></td>
        <td><?php echo $row['Duration'];?></td>
        <td><?php echo $row['ETOC'];?></td>
        <td  rowspan = 2><?php echo $row['Brigade_Remarks'];?></td>
        <td rowspan = 2></td>
    </tr>
    <tr>
        <td><?php echo $row['Previous_Accomp_Constr'];?></td>
        <td><?php echo $row['Percent_Accomp_Constr'];?></td>
        <td><?php echo $row['Duration_Constr'];?></td>
        <td><?php echo $row['ETOC_Constr'];?></td>
    </tr>
    <tr>
        <td>Project Officer</td>
        <td colspan = 5><?php echo $row['Project_Officer'];?></td>
        <td><?php echo $row['PO_On_Off'];?></td>
    </tr>
    <tr>
        <td>Project NCO (Primary)</td>
        <td colspan = 5><?php echo $row['Project_NCO_Primary'];?></td>
        <td><?php echo $row['NPrim_OnOff'];?></td>
    </tr>
    <tr>
        <td>Project NCO (Secondary)</td>
        <td colspan = 5><?php echo $row['Project_NCO_Secondary'];?></td>
        <td><?php echo $row['NSec_OnOff'];?></td>
    </tr>
</tbody>
    </table><br/><br/>
    <div class="button-container">
    <a href="moredetails.php?ID=<?php echo $row['Project_Number'];?>">View More Details</a>
    </div>
    </table><br/><br/>
<?php } else { ?>

<!-- table by contract -->
    <table class="details-table">
        <tr><td>Name of Project</td><td><?php echo $row['Project_Name'];?></td></tr>
        <tr><td>Location</td><td><?php echo $row['Project_Location'];?></td></tr>
        <tr><td>Contract Amount</td><td><?php echo $row['Bid_Amount'];?></td></tr>
        <tr><td>Date Started</td><td><?php echo $row['Date_Started'];?></td></tr>
        <tr><td>Duration</td><td><?php echo $row['Duration'];?></td></tr>
        <tr><td>CCD</td><td><?php echo $row['Date_Completed'];?></td></tr>
    </table><br/><br/>
    <table>
    <thead><tr>
        <th rowspan = 2>Project Name</th>
        <th colspan = 2>Accomplishment</th>
        <th rowspan = 2></th>
        <th rowspan = 2>Remarks</th>
        <th rowspan = 2>Action Taken</th></tr>
    
        <tr><th>Previous</th>
        <th>Present</th></tr>
    </thead>
    <tbody><tr>
        <td rowspan = 3><?php echo $row['Project_Name'];?></td>
        <td rowspan = 3><div class="justify-text"><?php echo $row['Previous_Accomp_Delivery'];?></div></td>
        <td rowspan = 3><div class="justify-text"><?php echo $row['Percent_Accomplished'];?></div></td>
        <td>SoW</td>
        <td><ul><?php foreach(array_filter(preg_split('/[\r\n]+/', $row['AT_CTS'])) as $item){ echo '<li>' . htmlspecialchars(trim($item)) . '</li>'; } ?></ul></td>
        <td><ul><?php foreach(array_filter(preg_split('/[\r\n]+/', $row['R_CTS'])) as $item){ echo '<li>' . htmlspecialchars(trim($item)) . '</li>'; } ?></ul></td>
    </tr>
        <tr>
        <td>ECT</td>
        <td><ul><?php foreach(array_filter(preg_split('/[\r\n]+/', $row['AT_CTE'])) as $item){ echo '<li>' . htmlspecialchars(trim($item)) . '</li>'; } ?></ul></td>
        <td><ul><?php foreach(array_filter(preg_split('/[\r\n]+/', $row['R_CTE'])) as $item){ echo '<li>' . htmlspecialchars(trim($item)) . '</li>'; } ?></ul></td>
    </tr>
    <tr>
        <td>VO</td>
        <td><ul><?php foreach(array_filter(preg_split('/[\r\n]+/', $row['AT_VO'])) as $item){ echo '<li>' . htmlspecialchars(trim($item)) . '</li>'; } ?></ul></td>
        <td><ul><?php foreach(array_filter(preg_split('/[\r\n]+/', $row['R_VO'])) as $item){ echo '<li>' . htmlspecialchars(trim($item)) . '</li>'; } ?></ul></td>
    </tr>

    <tr>
        <td>Project Officer</td>
        <td colspan = 4><?php echo nl2br(htmlspecialchars($row['Project_Officer'])); ?></td>
        <td><?php echo $row['PO_On_Off'];?></td>
    </tr>
    <tr>
        <td>Project NCO (Primary)</td>
        <td colspan = 4><?php echo $row['Project_NCO_Primary'];?></td>
        <td><?php echo $row['NPrim_OnOff'];?></td>
    </tr>
    <tr>
        <td>Project NCO (Secondary)</td>
        <td colspan = 4><?php echo $row['Project_NCO_Secondary'];?></td>
        <td><?php echo $row['NSec_OnOff'];?></td>
    </tr>
</tbody>
    </table><br/><br/>
    <div class="button-container">
    <a href="moredetails.php?ID=<?php echo $row['Project_Number'];?>">View More Details</a>
    </div>
<?php } ?>  

<?php
// show project images (if any)
if(!empty($row['Images'])){
    echo '<div class="project-images"><strong>Project Images</strong><div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; margin-top: 10px;">';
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
    echo '</div></div><br/><br/>';
}
?>

<?php
// show sub-projects (if any)
if(!empty($row['Sub_Projects'])){
    echo '<div class="subprojects"><strong>Sub-projects</strong><ul>';
    $subs = preg_split('/[\,\r\n]+/', $row['Sub_Projects']);
    foreach($subs as $sp){
        $sp = trim($sp);
        if($sp === '') continue;
        $res = $con->query("SELECT Project_Name FROM projects WHERE Project_Number = '" . $con->real_escape_string($sp) . "'");
        $name = 'Unknown';
        if($res && $res->num_rows){
            $r = $res->fetch_assoc();
            $name = htmlspecialchars($r['Project_Name']);
        }
        echo '<li><a href="details.php?ID=' . urlencode($sp) . '">' . htmlspecialchars($sp) . ' - ' . $name . '</a></li>';
    }
    echo '</ul></div>';
}
?>

</div>
</body>
</html>