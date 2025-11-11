<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php
session_start();

$verified_email = $_SESSION['verified_email'] ?? '';
$email_verified = !empty($verified_email);

// Optional: Show flash message once
if (isset($_SESSION['message'])) {
    echo "<div class='text-center p-4 " . ($_SESSION['message_type'] ?? 'info') . "'>" . htmlspecialchars($_SESSION['message']) . "</div>";
    unset($_SESSION['message'], $_SESSION['message_type']);
}
?>

<?php

include_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fan Club - O'Yes Wall of Fame</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Custom CSS for Instagram-like Dark Theme */
    body {
      
      color: #cbd5e0;
      font-family: Arial, sans-serif;
      min-height: 100vh;
      
      flex-direction: column;
      align-items: center;
      padding: 0; /* Remove side padding */
      margin: 0; /* Remove default margin */
    }
    .content-wrapper {
        background-color:rgb(201, 194, 194);
        padding: 0; /* Remove side padding */
        padding-top: 2rem;
        padding-bottom: 2rem;
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        max-width: 900px;
        width: 100%;
        margin-top: 20px;
    }
    @media (min-width: 640px) {
      .content-wrapper {
        padding-left: 2rem;
        padding-right: 2rem;
      }
    }
    .post-card {
        background-color:rgb(143, 146, 150);
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem; /* Add space between posts */
        overflow: hidden; /* Ensures rounded corners */
    }
    .post-header {
        display: flex;
        align-items: center;
        padding: 1rem;
        border-bottom: 1px solidrgb(163, 166, 171); /* Tailwind's border-gray-600 */
    }
    .profile-icon {
        width: 40px;
        height: 40px;
        background-color: #a0aec0; /* Tailwind's bg-gray-500 */
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.5rem;
        color: #1a202c;
        margin-right: 1rem;
    }
    .profile-icon svg {
        fill: currentColor;
    }
    .post-name {
        font-weight: bold;
        font-size: 1.25rem; /* text-xl */
        color: #e2e8f0; /* Tailwind's text-gray-200 */
    }
    .media-container {
        width: 100%;
        max-height: 700px; /* Max height for media */
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #000; /* Black background for media area */
    }
    .media-container img,
    .media-container video {
        max-width: 100%;
        max-height: 100%;
        height: auto; /* Maintain aspect ratio */
        object-fit: contain; /* Ensures entire image/video is visible, no cropping */
    }
    .post-content {
        padding: 1rem;
    }
    .caption-text {
        font-size: 1rem;
        color: #e2e8f0; /* Tailwind's text-gray-200 */
        white-space: pre-wrap; /* Preserves whitespace and line breaks */
        line-height: 1.5;
        max-height: 4.5em; /* Approximately 3 lines of text for 1.5 line-height */
        overflow: hidden;
        transition: max-height 0.3s ease-out;
        margin-bottom: 0.5rem;
    }
    .caption-text.expanded {
        max-height: none; /* Show full content */
    }
    .read-more-btn, .read-less-btn {
        color: #a0aec0; /* Tailwind's text-gray-500 */
        cursor: pointer;
        font-weight: 500;
        display: inline-block; /* Aligns next to the text */
    }
    .submit-section {
        background-color: #2d3748; /* Tailwind's bg-gray-800 */
        color: #e2e8f0; /* Tailwind's text-gray-200 */
        padding: 2.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        margin-bottom: 2rem;
        border: 2px solid #4a5568; /* Tailwind's border-gray-600 */
    }
    .submit-section input[type="file"] {
        background-color: #4a5568; /* Darker background for file input */
        border: 1px solid #6b7280; /* Tailwind's border-gray-500 */
        color: #e2e8f0;
    }
    .submit-section button {
        background-color: #4c51bf; /* Tailwind's indigo-700 */
        color: #fff;
    }
    .submit-section button:hover {
        background-color: #5a63c7; /* Darker indigo on hover */
    }
    /* NEW: Styles for email verification section */
    .email-verify-group {
        display: flex;
        gap: 0.5rem; /* Space between input and button */
        align-items: center;
    }
    .email-verify-group input {
        flex-grow: 1; /* Allows the input to take available space */
    }
    .email-verify-message {
        padding: 0.75rem;
        border-radius: 0.5rem;
        margin-top: 0.5rem;
        font-size: 0.9rem;
        display: none; /* Hidden by default */
    }
    .email-verify-message.success {
        background-color: #2f855a; /* Tailwind green-700 */
        color: #e6fffa; /* Tailwind green-100 */
    }
    .email-verify-message.error {
        background-color: #c53030; /* Tailwind red-700 */
        color: #fff5f5; /* Tailwind red-100 */
    }
    .email-verify-message.info {
        background-color: #2b6cb0; /* Tailwind blue-700 */
        color: #e0f2f7; /* Tailwind blue-100 */
    }
  </style>
