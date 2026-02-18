<?php

if(!isset($_SESSION)){
    session_start();
}

if(isset($_SESSION['UserLogin'])){
    echo "<div class='message success'>Looking for. . .</div>";
}else{
    echo "<div class='message info'>Limited Access</div>";
}

include_once("connections/connections.php");
    $con = connection();
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

    // CMU filter handling
    $cmu_filter = '';
    if(isset($_GET['cmu']) && $_GET['cmu'] !== ''){
        $cmu_filter = trim($_GET['cmu']);
    }

    // build WHERE clause from search and cmu filters
    $where_parts = array();
    if($search !== ''){
        $q = '%' . $con->real_escape_string($search) . '%';
        $where_parts[] = "(Project_Number LIKE '$q' OR Project_Name LIKE '$q' OR CMU LIKE '$q' OR Supplier_Contractor LIKE '$q' OR Project_Status LIKE '$q' OR Project_Type LIKE '$q' OR Bid_Amount LIKE '$q')";
    }
    if($cmu_filter !== ''){
        $where_parts[] = "CMU = '" . $con->real_escape_string($cmu_filter) . "'";
    }
    $where = '';
    if(count($where_parts) > 0){
        $where = 'WHERE ' . implode(' AND ', $where_parts);
    }

    // populate CMU options from distinct, non-empty CMU values
    $cmu_options = array();
    $cmu_res = $con->query("SELECT DISTINCT TRIM(CMU) AS cmu FROM projects WHERE CMU IS NOT NULL AND TRIM(CMU) <> '' ORDER BY cmu");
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
//get the page offset for the LIMIT query
$offset = ($page_no - 1) * $total_records_per_page;
//get previous page
$previous_page = $page_no - 1;
//get the next page
$next_page = $page_no + 1;
//preserve search and cmu in links
//preserve search and cmu in links
$search_query = ($search !== '') ? '&search=' . urlencode($search) : '';
$cmu_query = ($cmu_filter !== '') ? '&cmu=' . urlencode($cmu_filter) : '';
$extra_query = $search_query . $cmu_query;

// get total count using prepared statements
// build dynamic prepared statement depending on which filters are present
$count_sql = "SELECT COUNT(*) as total_records FROM projects";
$count_params = array();
$count_types = '';
if($search !== '' && $cmu_filter !== ''){
    $count_sql .= " WHERE (Project_Number LIKE ? OR Project_Name LIKE ? OR CMU LIKE ? OR Supplier_Contractor LIKE ? OR Project_Status LIKE ? OR Project_Type LIKE ? OR Bid_Amount LIKE ?) AND CMU = ?";
    $q = '%' . $search . '%';
    $count_params = array($q,$q,$q,$q,$q,$q,$q,$cmu_filter);
    $count_types = str_repeat('s', count($count_params));
} elseif($search !== ''){
    $count_sql .= " WHERE (Project_Number LIKE ? OR Project_Name LIKE ? OR CMU LIKE ? OR Supplier_Contractor LIKE ? OR Project_Status LIKE ? OR Project_Type LIKE ? OR Bid_Amount LIKE ?)";
    $q = '%' . $search . '%';
    $count_params = array($q,$q,$q,$q,$q,$q,$q);
    $count_types = str_repeat('s', count($count_params));
} elseif($cmu_filter !== ''){
    $count_sql .= " WHERE CMU = ?";
    $count_params = array($cmu_filter);
    $count_types = 's';
}

if(empty($count_params)){
    $stmt = $con->prepare($count_sql);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $stmt = $con->prepare($count_sql);
    $stmt->bind_param($count_types, ...$count_params);
    $stmt->execute();
    $res = $stmt->get_result();
}
$records = $res->fetch_assoc();
$total_records = (int)$records['total_records'];
$total_no_of_pages = ceil($total_records / $total_records_per_page);

// build SELECT query with prepared statements and LIMIT
$select_sql = "SELECT * FROM projects";
$select_params = array();
$select_types = '';
if($search !== '' && $cmu_filter !== ''){
    $select_sql .= " WHERE (Project_Number LIKE ? OR Project_Name LIKE ? OR CMU LIKE ? OR Supplier_Contractor LIKE ? OR Project_Status LIKE ? OR Project_Type LIKE ? OR Bid_Amount LIKE ?) AND CMU = ? LIMIT ?, ?";
    $q = '%' . $search . '%';
    $select_params = array($q,$q,$q,$q,$q,$q,$q,$cmu_filter,(int)$offset,(int)$total_records_per_page);
    $select_types = str_repeat('s', 8) . 'ii';
} elseif($search !== ''){
    $select_sql .= " WHERE (Project_Number LIKE ? OR Project_Name LIKE ? OR CMU LIKE ? OR Supplier_Contractor LIKE ? OR Project_Status LIKE ? OR Project_Type LIKE ? OR Bid_Amount LIKE ?) LIMIT ?, ?";
    $q = '%' . $search . '%';
    $select_params = array($q,$q,$q,$q,$q,$q,$q,(int)$offset,(int)$total_records_per_page);
    $select_types = str_repeat('s', 7) . 'ii';
} elseif($cmu_filter !== ''){
    $select_sql .= " WHERE CMU = ? LIMIT ?, ?";
    $select_params = array($cmu_filter,(int)$offset,(int)$total_records_per_page);
    $select_types = 'sii';
} else {
    $select_sql .= " LIMIT ?, ?";
    $select_params = array((int)$offset,(int)$total_records_per_page);
    $select_types = 'ii';
}

$stmt = $con->prepare($select_sql);
if($select_types !== ''){
    $stmt->bind_param($select_types, ...$select_params);
}
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Construction Projects Monitoring DBSystem</title>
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
    <input type="text" name="search" id="search" class="search-input" placeholder="Search other projects..." value="<?php echo htmlspecialchars($search); ?>">
    <label for="cmu_filter" style="margin-left:10px; margin-right:6px;">Filter by:</label>
    <select name="cmu" id="cmu_filter" style="padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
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
            <th>Contract Amount</th>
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
                $search_query = ($search !== '') ? '&search=' . urlencode($search) : '';
                $extra = $search_query . $cmu_query;
                // Previous
                if($page_no <= 1){
                    echo '<li class="page-item"><a class="page-link disabled">Previous</a></li>';
                } else {
                    $href = '?page_no=' . $previous_page . $extra;
                    echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($href) . '">Previous</a></li>';
                }
                // Page numbers
                for($counter = 1; $counter <= $total_no_of_pages; $counter++){
                    if($page_no != $counter){
                        $href = '?page_no=' . $counter . $extra;
                        echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($href) . '">' . $counter . '</a></li>';
                    } else {
                        echo '<li class="page-item"><a class="page-link active">' . $counter . '</a></li>';
                    }
                }
                // Next
                if($page_no >= $total_no_of_pages){
                    echo '<li class="page-item"><a class="page-link disabled">Next</a></li>';
                } else {
                    $href = '?page_no=' . $next_page . $extra;
                    echo '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($href) . '">Next</a></li>';
                }
            ?>
        </ul>
    </nav>
    <div class="p-10">
        <strong>Page <?= $page_no; ?> of <?= $total_no_of_pages; ?></strong>

</div>
</body>
</html>