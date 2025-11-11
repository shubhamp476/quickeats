<?php
require_once 'config.php'; // Includes DB connection and session start

// Ensure user is verified before processing the full application
if (!isset($_SESSION['verified_email'])) {
    $_SESSION['message'] = "Please verify your email address first to access the application form. / आवेदन पत्र तक पहुँचने के लिए कृपया पहले अपना ईमेल पता सत्यापित करें।";
    $_SESSION['message_type'] = "error";
    header("Location: index.php");
    exit();
}

$verified_email = $_SESSION['verified_email'];

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- Common Fields ---
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $contact_number = sanitize_input($_POST['contact_number'] ?? '');
    $address_resi = sanitize_input($_POST['address_resi'] ?? '');
    $age = !empty($_POST['age']) ? (int)$_POST['age'] : NULL;
    $is_experienced = isset($_POST['is_experienced']) ? 1 : 0;

    // --- Initialize all optional fields to NULL ---
    $time_of_franchise = NULL; $other_franchise = NULL; $godown_space_total_or_location_exp = NULL;
    $empty_space_for_oyes_exp = NULL; $total_investment_exp = NULL; $vehicles_exp = NULL;
    $investment_capacity_oyes_exp = NULL; $storage_area_sqft_exp = NULL; $godown_location_exp = NULL;
    $why_distributor_exp = NULL;
    $preferred_location_not_exp = NULL; $investment_capacity_not_exp = NULL;
    $godown_home_space_not_exp = NULL; $godown_rent_space_not_exp = NULL;
    $other_comments_not_exp = NULL;

    // --- Populate fields based on experience ---
    if ($is_experienced) {
        $time_of_franchise = sanitize_input($_POST['time_of_franchise'] ?? '');
        $other_franchise = sanitize_input($_POST['other_franchise'] ?? '');
        $godown_space_total_or_location_exp = sanitize_input($_POST['godown_space_total_or_location_exp'] ?? '');
        $empty_space_for_oyes_exp = sanitize_input($_POST['empty_space_for_oyes_exp'] ?? '');
        $total_investment_exp = !empty($_POST['total_investment_exp']) ? (float)$_POST['total_investment_exp'] : NULL;
        $vehicles_exp = sanitize_input($_POST['vehicles_exp'] ?? '');
        $investment_capacity_oyes_exp = !empty($_POST['investment_capacity_oyes_exp']) ? (float)$_POST['investment_capacity_oyes_exp'] : NULL;
        $storage_area_sqft_exp = !empty($_POST['storage_area_sqft_exp']) ? (int)$_POST['storage_area_sqft_exp'] : NULL;
        $godown_location_exp = trim($_POST['godown_location_exp'] ?? '');
        $why_distributor_exp = sanitize_input($_POST['why_distributor_exp'] ?? '');
    } else {
        $preferred_location_not_exp = sanitize_input($_POST['preferred_location_not_exp'] ?? '');
        $investment_capacity_not_exp = !empty($_POST['investment_capacity_not_exp']) ? (float)$_POST['investment_capacity_not_exp'] : NULL;
        $godown_home_space_not_exp = sanitize_input($_POST['godown_home_space_not_exp'] ?? '');
        $godown_rent_space_not_exp = sanitize_input($_POST['godown_rent_space_not_exp'] ?? '');
        $other_comments_not_exp = sanitize_input($_POST['other_comments_not_exp'] ?? '');
    }

    // --- Update the existing record based on the verified email ---
    $sql = "UPDATE distributor_applications SET
                full_name = ?, contact_number = ?, address_resi = ?, age = ?, is_experienced = ?,
                time_of_franchise = ?, other_franchise = ?, godown_space_total_or_location_exp = ?, empty_space_for_oyes_exp = ?,
                total_investment_exp = ?, vehicles_exp = ?, investment_capacity_oyes_exp = ?, storage_area_sqft_exp = ?,
                godown_location_exp = ?, why_distributor_exp = ?,
                preferred_location_not_exp = ?, investment_capacity_not_exp = ?, godown_home_space_not_exp = ?,
                godown_rent_space_not_exp = ?, other_comments_not_exp = ?,
                updated_at = NOW()
            WHERE email = ?";

    if ($stmt = $mysqli->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("sssiissddsddsssddssss",
            $full_name, $contact_number, $address_resi, $age, $is_experienced,
            $time_of_franchise, $other_franchise, $godown_space_total_or_location_exp, $empty_space_for_oyes_exp,
            $total_investment_exp, $vehicles_exp, $investment_capacity_oyes_exp, $storage_area_sqft_exp,
            $godown_location_exp, $why_distributor_exp,
            $preferred_location_not_exp, $investment_capacity_not_exp, $godown_home_space_not_exp,
            $godown_rent_space_not_exp, $other_comments_not_exp,
            $verified_email // The WHERE clause parameter
        );

        if ($stmt->execute()) {
            $_SESSION['message'] = "Your application has been successfully submitted! / आपका आवेदन सफलतापूर्वक जमा हो गया है!";
            $_SESSION['message_type'] = "success";
            unset($_SESSION['verified_email']); // Clear verified status after submission
        } else {
            $_SESSION['message'] = "ERROR: Could not execute query: " . $stmt->error . " / त्रुटि: क्वेरी निष्पादित नहीं हो सकी: " . $stmt->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "ERROR: Could not prepare query: " . $mysqli->error . " / त्रुटि: क्वेरी तैयार नहीं हो सकी: " . $mysqli->error;
        $_SESSION['message_type'] = "error";
    }

    $mysqli->close();
    header("Location: /distributor/index.php"); // Redirect back to the form (will show success/error)
    exit();
} else {
    header("Location: /distributor/index.php");
    exit();
}
?>