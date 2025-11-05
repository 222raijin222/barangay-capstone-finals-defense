<?php
// ✅ get_answer.php
header("Content-Type: application/json");

// InfinityFree DB credentials
$host = "sql212.infinityfree.com";   // Your MySQL Hostname
$user = "if0_40075012";              // Your MySQL Username
$pass = "saguin12345";               // Your MySQL Password
$db   = "if0_40075012_barangay_system"; // Your Database Name

// Connect
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// ✅ If `id` is passed in the URL, fetch a single row
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM census_submission WHERE idPrimary = $id LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc(); // single row
    } else {
        $data = ["error" => "No data found for id $id"];
    }
} else {
    // ✅ If no id provided → return all rows
    $sql = "SELECT * FROM census_submission ORDER BY idPrimary DESC";
    $result = $conn->query($sql);

    $data = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
}

// ✅ Return JSON response
echo json_encode($data, JSON_PRETTY_PRINT);

$conn->close();
?>
