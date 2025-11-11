<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include_once __DIR__ . '/../db.php';

if (!isset($_GET['id'])) {
    die("No application ID provided.");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM distributor_applications WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    die("Distributor application not found.");
}

$data = $result->fetch_assoc();

require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'Helvetica');
$dompdf = new Dompdf($options);

function safe($str) {
    return htmlspecialchars($str ?? 'N/A');
}

$html = '<style>
body { font-family: Helvetica, sans-serif; font-size: 13px; }
h1 { text-align: center; font-size: 22px; }
h2 { margin-top: 25px; font-size: 18px; color: #333; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
td { border: 1px solid #000; padding: 6px; vertical-align: top; }
.label { font-weight: bold; background: #f0f0f0; width: 40%; }
</style>';

$html .= '<h1>Distributor Application</h1>';
$html .= '<table>';
$html .= '<tr><td class="label">Email</td><td>' . safe($data['email']) . '</td></tr>';
$html .= '<tr><td class="label">Email Verified</td><td>' . ($data['email_verified_at'] ? 'Yes' : 'No') . '</td></tr>';
$html .= '<tr><td class="label">Experienced</td><td>' . ($data['is_experienced'] ? 'Yes' : 'No') . '</td></tr>';
$html .= '<tr><td class="label">Full Name</td><td>' . safe($data['full_name']) . '</td></tr>';
$html .= '<tr><td class="label">Contact Number</td><td>' . safe($data['contact_number']) . '</td></tr>';
$html .= '<tr><td class="label">Age</td><td>' . safe($data['age']) . '</td></tr>';
$html .= '<tr><td class="label">Residential Address</td><td>' . safe($data['address_resi']) . '</td></tr>';
$html .= '</table>';

// Non-experienced Section
if ($data['is_experienced'] == 0) {
    $html .= '<h2>Non-experienced Distributor</h2><table>';
    $html .= '<tr><td class="label">Preferred Location</td><td>' . safe($data['preferred_location_not_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Investment Capacity (₹)</td><td>' . safe($data['investment_capacity_not_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Godown space at home (sq.ft)</td><td>' . safe($data['godown_home_space_not_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Godown space if rented (sq.ft)</td><td>' . safe($data['godown_rent_space_not_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Other Comments</td><td>' . safe($data['other_comments_not_exp']) . '</td></tr>';
    $html .= '</table>';
}

// Experienced Section
if ($data['is_experienced'] == 1) {
    $html .= '<h2>Experienced Distributor</h2><table>';
    $html .= '<tr><td class="label">Time of Franchise</td><td>' . safe($data['time_of_franchise']) . '</td></tr>';
    $html .= '<tr><td class="label">Other Franchise (if any)</td><td>' . safe($data['other_franchise']) . '</td></tr>';
    $html .= '<tr><td class="label">Godown Total Storage Area (sq.ft)</td><td>' . safe($data['godown_space_total_or_location_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Empty Space for Oyes</td><td>' . safe($data['empty_space_for_oyes_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Total Investment in Business</td><td>' . safe($data['total_investment_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Vehicles</td><td>' . safe($data['vehicles_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Investment Capacity for Oyes (₹)</td><td>' . safe($data['investment_capacity_oyes_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Godown Location</td><td>' . safe($data['godown_location_exp']) . '</td></tr>';
    $html .= '<tr><td class="label">Why Choose Distributor</td><td>' . safe($data['why_distributor_exp']) . '</td></tr>';
    $html .= '</table>';
}

$html .= '<p style="margin-top: 20px;">Applied On: ' . date('d-m-Y H:i', strtotime($data['created_at'])) . '</p>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Distributor_Application_" . $data['full_name'] . ".pdf", array("Attachment" => false));
exit;
