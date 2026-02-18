<?php
if(!isset($_SESSION)){
    session_start();
}

if(isset($_SESSION['UserLogin'])){
    echo "<div class='message success'>Welcome " .$_SESSION['UserLogin']. '</div>';
}else{
    echo "<div class='message info'>Limited Access: Log in first.</div>";
}

include_once("connections/connections.php");

    $con = connection();

    // CMU filter handling: read requested filter, build WHERE clause, and populate options
    $cmu_filter = '';
    if(isset($_GET['cmu']) && $_GET['cmu'] !== ''){
        $cmu_filter = trim($_GET['cmu']);
    }
    $cmu_filter_esc = $con->real_escape_string($cmu_filter);
    $where_clause = '';
    if($cmu_filter !== ''){
        $where_clause = " WHERE CMU = '" . $cmu_filter_esc . "'";
    }

    // populate CMU options from distinct, non-empty CMU values
    $cmu_options = array();
    $cmu_res = $con->query("SELECT DISTINCT TRIM(CMU) AS cmu FROM projects WHERE CMU IS NOT NULL AND TRIM(CMU) <> '' ORDER BY cmu") ;
    if($cmu_res){
        while($r = $cmu_res->fetch_assoc()){
            $cmu_options[] = $r['cmu'];
        }
    }

//get page number
if(isset($_GET['page_no']) && $_GET['page_no'] !== "") {
    $page_no = (int) $_GET['page_no'];
    if($page_no < 1) $page_no = 1;
} else {
    $page_no = 1;
}

//total rows or records to display
$total_records_per_page = 10;
//get the page offset for the LIMIT query (ensure integers)
$offset = ($page_no - 1) * $total_records_per_page;
//get previous page
$previous_page = $page_no - 1;
//get the next page
$next_page = $page_no + 1;
//get total count of records (use prepared statements)
if($cmu_filter === ''){
    $stmt = $con->prepare("SELECT COUNT(*) as total_records FROM projects");
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $stmt = $con->prepare("SELECT COUNT(*) as total_records FROM projects WHERE CMU = ?");
    $stmt->bind_param('s', $cmu_filter);
    $stmt->execute();
    $res = $stmt->get_result();
}
//total records
$records = $res->fetch_assoc();
//store total_records to a variable
$total_records = (int) $records['total_records'];
//get total pages
$total_no_of_pages = ceil($total_records / $total_records_per_page);
//query using prepared statements (include CMU filter when present)
if($cmu_filter === ''){
    $stmt = $con->prepare("SELECT * FROM projects LIMIT ?, ?");
    $stmt->bind_param('ii', $offset, $total_records_per_page);
} else {
    $stmt = $con->prepare("SELECT * FROM projects WHERE CMU = ? LIMIT ?, ?");
    $stmt->bind_param('sii', $cmu_filter, $offset, $total_records_per_page);
}
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Projects Monitoring Management DBSystem</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
    <h1>Construction Projects Monitoring DBSystem</h1>
    <br/>
    <br/>

<div class="search-container">
<form action="result.php" method="get">
    <button type="submit" class="search-button"><svg width="20" height="25" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
  <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
  <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2"/>
</svg></button>
    <input type="text" name="search" id="search" class="search-input" placeholder="Search projects...">
    <label for="cmu_filter" style="margin-right: 10px;">Filter by:</label>
    <select name="cmu" id="cmu_filter" style="padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
        <option value="">-- All CMUs --</option>
        <?php
            foreach($cmu_options as $cmu){
                $selected = ($cmu_filter === $cmu) ? ' selected' : '';
                echo '<option value="' . htmlspecialchars($cmu) . '"' . $selected . '>' . htmlspecialchars($cmu) . '</option>';
            }
        ?>
    </select>
</form>
</div>

<div class="button-container">
    <a href="add.php">Add New</a>
    <?php if(isset($_SESSION['UserLogin'])){ ?>
    <a href="logout.php">Log Out</a>
    <?php } else{ ?>
    <a href="login.php">Log In</a>
    <?php } ?><br/><br/><br/><br/>
</div>

    <table class="table">
        <thead>
        <tr>
            <th></th>
            <th>Project Number</th>
            <th>Project Name</th>
            <th>Construction Directive</th>
            <th>Project Cost</th>
            <th>CMU</th>
            <th>Supplier</th>
            <th>Project Status</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td width="30"><a href="details.php?ID=<?php echo $row['Project_Number'];?>"
            class="button-small">view</a></td>
            <td><?php echo $row['Project_Number']; ?></td>
            <td><?php echo $row['Project_Name']; ?></td>
            <td><?php echo $row['Construction_Directive']; ?></td>
            <td><?php echo $row['Bid_Amount']; ?></td>
            <td><?php echo $row['CMU']; ?></td>
            <td><?php echo $row['Supplier_Contractor']; ?></td>
            <td><?php echo $row['Project_Status']; ?></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
    <nav aria-label="Page navigation example">
        <ul class="pagination">
            <?php
                $cmu_query = ($cmu_filter !== '') ? '&cmu=' . urlencode($cmu_filter) : '';
                // Previous
                if($page_no <= 1){
                    echo '<li class="page-item"><a class="page-link disabled">Previous</a></li>';
                } else {
                    $href = '?page_no=' . $previous_page . $cmu_query;
                    echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($href) . '">Previous</a></li>';
                }

                // Page numbers
                for($counter = 1; $counter <= $total_no_of_pages; $counter++){
                    if($page_no != $counter){
                        $href = '?page_no=' . $counter . $cmu_query;
                        echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($href) . '">' . $counter . '</a></li>';
                    } else {
                        echo '<li class="page-item"><a class="page-link active">' . $counter . '</a></li>';
                    }
                }

                // Next
                if($page_no >= $total_no_of_pages){
                    echo '<li class="page-item"><a class="page-link disabled">Next</a></li>';
                } else {
                    $href = '?page_no=' . $next_page . $cmu_query;
                    echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($href) . '">Next</a></li>';
                }
            ?>
        </ul>
    </nav>
    <div class="p-10">
        <strong>Page <?= $page_no; ?> of <?= $total_no_of_pages; ?></strong>
    </div>
    </div>
</body>
</html>