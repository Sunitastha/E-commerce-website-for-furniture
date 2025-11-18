<?php
$con = mysqli_connect('localhost', 'root', '', 'furniturewebsite');
if(!$con) { die("Connection failed: " . mysqli_connect_error()); }

$Name = $_POST['name'];
$Address = $_POST['address'];
$Email = $_POST['email'];

// For each furniture, check if selected
$Chairs = isset($_POST['chairs']) ? 1 : 0;
$chairs_color = $_POST['chairs_color'];
$chairs_qty = $_POST['chairs_qty'];

$Beds = isset($_POST['beds']) ? 1 : 0;
$beds_color = $_POST['beds_color'];
$beds_qty = $_POST['beds_qty'];

$Sofas = isset($_POST['sofas']) ? 1 : 0;
$sofas_color = $_POST['sofas_color'];
$sofas_qty = $_POST['sofas_qty'];

$Swing_chair = isset($_POST['swing']) ? 1 : 0;
$swing_color = $_POST['swing_color'];
$swing_qty = $_POST['swing_qty'];

$Lapdesk_table = isset($_POST['lapdesk']) ? 1 : 0;
$lapdesk_color = $_POST['lapdesk_color'];
$lapdesk_qty = $_POST['lapdesk_qty'];

// Insert query
$query = "INSERT INTO client_info_table
(Name, Address, Chairs, chairs_color, chairs_qty, Beds, beds_color, beds_qty, Sofas, sofas_color, sofas_qty, Swing_chair, swing_color, swing_qty, Lapdesk_table, lapdesk_color, lapdesk_qty, Email)
VALUES
('$Name', '$Address', '$Chairs', '$chairs_color', '$chairs_qty',
 '$Beds', '$beds_color', '$beds_qty',
 '$Sofas', '$sofas_color', '$sofas_qty',
 '$Swing_chair', '$swing_color', '$swing_qty',
 '$Lapdesk_table', '$lapdesk_color', '$lapdesk_qty',
 '$Email')";

if(mysqli_query($con, $query)){
  // Output a Meta Refresh tag to perform the redirect
    echo '<meta http-equiv="refresh" content="0;url=index.html">';
    exit();
} else {
    echo "Error: " . mysqli_error($con);
}

mysqli_close($con);
?>
