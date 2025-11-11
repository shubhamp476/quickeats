<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
require_once 'config.php'; // Includes DB connection and session_start()

$message = '';
$message_type = '';
$is_email_verified_in_session = false;
$prefill_email = '';
$existing_data = []; // To store data fetched from DB if email is verified


if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = $mysqli->real_escape_string($_GET['token']);

    $stmt = $mysqli->prepare("SELECT id, email, token_expiry_at, email_verified_at FROM distributor_applications WHERE verification_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_record = $result->fetch_assoc();
    $stmt->close();

    if (!$user_record) {
        $_SESSION['message'] = "Verification token is invalid or has already been used. / सत्यापन टोकन अमान्य है या पहले ही उपयोग किया जा चुका है।";
        $_SESSION['message_type'] = "error";
    } elseif ($user_record['email_verified_at'] !== NULL) {
        $_SESSION['message'] = "Email already verified. Please proceed with the application. / ईमेल पहले ही सत्यापित हो चुका है। कृपया आवेदन के साथ आगे बढ़ें।";
        $_SESSION['message_type'] = "warning";
        $_SESSION['verified_email'] = $user_record['email']; // Ensure session is consistent
    } elseif (strtotime($user_record['token_expiry_at']) < time()) {
        $_SESSION['message'] = "Verification link has expired. Please request a new one. / सत्यापन लिंक समाप्त हो गया है। कृपया एक नया अनुरोध करें।";
        $_SESSION['message_type'] = "error";
        // Optionally, clear the expired token and expiry
        $mysqli->query("UPDATE distributor_applications SET verification_token = NULL, token_expiry_at = NULL WHERE id = " . $user_record['id']);
    } else {
        // Mark email as verified and clear the token
        $stmt = $mysqli->prepare("UPDATE distributor_applications SET email_verified_at = NOW(), verification_token = NULL, token_expiry_at = NULL WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $user_record['id']);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Your email has been successfully verified! You can now proceed with your application. / आपका ईमेल सफलतापूर्वक सत्यापित हो गया है! अब आप अपना आवेदन जारी रख सकते हैं।";
                $_SESSION['message_type'] = "success";
                $_SESSION['verified_email'] = $user_record['email'];
            } else {
                $_SESSION['message'] = "Error verifying email: " . $stmt->error . " / ईमेल सत्यापित करने में त्रुटि: " . $stmt->error;
                $_SESSION['message_type'] = "error";
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Error preparing statement: " . $mysqli->error . " / स्टेटमेंट तैयार करने में त्रुटि: " . $mysqli->error;
            $_SESSION['message_type'] = "error";
        }
    }
    // Redirect to clean URL to remove token from address bar
    header("Location: index.php");
    exit();
}

// --- Check if email is already verified in session ---
if (isset($_SESSION['verified_email'])) {
    $is_email_verified_in_session = true;
    $prefill_email = $_SESSION['verified_email'];

    // Fetch existing data for the verified email to pre-fill the form
    $stmt = $mysqli->prepare("SELECT * FROM distributor_applications WHERE email = ?");
    $stmt->bind_param("s", $prefill_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $existing_data = $result->fetch_assoc();
    $stmt->close();

    // If an application has already been submitted (i.e., full_name is not null)
    if ($existing_data && $existing_data['full_name'] !== NULL) {
        $_SESSION['message'] = "You have already completed your application for this email. / आपने इस ईमेल के लिए अपना आवेदन पहले ही पूरा कर लिया है।";
        $_SESSION['message_type'] = "info";
        unset($_SESSION['verified_email']); // Clear session to allow new applications or re-verification
        $is_email_verified_in_session = false; // Reset flag so email verification field is visible
    }
}

// Display messages from previous operations (e.g., from send_verification.php or processing GET token)
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']); // Clear the message after displaying
    unset($_SESSION['message_type']);
}

