<?php
if(!isset($_SESSION)){
    session_start();
}
if(!isset($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if(isset($_SESSION['Access']) && $_SESSION['Access'] == "administrator"){
    echo "<div class='message success'>Editing project details. . .</div>";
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
// fetch other projects for sub-project selection
$other_projects = $con->query("SELECT Project_Number, Project_Name FROM projects WHERE Project_Number <> '" . $con->real_escape_string($id) . "'") or die($con->error);

if(isset($_POST['submit'])){
    // Validate CSRF token
    if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
        die('CSRF token validation failed');
    }

    $projname = $con->real_escape_string($_POST['projectname']);
    $projlocation = $con->real_escape_string($_POST['projlocation']);
    $constrdir = $con->real_escape_string($_POST['constructiondirective']);
    $sourceoffund = $con->real_escape_string($_POST['sourceoffund']);
    $projcost = $con->real_escape_string($_POST['projectcost']);
    $bidamount = $con->real_escape_string($_POST['bidamount']);
    $abc = $con->real_escape_string($_POST['abc']);
    $residual = $con->real_escape_string($_POST['residual']);
    $cm = $con->real_escape_string($_POST['cm']);
    $cmu = $con->real_escape_string($_POST['cmu']);
    $supplier = $con->real_escape_string($_POST['supplier']);
    $noa = $con->real_escape_string($_POST['noa']);
    $ntp = $con->real_escape_string($_POST['ntp']);
    $duration = $con->real_escape_string($_POST['duration']);
    $durationconstr = $con->real_escape_string($_POST['durationconstr']);
    $dstarted = $con->real_escape_string($_POST['dstarted']);
    $etoc = $con->real_escape_string($_POST['etoc']);
    $etocconstr = $con->real_escape_string($_POST['etocconstr']);
    $dcompleted = $con->real_escape_string($_POST['datecompleted']);
    $percaccomp = $con->real_escape_string($_POST['percentaccomp']);
    $percaccompconstr = $con->real_escape_string($_POST['percaccompconstr']);
    $prevaccompdel = $con->real_escape_string($_POST['prevaccompdel']);
    $prevaccompconstr = $con->real_escape_string($_POST['prevaccompconstr']);
    $slippage = $con->real_escape_string($_POST['slippage']);
    $battremarks = $con->real_escape_string($_POST['battremarks']);
    $brigremarks = $con->real_escape_string($_POST['brigremarks']);
    $rcts = $con->real_escape_string($_POST['rcts']);
    $rcte = $con->real_escape_string($_POST['rcte']);
    $rvo = $con->real_escape_string($_POST['rvo']);
    $rbillingreq = $con->real_escape_string($_POST['rbillingreq']);
    $rcurrentstat = $con->real_escape_string($_POST['rcurrentstat']);
    $rwarnletter = $con->real_escape_string($_POST['rwarnletter']);
    $status = $con->real_escape_string($_POST['status']);
    $projtype = $con->real_escape_string($_POST['projecttype']);
    $atcts = $con->real_escape_string($_POST['atcts']);
    $atcte = $con->real_escape_string($_POST['atcte']);
    $atvo = $con->real_escape_string($_POST['atvo']);
    $atbillingreq = $con->real_escape_string($_POST['atbillingreq']);
    $atcurrentstat = $con->real_escape_string($_POST['atcurrentstat']);
    $atwarnletter = $con->real_escape_string($_POST['atwarnletter']);
    $projofficer = $con->real_escape_string($_POST['projectofficer']);
    $projnco1 = $con->real_escape_string($_POST['projectnco1']);
    $projnco2 = $con->real_escape_string($_POST['projectnco2']);
    $poonoff = $con->real_escape_string($_POST['poonoff']);
    $nprimonoff = $con->real_escape_string($_POST['nprimonoff']);
    $nseconoff = $con->real_escape_string($_POST['nseconoff']);
    $subprojects_arr = isset($_POST['subprojects']) ? $_POST['subprojects'] : array();
    $subprojects = $con->real_escape_string(implode(',', array_map('trim', $subprojects_arr)));

    // Handle image uploads
    $uploaded_images = array();
    if(isset($_FILES['project_images']) && is_array($_FILES['project_images']['name'])){
        $upload_base = __DIR__ . '/images';
        if(!is_dir($upload_base)){
            mkdir($upload_base, 0755, true);
        }
        foreach($_FILES['project_images']['name'] as $i => $name){
            if($_FILES['project_images']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $tmp = $_FILES['project_images']['tmp_name'][$i];
            if(!is_uploaded_file($tmp)) continue;
            $check = @getimagesize($tmp);
            if($check === false) continue; // not an image
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $safe_projname = preg_replace('/[^A-Za-z0-9_\-]/', '_', $projname);
            $newname = $id . '_' . $safe_projname . '_' . time() . '.' . $ext;
            $target = $upload_base . '/' . $newname;
            if(move_uploaded_file($tmp, $target)){
                $uploaded_images[] = $newname;
            }
        }
    }


    $sql = "UPDATE projects SET 
    Supplier_Contractor = '$supplier', 
    Project_Name = '$projname', 
    Project_Location = '$projlocation', 
    Construction_Directive = '$constrdir', 
    Source_of_Fund = '$sourceoffund', 
    Project_Cost = '$projcost', 
    Bid_Amount = '$bidamount', 
    ABC = '$abc', 
    Residual = '$residual', 
    CM = '$cm', 
    CMU = '$cmu', 
    NOA = '$noa', 
    NTP = '$ntp', 
    Duration = '$duration', 
    Duration_Constr = '$durationconstr', 
    Date_Started = '$dstarted', 
    ETOC = '$etoc', 
    ETOC_Constr = '$etocconstr', 
    Date_Completed = '$dcompleted', 
    Percent_Accomplished = '$percaccomp', 
    Percent_Accomp_Constr = '$percaccompconstr', 
    Previous_Accomp_Delivery = '$prevaccompdel', 
    Previous_Accomp_Constr = '$prevaccompconstr', 
    Slippage = '$slippage', 
    Battalion_Remarks = '$battremarks', 
    Brigade_Remarks = '$brigremarks', 
    R_CTS = '$rcts',
    R_CTE = '$rcte', 
    R_VO = '$rvo', 
    R_Billing_Request = '$rbillingreq', 
    R_Current_Status = '$rcurrentstat', 
    R_Warning_Letter = '$rwarnletter', 
    Project_Status = '$status', 
    Project_Type = '$projtype', 
    AT_CTS = '$atcts', 
    AT_CTE = '$atcte', 
    AT_VO = '$atvo', 
    AT_Billing_Request = '$atbillingreq', 
    AT_Current_Status = '$atcurrentstat',
    AT_Warning_Letter = '$atwarnletter',
    Sub_Projects = '$subprojects',
    Project_Officer = '$projofficer',
    Project_NCO_Primary = '$projnco1',
    Project_NCO_Secondary = '$projnco2', 
    PO_On_Off = '$poonoff',
    NPrim_OnOff = '$nprimonoff',
    NSec_OnOff = '$nseconoff'
    WHERE Project_Number = '$id'";
    // ensure Sub_Projects and Images columns exist before updating
    $col_check = $con->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='projects' AND COLUMN_NAME IN ('Sub_Projects','Images')") or die($con->error);
    $existing_cols = array();
    while($c = $col_check->fetch_assoc()) $existing_cols[] = $c['COLUMN_NAME'];
    if(!in_array('Sub_Projects', $existing_cols)){
        $con->query("ALTER TABLE projects ADD COLUMN Sub_Projects TEXT") or die($con->error);
    }
    if(!in_array('Images', $existing_cols)){
        $con->query("ALTER TABLE projects ADD COLUMN Images TEXT") or die($con->error);
    }

    // merge uploaded images with existing images
    $existing_images = array();
    if(!empty($row['Images'])){
        $existing_images = array_filter(array_map('trim', preg_split('/[\,\r\n]+/', $row['Images'])));
    }
    $all_images = array_values(array_unique(array_merge($existing_images, $uploaded_images)));
    $images_db = $con->real_escape_string(implode(',', $all_images));

    // inject Images into SQL by replacing placeholder if present
    if(strpos($sql, "Sub_Projects") !== false){
        $sql = str_replace("Project_Officer = '$projofficer',", "Images = '$images_db',\n    Project_Officer = '$projofficer',", $sql);
    }

    $con->query($sql) or die ($con->error);
    echo header("location: details.php?ID=".$id);

}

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
    <form onsubmit="return confirm('Are you sure you want to delete this project?');" action="delete.php" method="post" >
    <a href="index.php">Dashboard</a>
    <a href="details.php?ID=<?php echo $row['Project_Number'];?>">Cancel</a>
    
    </div></form><br/>
    <input type="hidden" name="ID" value="<?php echo $row['Project_Number'];?>">
<div class="form-container">
    <form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

        <table>
        <tr><td>Name of Project</td><td><input type="text" name="projectname" id="projectname" value="<?php echo $row['Project_Name'];?>"></td></tr>
        <tr><td>Location</td><td><input type="text" name="projlocation" id="projlocation" value="<?php echo $row['Project_Location'];?>"></td></tr>
        <tr><td>Contract Amount</td><td><input type="text" name="bidamount" id="bidamount" value="<?php echo $row['Bid_Amount'];?>"></td></tr>
        <tr><td>Date Started</td><td><input type="text" name="dstarted" id="dstarted" value="<?php echo $row['Date_Started'];?>"></td></tr>
        <tr><td>Duration</td><td><input type="text" name="duration" id="duration" value="<?php echo $row['Duration'];?>"></td></tr>
        <tr><td>CCD</td><td><input type="text" name="datecompleted" id="datecompleted" value="<?php echo $row['Date_Completed'];?>"></td></tr>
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
        <td rowspan = 3><textarea name="prevaccompdel" id="prevaccompdel" rows="3"><?php echo $row['Previous_Accomp_Delivery'];?></textarea></td>
        <td rowspan = 3><textarea name="percentaccomp" id="percentaccomp" rows="3"><?php echo $row['Percent_Accomplished'];?></textarea></td>
        <td>SoW</td>
        <td><textarea name="atcts" id="atcts" rows="5"><?php echo $row['AT_CTS'];?></textarea></td>
        <td><textarea name="rcts" id="rcts" rows="5"><?php echo $row['R_CTS'];?></textarea></td>
    </tr>
        <tr>
        <td>ECT</td>
        <td><textarea name="atcte" id="atcte" rows="5"><?php echo $row['AT_CTE'];?></textarea></td>
        <td><textarea name="rcte" id="rcte" rows="5"><?php echo $row['R_CTE'];?></textarea></td>
    </tr>
    <tr>
        <td>VO</td>
        <td><textarea name="atvo" id="atvo" rows="5"><?php echo $row['AT_VO'];?></textarea></td>
        <td><textarea name="rvo" id="rvo" rows="5"><?php echo $row['R_VO'];?></textarea></td>
    </tr>
    <tr>
        <td>Project Officer</td>
        <td colspan = 4><textarea name="projectofficer" id="projectofficer" rows="3"><?php echo $row['Project_Officer'];?></textarea></td>
        <td><select name="poonoff" id="poonoff">
            <option value="On Site" <?php echo ($row['PO_On_Off'] == "On Site")? 'selected' : '';?> >On Site</option>
            <option value="Off Site" <?php echo ($row['PO_On_Off'] == "Off Site")? 'selected' : '';?> >Off Site</option>
        </select></td>
    </tr>
    <tr>
        <td>Project NCO (Primary)</td>
        <td colspan = 4><input type="text" name="projectnco1" id="projectnco1" value="<?php echo $row['Project_NCO_Primary'];?>"></td>
        <td><select name="nprimonoff" id="nprimonoff">
            <option value="On Site" <?php echo ($row['NPrim_OnOff'] == "On Site")? 'selected' : '';?> >On Site</option>
            <option value="Off Site" <?php echo ($row['NPrim_OnOff'] == "Off Site")? 'selected' : '';?> >Off Site</option>
        </select></td>
    </tr>
    <tr>
        <td>Project NCO (Secondary)</td>
        <td colspan = 4><input type="text" name="projectnco2" id="projectnco2" value="<?php echo $row['Project_NCO_Secondary'];?>"></td>
        <td><select name="nseconoff" id="nseconoff">
            <option value="On Site" <?php echo ($row['NSec_OnOff'] == "On Site")? 'selected' : '';?> >On Site</option>
            <option value="Off Site" <?php echo ($row['NSec_OnOff'] == "Off Site")? 'selected' : '';?> >Off Site</option>
        </select></td>
    </tr>
</tbody>
    </table><br/><br/>
        <label>Construction Directive:</label>
        <input type="text" name="constructiondirective" id="constructiondirective" value="<?php echo $row['Construction_Directive'];?>">
<br/><br/>
        <label>Source of Fund:</label>
        <input type="text" name="sourceoffund" id="sourceoffund" value="<?php echo $row['Source_of_Fund'];?>">
<br/><br/>
        <label>Project Cost:</label>
        <input type="text" name="projectcost" id="projectcost" value="<?php echo $row['Project_Cost'];?>">
<br/><br/>
        <label>ABC:</label>
        <input type="text" name="abc" id="abc" value="<?php echo $row['ABC'];?>">
<br/><br/>
        <label>Residual:</label>
        <input type="text" name="residual" id="residual" value="<?php echo $row['Residual'];?>">
<br/><br/>
        <label>CM:</label>
        <input type="text" name="cm" id="cm" value="<?php echo $row['CM'];?>">
<br/><br/>
        <label>CMU:</label>
        <select name="cmu" id="cmu">
            <option value="513ECB" <?php echo ($row['CMU'] == "513ECB")? 'selected' : '';?> >513ECB</option>
            <option value="514ECB" <?php echo ($row['CMU'] == "514ECB")? 'selected' : '';?> >514ECB</option>
            <option value="522ECB" <?php echo ($row['CMU'] == "522ECB")? 'selected' : '';?> >522ECB</option>
            <option value="548ECB" <?php echo ($row['CMU'] == "548ECB")? 'selected' : '';?> >548ECB</option>
            <option value="564ECB" <?php echo ($row['CMU'] == "564ECB")? 'selected' : '';?> >564ECB</option>
            <option value="565ECB" <?php echo ($row['CMU'] == "565ECB")? 'selected' : '';?> >565ECB</option>
            <option value="ESC" <?php echo ($row['CMU'] == "ESC")? 'selected' : '';?> >ESC</option>
        </select>
<br/><br/>
        <label>Supplier/Contractor:</label>
        <input type="text" name="supplier" id="supplier" value="<?php echo $row['Supplier_Contractor'];?>">
<br/><br/>
        <label>NOA:</label>
        <input type="text" name="noa" id="noa" value="<?php echo $row['NOA'];?>">
<br/><br/>
        <label>NTP:</label>
        <input type="text" name="ntp" id="ntp" value="<?php echo $row['NTP'];?>">
<br/><br/>
        <label>Duration Construction:</label>
        <input type="text" name="durationconstr" id="durationconstr" value="<?php echo $row['Duration_Constr'];?>">
<br/><br/>
        <label>ETOC:</label>
        <input type="text" name="etoc" id="etoc" value="<?php echo $row['ETOC'];?>">
<br/><br/>
        <label>ETOC Construction:</label>
        <input type="text" name="etocconstr" id="etocconstr" value="<?php echo $row['ETOC_Constr'];?>">
<br/><br/>
        <label>Percent Accomplished Construction:</label>
        <input type="text" name="percaccompconstr" id="percaccompconstr" value="<?php echo $row['Percent_Accomp_Constr'];?>">
<br/><br/>
        <label>Accomplished Previous Construction:</label>
        <input type="text" name="prevaccompconstr" id="prevaccompconstr" value="<?php echo $row['Previous_Accomp_Constr'];?>">
<br/><br/>      
        <label>Slippage:</label>
        <input type="text" name="slippage" id="slippage" value="<?php echo $row['Slippage'];?>">
<br/><br/>
        <label>Battalion Remarks:</label>
        <input type="text" name="battremarks" id="battremarks" value="<?php echo $row['Battalion_Remarks'];?>">
<br/><br/>
        <label>Brigade Remarks:</label>
        <input type="text" name="brigremarks" id="brigremarks" value="<?php echo $row['Brigade_Remarks'];?>">
<br/><br/>
        <label>Current Status:</label><br/>
        <textarea name="rcurrentstat" id="rcurrentstat" rows="5"><?php echo $row['R_Current_Status'];?></textarea>
<br/><br/>
        <label>AT Current Status:</label><br/>
        <textarea name="atcurrentstat" id="atcurrentstat" rows="5"><?php echo $row['AT_Current_Status'];?></textarea>
<br/><br/>
        <label>Project Status:</label>
        <input type="text" name="status" id="status" value="<?php echo $row['Project_Status'];?>">
<br/><br/>
        <label>Mode of Implementation:</label>
        <select name="projecttype" id="projecttype">
            <option value="By Admin" <?php echo ($row['Project_Type'] == "By Admin")? 'selected' : '';?> >By Admin</option>
            <option value="By Contract" <?php echo ($row['Project_Type'] == "By Contract")? 'selected' : '';?> >By Contract</option>
        </select>
<br/><br/>
        <label>Attach Sub-projects (select multiple with Ctrl/Cmd):</label>
        <select name="subprojects[]" id="subprojects" multiple size="6">
            <?php
                $selected = array();
                if(!empty($row['Sub_Projects'])){
                    $selected = array_map('trim', explode(',', $row['Sub_Projects']));
                }
                while($p = $other_projects->fetch_assoc()){
                    $val = $p['Project_Number'];
                    $name = $p['Project_Name'];
                    $sel = in_array($val, $selected) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($val) . '" ' . $sel . '>' . htmlspecialchars($val . ' - ' . $name) . '</option>';
                }
            ?>
        </select>
        <br/><br/>
        <label>Upload images (you may select multiple):</label>
        <input type="file" name="project_images[]" accept="image/*" multiple>
        <br/><br/>
        <input type="submit" name="submit" value="Update">

    </form>
</div>
</body>
</html>