</head>
<?php include 'header.php'; ?>
<body>
<picture>
    <!-- Mobile view (max-width: 767px) with 4:5 aspect ratio -->
    <source srcset="../images/fanclub1.webp" media="(max-width: 767px)">
    
    <!-- Default: Desktop full screen -->
    <img src="../images/fanclub.webp" alt="Contact Banner"
         class="block w-full md:w-screen md:h-screen object-cover aspect-[4/5] md:aspect-auto rounded-lg shadow-lg mx-auto">
</picture>

<div style="background-color: #f472b6;" class="bg-white text-gray-300  flex flex-col items-center p-0">

<div class="content-wrapper">
    <h1 class="text-4xl text-center font-extrabold mb-8 text-indigo-400">🌟 O'Yes Wall of Fame 🌟</h1>

    <!-- Submit Your Entry Section (Moved to Top) -->
    <div class="submit-section">
        <h2 class="text-3xl font-bold mb-4 text-center text-indigo-300">🎉 Submit Your Entry 🎉</h2>
        <p class="text-center text-lg mb-6 text-gray-400">Share your story, art, or video with the O'Yes community!</p>
        
        <form action="upload.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <input name="name" placeholder="Your Name" required class="border border-gray-600 p-3 w-full rounded-md bg-gray-700 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <input name="contact" type="tel" placeholder="Your Contact Number" required
  class="border border-gray-600 p-3 w-full rounded-md bg-gray-700 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">

            <!-- NEW: Email Verification Section -->
            <div class="email-verify-group">
                <input name="email" id="emailInput" type="email" placeholder="Your Email" required class="border border-gray-600 p-3 rounded-md bg-gray-700 text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="button" id="verifyEmailBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-md transition duration-300 ease-in-out">Verify Email</button>
            </div>
            <div id="emailVerifyMessage" class="email-verify-message"></div>
            <!-- Hidden inputs to store verified email state and the verified email itself -->
            <input type="hidden" name="is_email_verified_form" id="isEmailVerifiedForm" value="0">
            <input type="hidden" name="verified_email_address" id="verifiedEmailAddress" value="">
            <!-- END NEW: Email Verification Section -->

            <select name="category" required class="border border-gray-600 p-3 w-full rounded-md bg-gray-700 text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Select Category</option>
                <option value="Photo">Photo</option>
                <option value="Poem">Poem</option>
                <option value="Video">Video</option>
                <option value="Other">Other</option>
            </select>
            <textarea name="caption" placeholder="Write your story, poem, or caption here..." required rows="5" class="border border-gray-600 p-3 w-full rounded-md bg-gray-700 text-gray-200 placeholder-gray-400 resize-y focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            <input name="media" type="file" accept="image/*,video/*" required class="w-full cursor-pointer p-3 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" id="submitBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-md w-full text-xl transition duration-300 ease-in-out transform hover:scale-105">Upload & Share!</button>
        </form>
    </div>

    <hr class="my-10 border-t-2 border-dashed border-gray-600">

    <h2 class="text-3xl font-bold text-center mb-6 text-indigo-300">All Fan Entries</h2>

    <div class="space-y-8">
      <?php
      // Only show approved posts on the public fanclub page
      $res = $conn->query("SELECT * FROM fan_club_posts WHERE is_approved = 1 ORDER BY created_at DESC");
      if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {
              $ext = pathinfo($row['file_path'], PATHINFO_EXTENSION);
              $caption = htmlspecialchars($row['caption']);
              $post_id = $row['id']; 
      ?>
              <div class="post-card">
                  <div class="post-header">
                      <div class="profile-icon">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                      </div>
                      <div class="post-name"><?php echo htmlspecialchars($row['name']); ?></div>
                  </div>
                  <?php if (!empty($row['contact'])): ?>
    <div class="px-4 py-2 text-sm text-gray-200">
        Contact: <?php echo htmlspecialchars($row['contact']); ?>
    </div>
    <?php endif; ?>
                  <div class="media-container">
                      <?php if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                          <img src='<?php echo $row['file_path']; ?>' alt='Fan Post' loading='lazy'>
                      <?php elseif (in_array(strtolower($ext), ['mp4', 'webm', 'ogg'])): ?>
                          <video src='<?php echo $row['file_path']; ?>' controls loading='lazy'></video>
                      <?php endif; ?>
                  </div>
                  <div class="post-content">
                      <p class="caption-text" id="caption-<?php echo $post_id; ?>">
                          <?php echo nl2br($caption); ?>
                      </p>
                      <!-- Read More button is added dynamically by JS -->
                      <button class="read-more-btn hidden" id="read-more-<?php echo $post_id; ?>" onclick="toggleReadMore('caption-<?php echo $post_id; ?>', this)"></button>
                  </div>
              </div>
      <?php
          }
      } else {
          echo '<p class="text-center text-gray-400 text-lg">No fan entries yet. Be the first to share!</p>';
      }
      ?>
    </div>
</div>

<script>
    // Existing script for 'Read More' functionality
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.caption-text').forEach(captionElement => {
            
            let existingButton = document.getElementById('read-more-' + captionElement.id.split('-')[1]);
            if (existingButton) {
                existingButton.remove();
            }

            // Temporarily set max-height to none to measure full height
            captionElement.style.maxHeight = 'none';
            const fullHeight = captionElement.scrollHeight;
            const originalMaxHeight = parseFloat(getComputedStyle(captionElement).lineHeight) * 3; // 3 lines default

            // Reset max-height for comparison
            captionElement.style.maxHeight = originalMaxHeight + 'px';

            if (fullHeight > originalMaxHeight) {
                captionElement.classList.add('truncated'); // Add a class for styling if needed
                const button = document.createElement('button');
                button.classList.add('read-more-btn');
                button.textContent = '...more';
                button.onclick = function() {
                    toggleReadMore(captionElement.id, this);
                };
                captionElement.parentNode.appendChild(button);
            }
        });
    });

    function toggleReadMore(captionId, button) {
        const captionElement = document.getElementById(captionId);
        if (captionElement.classList.contains('expanded')) {
            captionElement.classList.remove('expanded');
            captionElement.style.maxHeight = parseFloat(getComputedStyle(captionElement).lineHeight) * 3 + 'px'; // Reset to 3 lines
            button.textContent = '...more';
        } else {
            captionElement.classList.add('expanded');
            captionElement.style.maxHeight = captionElement.scrollHeight + 'px'; // Expand to full height
            button.textContent = 'Show Less';
        }
    }

    // --- NEW JavaScript for In-Form Email Verification ---
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById('emailInput');
        const verifyEmailBtn = document.getElementById('verifyEmailBtn');
        const emailVerifyMessage = document.getElementById('emailVerifyMessage');
        const isEmailVerifiedForm = document.getElementById('isEmailVerifiedForm'); // Hidden input for verification status
        const verifiedEmailAddress = document.getElementById('verifiedEmailAddress'); // Hidden input for verified email
        const submitBtn = document.getElementById('submitBtn');
        const form = submitBtn.closest('form');

        // Function to display messages in the dedicated area
        function showMessage(message, type) {
            emailVerifyMessage.textContent = message;
            emailVerifyMessage.className = 'email-verify-message ' + type; // Apply success/error/info class
            emailVerifyMessage.style.display = 'block';
        }

        // Function to update UI when email is verified
        function setEmailVerifiedUI(email) {
            emailInput.value = email; // Set the email value
            emailInput.readOnly = true; // Make email input read-only
            emailInput.classList.add('cursor-not-allowed'); // Add styling for disabled appearance
            verifyEmailBtn.disabled = true; // Disable verify button
            verifyEmailBtn.textContent = 'Email Verified';
            verifyEmailBtn.classList.remove('hover:bg-indigo-700');
            verifyEmailBtn.classList.add('bg-gray-500', 'cursor-not-allowed'); // Change button style
            showMessage('Your email is verified. Please complete your application.', 'success');
            isEmailVerifiedForm.value = '1'; // Set hidden field to 1
            verifiedEmailAddress.value = email; // Store the verified email
            submitBtn.disabled = false; // Ensure submit button is enabled
        }

        // Function to reset UI if email verification needs to be redone
        function resetEmailVerificationUI() {
            emailInput.readOnly = false;
            emailInput.classList.remove('cursor-not-allowed');
            verifyEmailBtn.disabled = false;
            verifyEmailBtn.textContent = 'Verify Email';
            verifyEmailBtn.classList.remove('bg-gray-500', 'cursor-not-allowed');
            verifyEmailBtn.classList.add('hover:bg-indigo-700');
            emailVerifyMessage.style.display = 'none';
            isEmailVerifiedForm.value = '0';
            verifiedEmailAddress.value = '';
        }

        // Check URL for verification status on page load (after user clicks email link)
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('email_verified') && urlParams.get('email_verified') === 'true') {
            const email = urlParams.get('email');
            if (email) {
                setEmailVerifiedUI(email);
                // Clean the URL to remove verification parameters for a cleaner user experience
                history.replaceState({}, document.title, window.location.pathname);
            }
        }

        // Event listener for the "Verify Email" button click
        verifyEmailBtn.addEventListener('click', function() {
            const email = emailInput.value;
            if (!email || !emailInput.checkValidity()) {
                showMessage('Please enter a valid email address.', 'error');
                return;
            }

            // Disable button and show loading message
            verifyEmailBtn.disabled = true;
            verifyEmailBtn.textContent = 'Sending...';
            showMessage('Sending verification email...', 'info');

            const formData = new FormData();
            formData.append('email', email);

            fetch('send_email_verification.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage(data.message, 'success');
                    // If the server indicates email was already verified, update UI immediately
                    if (data.message.includes('already verified')) {
                        setEmailVerifiedUI(email);
                    } else {
                        verifyEmailBtn.textContent = 'Email Sent'; // Keep button disabled, prompt user to check email
                    }
                } else {
                    showMessage(data.message, 'error');
                    verifyEmailBtn.textContent = 'Verify Email';
                    verifyEmailBtn.disabled = false; // Re-enable button on error
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('An error occurred during verification. Please try again.', 'error');
                verifyEmailBtn.textContent = 'Verify Email';
                verifyEmailBtn.disabled = false; // Re-enable button on fetch error
            });
        });

        // Add an input event listener to the email field to reset verification if changed
        emailInput.addEventListener('input', function() {
            if (isEmailVerifiedForm.value === '1' && emailInput.value !== verifiedEmailAddress.value) {
                resetEmailVerificationUI();
                showMessage('Email address changed. Please re-verify.', 'error');
            }
        });

        // Prevent form submission if email is not verified
        form.addEventListener('submit', function(event) {
            if (isEmailVerifiedForm.value !== '1') {
                event.preventDefault(); // Stop form submission
                showMessage('Please verify your email address before submitting the application.', 'error');
                emailInput.focus();
            } else if (emailInput.value !== verifiedEmailAddress.value) {
                // This handles cases where user changes email after verification (should be caught by input listener, but good fallback)
                event.preventDefault();
                showMessage('The email address has changed since verification. Please re-verify.', 'error');
                emailInput.focus();
                resetEmailVerificationUI(); // Reset UI
            }
        });
    });
    // --- END NEW JavaScript for Email Verification ---
</script>
</div>
<?php include 'footer.php'; ?>
</body>
</html>