$mysqli->close(); // Close DB connection after all operations
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distributor Application / वितरक आवेदन</title>
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom CSS to hide sections by default */
        .hidden-section {
            display: none;
        }
        .form-field-control:disabled {
            @apply bg-gray-100 cursor-not-allowed; /* Tailwind classes for disabled state */
        }
        .message-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .message-error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        .message-warning {
            background-color: #fff3cd;
            color: #856404;
            border-color: #ffeeba;
        }
        .message-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border-color: #bee5eb;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<div style="background-color: #f472b6;" class=" flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-2xl">
        <h1 class="text-3xl font-bold text-center mb-6 text-gray-800">Distributor Application / वितरक आवेदन</h1>

        <?php if ($message): ?>
            <div id="statusMessage" class="p-4 mb-6 rounded-md border text-center <?php echo 'message-' . $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form id="distributorForm" action="process_application.php" method="POST" class="space-y-6">

            <!-- Email and Verify Button -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Email / ईमेल <span class="text-red-500">*</span></label>
                <div class="mt-1 flex rounded-md shadow-sm">
                    <input type="email" id="email" name="email" required
                           class="flex-1 block w-full px-10 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-blue-500 focus:border-blue-500
                                  <?php echo $is_email_verified_in_session ? 'bg-gray-100 cursor-not-allowed' : ''; ?>"
                           value="<?php echo htmlspecialchars($prefill_email); ?>"
                           <?php echo $is_email_verified_in_session ? 'readonly' : ''; ?>>
                    <button type="button" id="verifyEmailBtn"
                            class="inline-flex items-center px-2 py-2 border border-l-0 border-gray-300 rounded-r-md
                                   bg-blue-500 text-white text-sm font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                   <?php echo $is_email_verified_in_session ? 'bg-gray-400 cursor-not-allowed hover:bg-gray-400' : ''; ?>"
                            <?php echo $is_email_verified_in_session ? 'disabled' : ''; ?>>
                        Verify Email /</br> ईमेल सत्यापित करें
                    </button>
                </div>
                <div id="emailVerificationMessage" class="mt-2 text-sm"></div>
            </div>

            <!-- Experience Checkbox -->
            <div class="flex items-center mb-6 p-4 bg-blue-50 rounded-md form-field-control">
                <input type="checkbox" id="isExperienced" name="is_experienced" class="form-checkbox h-5 w-5 text-blue-600 cursor-pointer"
                       <?php echo ($existing_data['is_experienced'] ?? false) ? 'checked' : ''; ?>>
                <label for="isExperienced" class="ml-3 text-lg font-medium text-gray-800 cursor-pointer">
                    I have experience in this business / मुझे इस व्यवसाय में अनुभव है
                </label>
            </div>

            <!-- Common Fields (always visible but enabled/disabled) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="fullName" class="block text-sm font-medium text-gray-700">Full Name / पूरा नाम <span class="text-red-500">*</span></label>
                    <input type="text" id="fullName" name="full_name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                           value="<?php echo htmlspecialchars($existing_data['full_name'] ?? ''); ?>">
                </div>
                <div>
                    <label for="contactNumber" class="block text-sm font-medium text-gray-700">Contact Number / संपर्क नंबर <span class="text-red-500">*</span></label>
                    <input type="tel" id="contactNumber" name="contact_number" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                           value="<?php echo htmlspecialchars($existing_data['contact_number'] ?? ''); ?>">
                </div>
                <div>
                    <label for="age" class="block text-sm font-medium text-gray-700">Age / आयु <span class="text-red-500">*</span></label>
                    <input type="number" id="age" name="age" min="18" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                           value="<?php echo htmlspecialchars($existing_data['age'] ?? ''); ?>">
                </div>
            </div>
            <div>
                <label for="addressResi" class="block text-sm font-medium text-gray-700">Residential Address / आवासीय पता <span class="text-red-500">*</span></label>
                <textarea id="addressResi" name="address_resi" rows="3" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"><?php echo htmlspecialchars($existing_data['address_resi'] ?? ''); ?></textarea>
            </div>

            <!-- Experienced Fields Section (initially hidden) -->
            <div id="experiencedFields" class="hidden-section border-t border-gray-200 pt-6 mt-6">
                <h2 class="text-2xl font-semibold mb-4 text-gray-800">Experienced Distributor Details / अनुभवी वितरक विवरण</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="timeOfFranchise" class="block text-sm font-medium text-gray-700">Time of Franchise (e.g., years) / फ्रैंचाइजी का समय (जैसे, वर्ष)</label>
                        <input type="text" id="timeOfFranchise" name="time_of_franchise" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['time_of_franchise'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="otherFranchise" class="block text-sm font-medium text-gray-700">Other Franchise (if any) / अन्य फ्रैंचाइजी (यदि कोई हो)</label>
                        <input type="text" id="otherFranchise" name="other_franchise" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['other_franchise'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="godownSpaceExp" class="block text-sm font-medium text-gray-700">Godown Total Storage Area (sq.ft) / गोदाम का कुल क्षेत्र (वर्ग फुट)</label>
                        <input type="text" id="godownSpaceExp" name="godown_space_total_or_location_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['godown_space_total_or_location_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="emptySpaceOyesExp" class="block text-sm font-medium text-gray-700">Empty space for Oyes / ओयेस के लिए खाली जगह</label>
                        <input type="text" id="emptySpaceOyesExp" name="empty_space_for_oyes_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['empty_space_for_oyes_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="totalLagatExp" class="block text-sm font-medium text-gray-700">Total investment in current business / कुल लागत कितनी लगा रखी है</label>
                        <input type="number" id="totalLagatExp" name="total_investment_exp" step="0.01" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['total_investment_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="vehiclesExp" class="block text-sm font-medium text-gray-700">Vehicles (Auto-rickshaw, personal, etc.) / वाहन (ऑटो रिक्शा, निजी, आदि)</label>
                        <input type="text" id="vehiclesExp" name="vehicles_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['vehicles_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="investmentCapacityOyesExp" class="block text-sm font-medium text-gray-700">Investment Capacity (₹) for Oyes / ओयेस के लिए निवेश क्षमता (₹)</label>
                        <input type="number" id="investmentCapacityOyesExp" name="investment_capacity_oyes_exp" step="0.01" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['investment_capacity_oyes_exp'] ?? ''); ?>">
                    </div>
                   
                    <div class="md:col-span-2">
                        <label for="godownLocationExp" class="block text-sm font-medium text-gray-700">Godown Location / गोदाम का स्थान</label>
                        <input type="text" id="godownLocationExp" name="godown_location_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['godown_location_exp'] ?? ''); ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label for="whyDistributorExp" class="block text-sm font-medium text-gray-700">Other comments / और कुछ लिखना चाहते हो?</label>
                        <textarea id="whyDistributorExp" name="why_distributor_exp" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"><?php echo htmlspecialchars($existing_data['why_distributor_exp'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Not Experienced Fields Section (initially hidden) -->
            <div id="notExperiencedFields" class="hidden-section border-t border-gray-200 pt-6 mt-6">
                <h2 class="text-2xl font-semibold mb-4 text-gray-800">New Distributor Details / नए वितरक विवरण</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="preferredLocationNotExp" class="block text-sm font-medium text-gray-700">Preferred Location / स्थान कहाँ चाहते हो?</label>
                        <input type="text" id="preferredLocationNotExp" name="preferred_location_not_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['preferred_location_not_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="investmentCapacityNotExp" class="block text-sm font-medium text-gray-700">Investment Capacity (₹) / कितनी इन्वेस्टमेंट कितना लगा सकते हो?</label>
                        <input type="number" id="investmentCapacityNotExp" name="investment_capacity_not_exp" step="0.01" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['investment_capacity_not_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="godownHomeSpaceNotExp" class="block text-sm font-medium text-gray-700">Godown space at home (sq.ft) / घर पर गोदाम है, कितना स्पेस?</label>
                        <input type="text" id="godownHomeSpaceNotExp" name="godown_home_space_not_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['godown_home_space_not_exp'] ?? ''); ?>">
                    </div>
                    <div>
                        <label for="godownRentSpaceNotExp" class="block text-sm font-medium text-gray-700">Godown space if rented (sq.ft) / अगर किराए पर है, कितना स्पेस?</label>
                        <input type="text" id="godownRentSpaceNotExp" name="godown_rent_space_not_exp" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"
                               value="<?php echo htmlspecialchars($existing_data['godown_rent_space_not_exp'] ?? ''); ?>">
                    </div>
                    <div class="md:col-span-2">
                        <label for="otherCommentsNotExp" class="block text-sm font-medium text-gray-700">Other comments / और कुछ लिखना चाहते हो?</label>
                        <textarea id="otherCommentsNotExp" name="other_comments_not_exp" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 form-field-control"><?php echo htmlspecialchars($existing_data['other_comments_not_exp'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <button type="submit" id="submitApplicationBtn" class="w-full bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-lg font-semibold form-field-control">Submit Application / आवेदन जमा करें</button>
            </div>
        </form>
    </div>

    <script>
        const emailInput = document.getElementById('email');
        const verifyEmailBtn = document.getElementById('verifyEmailBtn');
        const emailVerificationMessage = document.getElementById('emailVerificationMessage');
        const isExperiencedCheckbox = document.getElementById('isExperienced');
        const experiencedFields = document.getElementById('experiencedFields');
        const notExperiencedFields = document.getElementById('notExperiencedFields');
        const formFieldsToControl = document.querySelectorAll('.form-field-control'); // All fields that should be enabled/disabled
        const submitApplicationBtn = document.getElementById('submitApplicationBtn');
        const statusMessageDiv = document.getElementById('statusMessage'); // For initial PHP messages

        // PHP variable to JS
        const isEmailVerifiedInitial = <?php echo json_encode($is_email_verified_in_session); ?>;

        function displayMessage(element, message, type) {
            element.innerHTML = message;
            element.className = `mt-2 text-sm p-2 rounded-md ${type === 'success' ? 'text-green-700 bg-green-100' : type === 'error' ? 'text-red-700 bg-red-100' : 'text-gray-700 bg-gray-100'}`;
            if (statusMessageDiv) {
                statusMessageDiv.style.display = 'none'; // Hide the PHP-generated message if JS takes over
            }
        }

        function disableAllFormFields() {
            formFieldsToControl.forEach(field => {
                field.disabled = true;
                field.classList.add('bg-gray-100', 'cursor-not-allowed');
            });
            // Specific handling for the checkbox and its label
            isExperiencedCheckbox.disabled = true;
        }

        function enableAllFormFields() {
            formFieldsToControl.forEach(field => {
                field.disabled = false;
                field.classList.remove('bg-gray-100', 'cursor-not-allowed');
            });
            isExperiencedCheckbox.disabled = false;
            toggleFields(); // Re-run to set required attributes correctly
        }

        function toggleFields() {
            if (isExperiencedCheckbox.checked) {
                experiencedFields.classList.remove('hidden-section');
                notExperiencedFields.classList.add('hidden-section');
                setRequired(experiencedFields, true);
                setRequired(notExperiencedFields, false);
            } else {
                experiencedFields.classList.add('hidden-section');
                notExperiencedFields.classList.remove('hidden-section');
                setRequired(experiencedFields, false);
                setRequired(notExperiencedFields, true);
            }
        }

        function setRequired(container, required) {
            const inputs = container.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                // Common fields (Full Name, Contact, Address, Age) are always required regardless of experience
                // So, only apply required/not required to experience-specific fields
                if (input.id !== 'fullName' && input.id !== 'contactNumber' && input.id !== 'addressResi' && input.id !== 'age') {
                    if (required) {
                        input.setAttribute('required', 'required');
                    } else {
                        input.removeAttribute('required');
                    }
                }
            });
        }

        // --- Initial Form State Setup ---
        if (isEmailVerifiedInitial) {
            emailInput.readOnly = true;
            emailInput.classList.add('bg-gray-100', 'cursor-not-allowed');
            verifyEmailBtn.disabled = true;
            verifyEmailBtn.classList.add('bg-gray-400', 'cursor-not-allowed', 'hover:bg-gray-400');
            enableAllFormFields();
            displayMessage(emailVerificationMessage, "Your email is verified. Please complete your application. / आपका ईमेल सत्यापित है। कृपया अपना आवेदन पूरा करें।", "success");
        } else {
            disableAllFormFields();
            // Only email input and verify button are active
            emailInput.disabled = false;
            emailInput.readOnly = false;
            emailInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
            verifyEmailBtn.disabled = false;
            verifyEmailBtn.classList.remove('bg-gray-400', 'cursor-not-allowed', 'hover:bg-gray-400');
        }

        // --- Event Listeners ---
        verifyEmailBtn.addEventListener('click', async () => {
            const email = emailInput.value;
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                displayMessage(emailVerificationMessage, "Please enter a valid email address.", "error");
                return;
            }

            // Show loading state
            verifyEmailBtn.innerHTML = 'Sending...';
            verifyEmailBtn.disabled = true;
            emailInput.disabled = true;
            emailInput.classList.add('bg-gray-100', 'cursor-not-allowed');
            displayMessage(emailVerificationMessage, "Sending verification link... / सत्यापन लिंक भेजा जा रहा है...", "info");

            try {
                const response = await fetch('send_verification.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `email=${encodeURIComponent(email)}`
                });

                // Defensive: ensure valid JSON
                let data;
                try {
                    // Try to get text and log it for debugging
                    const rawText = await response.text();
                    // Uncomment the next line to debug the raw response in browser console
                    // console.log('Raw response:', rawText);
                    data = JSON.parse(rawText);
                } catch (e) {
                    displayMessage(emailVerificationMessage, "Server returned invalid response. / सर्वर ने अमान्य उत्तर दिया।", "error");
                    return;
                }

                // Fix: Only show error if data.success is strictly false
                if (data && data.success === true) {
                    displayMessage(emailVerificationMessage, data.message, "success");
                    emailInput.readOnly = true;
                    if (data.already_verified) {
                        enableAllFormFields();
                    }
                } else if (data && typeof data.message === "string") {
                    displayMessage(emailVerificationMessage, data.message, "error");
                } else {
                    displayMessage(emailVerificationMessage, "Unknown error occurred. / अज्ञात त्रुटि हुई।", "error");
                }
            } catch (error) {
                console.error('Error:', error);
                displayMessage(emailVerificationMessage, "An error occurred while sending verification. / सत्यापन भेजते समय एक त्रुटि हुई।", "error");
            } finally {
                if (!isEmailVerifiedInitial) {
                     verifyEmailBtn.innerHTML = 'Verify Email / ईमेल सत्यापित करें';
                     emailInput.disabled = false;
                     emailInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                     verifyEmailBtn.disabled = false;
                }
            }
        });

        isExperiencedCheckbox.addEventListener('change', toggleFields);

        
        toggleFields();
    </script>
</div>
<?php include 'footer.php'; ?>
</body>
</html>