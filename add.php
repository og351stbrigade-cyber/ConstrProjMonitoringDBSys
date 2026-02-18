<?php
include_once("connections/connections.php");
$con = connection();

if(!isset($_SESSION)){
    session_start();
}
if(isset($_SESSION['Access']) && $_SESSION['Access'] == "administrator"){
    echo "<div class='message success'>Adding new project. . .</div>";
}else{
    echo header("Location: index.php");
}

if(isset($_POST['submit'])){

    $projname = $_POST['projectname'];
    $projlocation = $_POST['projlocation'];
    $constrdir = $_POST['constructiondirective'];
    $sourceoffund = $_POST['sourceoffund'];
    $projcost = $_POST['projectcost'];
    $bidamount = $_POST['bidamount'];
    $abc = $_POST['abc'];
    $residual = $_POST['residual'];
    $cm = $_POST['cm'];
    $cmu = $_POST['cmu'];
    $supplier = $_POST['supplier'];
    $noa = $_POST['noa'];
    $ntp = $_POST['ntp'];
    $duration = $_POST['duration'];
    $durationconstr = $_POST['durationconstr'];
    $dstarted = $_POST['datestarted'];
    $etoc = $_POST['etoc'];
    $etocconstr = $_POST['etocconstr'];
    $dcompleted = $_POST['datecompleted'];
    $percaccomp = $_POST['percentaccomp'];
    $percaccompconstr = $_POST['percaccompconstr'];
    $prevaccompdel = $_POST['prevaccompdel'];
    $prevaccompconstr = $_POST['prevaccompconstr'];
    $slippage = $_POST['slippage'];
    $battremarks = $_POST['battremarks'];
    $brigremarks = $_POST['brigremarks'];
    $rcte = $_POST['rcte'];
    $rvo = $_POST['rvo'];
    $rbillingreq = $_POST['rbillingreq'];
    $rcurrentstat = $_POST['rcurrentstat'];
    $rwarnletter = $_POST['rwarnletter'];
    $status = $_POST['status'];
    $projtype = $_POST['projecttype'];
    $projofficer = $_POST['projectofficer'];
    $projnco1 = $_POST['projectnco1'];
    $projnco2 = $_POST['projectnco2'];
    $poonoff = $_POST['poonoff'];
    $nprimonoff = $_POST['nprimonoff'];
    $nseconoff = $_POST['nseconoff'];

    $sql = "INSERT INTO `projects`(`Project_Name`, `Project_Location`, `Construction_Directive`, `Source_of_Fund`,
     `Project_Cost`, `Bid_Amount`, `ABC`, `Residual`, `CM`, `CMU`, `Supplier_Contractor`, `NOA`, `NTP`, `Duration`, `Duration_Constr`,
     `Date_Started`, `ETOC`, `ETOC_Constr`, `Date_Completed`, `Percent_Accomplished`, `Percent_Accomp_Constr`, `Previous_Accomp_Delivery`, `Previous_Accomp_Constr`, `Slippage`,
     `Battalion_Remarks`, `Brigade_Remarks`, `R_CTE`, `R_VO`, `R_Billing_Request`, `R_Current_Status`, `R_Warning_Letter`, `Project_Status`, `Project_Type`, `Project_Officer`, 
     `Project_NCO_Primary`, `Project_NCO_Secondary`, `PO_On_Off`, `NPrim_OnOff`, `NSec_OnOff`) 
    VALUES ('$projname','$projlocation','$constrdir','$sourceoffund','$projcost','$bidamount','$abc',
    '$residual','$cm','$cmu','$supplier','$noa','$ntp','$duration','$durationconstr',
    '$dstarted','$etoc','$etocconstr','$dcompleted','$percaccomp','$percaccompconstr','$prevaccompdel','$prevaccompconstr','$slippage','$battremarks','$brigremarks',
    '$rcte','$rvo','$rbillingreq','$rcurrentstat','$rwarnletter','$status','$projtype','$projofficer','$projnco1','$projnco2', '$poonoff', '$nprimonoff', '$nseconoff')";
    $con->query($sql) or die ($con->error);

    echo header("location: index.php");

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
    <a href="index.php">Dashboard</a>
    <a href="index.php">Cancel</a>

    </div><br/>
<div class="form-container">
    <form action="" method="post">

        <label>Project Name:</label>
        <input type="text" name="projectname" id="projectname" required placeholder="Enter Project Name">
<br/><br/>
        <label>Location:</label>
        <input type="text" name="projlocation" id="projlocation" placeholder="Enter Project Location">
<br/><br/>
        <label>Construction Directive:</label>
        <input type="text" name="constructiondirective" id="constructiondirective" placeholder="Enter Construction Directive">
<br/><br/>
        <label>Source of Fund:</label>
        <input type="text" name="sourceoffund" id="sourceoffund" placeholder="Enter Source of Fund">
<br/><br/>
        <label>Project Cost:</label>
        <input type="text" name="projectcost" id="projectcost" placeholder="Enter Project Cost">
<br/><br/>
        <label>Bid Amount:</label>
        <input type="text" name="bidamount" id="bidamount" placeholder="Enter Bid Amount">
<br/><br/>
        <label>ABC:</label>
        <input type="text" name="abc" id="abc" placeholder="Enter ABC">
<br/><br/>
        <label>Residual:</label>
        <input type="text" name="residual" id="residual" placeholder="Enter Residual">
<br/><br/>
        <label>CM:</label>
        <input type="text" name="cm" id="cm" placeholder="Enter CM">
<br/><br/>
        <label>CMU:</label>
        <select name="cmu" id="cmu" placeholder="Select CMU">
            <option value=""></option>
            <option value="513ECB">513ECB</option>
            <option value="514ECB">514ECB</option>
            <option value="522ECB">522ECB</option>
            <option value="548ECB">548ECB</option>
            <option value="564ECB">564ECB</option>
            <option value="565ECB">565ECB</option>
            <option value="ESC">ESC</option>
        </select>
<br/><br/>
        <label>Supplier/Contractor:</label>
        <input type="text" name="supplier" id="supplier" placeholder="Enter Supplier">
<br/><br/>
        <label>NOA:</label>
        <input type="text" name="noa" id="noa" placeholder="Enter NOA">
<br/><br/>
        <label>NTP:</label>
        <input type="text" name="ntp" id="ntp" placeholder="Enter NTP">
<br/><br/>
        <label>Duration:</label>
        <input type="text" name="duration" id="duration" placeholder="Enter Duration">
<br/><br/>
        <label>Duration Construction:</label>
        <input type="text" name="durationconstr" id="durationconstr" placeholder="Enter Duration Construction">
<br/><br/>
        <label>Date Started:</label>
        <input type="text" name="datestarted" id="datestarted" placeholder="Enter Date Started">
<br/><br/>
        <label>ETOC:</label>
        <input type="text" name="etoc" id="etoc" placeholder="Enter ETOC">
<br/><br/>
        <label>ETOC Construction:</label>
        <input type="text" name="etocconstr" id="etocconstr" placeholder="Enter ETOC Construction">
<br/><br/>
        <label>Date Completed:</label>
        <input type="text" name="datecompleted" id="datecompleted" placeholder="Enter Date Completed">
<br/><br/>
        <label>Percent Accomplished Delivery:</label>
        <input type="text" name="percentaccomp" id="percentaccomp" placeholder="Enter % Accomplished">
<br/><br/>
        <label>Percent Accomplished Construction:</label>
        <input type="text" name="percaccompconstr" id="percaccompconstr" placeholder="Enter % Accomplished Constr">
<br/><br/>    
        <label>Accomplished Previous Delivery:</label>
        <input type="text" name="prevaccompdel" id="prevaccompdel" placeholder="Enter Previous % Accomplished Delivery">
<br/><br/>
        <label>Accomplished Previous Construction:</label>
        <input type="text" name="prevaccompconstr" id="prevaccompconstr" placeholder="Enter Previous % Accomplished Constr">
<br/><br/>  
        <label>Slippage:</label>
        <input type="text" name="slippage" id="slippage" placeholder="Enter Slippage">
<br/><br/>
        <label>Battalion Remarks:</label>
        <input type="text" name="battremarks" id="battremarks" placeholder="Enter Battalion Remarks">
<br/><br/>
        <label>Brigade Remarks:</label>
        <input type="text" name="brigremarks" id="brigremarks" placeholder="Enter Brigade Remarks">
<br/><br/>
        <label>CTE:</label>
        <input type="text" name="rcte" id="rcte" placeholder="Enter CTE">
<br/><br/>
        <label>VO:</label>
        <input type="text" name="rvo" id="rvo" placeholder="Enter VO">
<br/><br/>
        <label>Billing Request:</label>
        <input type="text" name="rbillingreq" id="rbillingreq" placeholder="Enter Billing Request">
<br/><br/>
        <label>Current Status:</label>
        <input type="text" name="rcurrentstat" id="rcurrentstat" placeholder="Enter Current Status">
<br/><br/>
        <label>Warning Letter:</label>
        <input type="text" name="rwarnletter" id="rwarnletter" placeholder="Enter Warning Letter">
<br/><br/>
        <label>Project Status:</label>
        <input type="text" name="status" id="status" required placeholder="Enter Project Status">
<br/><br/>
        <label>Mode of Implementation:</label>
        <select name="projecttype" id="projecttype" required placeholder="Enter Mode of Implementation">
            <option value=""></option>
            <option value="By Admin">By Admin</option>
            <option value="By Contract">By Contract</option>
        </select>
<br/><br/>
        <label>Project Officer:</label>
        <input type="text" name="projectofficer" id="projectofficer" placeholder="Enter Project Officer">
        <select name="poonoff" id="poonoff">
            <option value=""></option>
            <option value="On Site">On Site</option>
            <option value="Off Site">Off Site</option>
        </select>
<br/><br/>
        <label>Project NCO Primary:</label>
        <input type="text" name="projectnco1" id="projectnco1" placeholder="Enter Project NCO Primary">
        <select name="nprimonoff" id="nprimonoff">
            <option value=""></option>
            <option value="On Site">On Site</option>
            <option value="Off Site">Off Site</option>
        </select>
<br/><br/>
        <label>Project NCO Secondary:</label>
        <input type="text" name="projectnco2" id="projectnco2" placeholder="Enter Project NCO Secondary">
        <select name="nseconoff" id="nseconoff">
            <option value=""></option>
            <option value="On Site">On Site</option>
            <option value="Off Site">Off Site</option>
        </select>
<br/><br/>

        <input type="submit" name="submit" value="Submit">

    </form>
</div>
</body>
</html>