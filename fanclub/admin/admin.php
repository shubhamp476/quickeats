<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// This db.php is for the fanclub posts, assuming it provides a $conn mysqli object
// Ensure this path is correct relative to oyes/fanclub/admin/
include_once __DIR__ . '/../db.php';

// Check admin authentication
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: admin_login.php');
    exit;
}

$status_message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'deleted') {
        $status_message = '<div class="bg-green-600 text-white px-4 py-3 rounded relative mb-4" role="alert">Post and associated file deleted successfully!</div>';
    } elseif ($_GET['status'] == 'error') {
        $status_message = '<div class="bg-red-600 text-white px-4 py-3 rounded relative mb-4" role="alert">Error: ' . htmlspecialchars($_GET['message'] ?? 'An unknown error occurred.') . '</div>';
    } elseif ($_GET['status'] == 'distributor_deleted') {
        $status_message = '<div class="bg-green-600 text-white px-4 py-3 rounded relative mb-4" role="alert">Distributor application deleted successfully!</div>';
    } elseif ($_GET['status'] == 'distributor_error') {
        $status_message = '<div class="bg-red-600 text-white px-4 py-3 rounded relative mb-4" role="alert">Error deleting distributor application: ' . htmlspecialchars($_GET['message'] ?? 'An unknown error occurred.') . '</div>';
    }
}

// --- Fetch Fan Club Posts ---
$sql_fan_posts = "SELECT id, name, email, contact, category, caption, file_path, created_at, IFNULL(is_approved, 0) as is_approved FROM fan_club_posts ORDER BY created_at DESC";
$res_fan_posts = $conn->query($sql_fan_posts);

if (!$res_fan_posts) {
    die("Database query for fan posts failed: " . $conn->error);
}

// --- Fetch Distributor Applications ---
$distributor_applications = [];
$sql_distributor_apps = "SELECT id, email, full_name, contact_number, is_experienced, created_at FROM distributor_applications ORDER BY created_at DESC";
$res_distributor_apps = $conn->query($sql_distributor_apps);

if ($res_distributor_apps) {
    while ($row = $res_distributor_apps->fetch_assoc()) {
        $distributor_applications[] = $row;
    }
    $res_distributor_apps->free();
} else {
    $distributor_error_message = "Error fetching distributor applications: " . $conn->error;
}

// Note: $conn will be closed at the end of the script.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - O'Yes</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Existing styles from your admin.php */
    body {
      background-color:rgb(0, 0, 0);
      color:rgb(0, 0, 0);
      font-family: Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }
    .content-wrapper {
        background-color:rgb(255, 255, 255);
        padding: 2rem;
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
        max-width: 1200px; /* Increased max-width to accommodate more content */
        width: 100%;
        margin-top: 20px;
    }
    .post-card {
        background-color:rgb(0, 0, 0);
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    .post-header {
        display: flex;
        align-items: center;
        padding: 1rem;
        border-bottom: 1px solid #4a5568;
    }
    .profile-icon {
        width: 40px;
        height: 40px;
        background-color: #a0aec0;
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
        font-size: 1.25rem;
        color: #e2e8f0;
        flex-grow: 1;
    }
    .post-id-display {
        font-size: 0.9rem;
        color: #a0aec0;
        margin-left: 1rem;
    }
    .media-container {
        width: 100%;
        max-height: 700px;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #000;
    }
    .media-container img,
    .media-container video {
        max-width: 100%;
        max-height: 100%;
        height: auto;
        object-fit: contain;
    }
    .post-content {
        padding: 1rem;
    }
    .caption-text {
        font-size: 1rem;
        color: #e2e8f0;
        white-space: pre-wrap;
        line-height: 1.5;
        max-height: 4.5em;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
        margin-bottom: 0.5rem;
    }
    .caption-text.expanded {
        max-height: none;
    }
    .read-more-btn, .read-less-btn {
        color: #a0aec0;
        cursor: pointer;
        font-weight: 500;
        display: inline-block;
    }
    .admin-info {
        font-size: 0.9rem;
        color: #a0aec0;
        margin-top: 0.5rem;
        border-top: 1px solid #4a5568;
        padding-top: 0.5rem;
    }
    .admin-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
    }
    .admin-actions .button-link, .admin-actions button {
        flex: 1;
        text-align: center;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        border-radius: 0.25rem;
        font-weight: bold;
        transition: all 0.3s ease-in-out;
        transform: scale(1);
    }
    .admin-actions .button-link:hover, .admin-actions button:hover {
        transform: scale(1.02);
    }


    .btn-download {
        background-color: #38a169;
        color: white;
    }
    .btn-download:hover {
        background-color: #2f855a;
    }
    .btn-delete {
        background-color: #e53e3e;
        color: white;
    }
    .btn-delete:hover {
        background-color: #c53030;
    }

    /* New styles for Tabs */
    .tabs {
        display: flex;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #4a5568;
    }
    .tab-button {
        padding: 0.75rem 1.5rem;
        font-size: 1.125rem;
        font-weight: 600;
        color: #a0aec0;
        cursor: pointer;
        border: none;
        background-color: transparent;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease-in-out;
    }
    .tab-button.active {
        color: #667eea; /* Indigo 400 */
        border-bottom-color: #667eea;
    }
    .tab-button:hover:not(.active) {
        color: #e2e8f0;
    }
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
    }
  </style>
</head>
<body style="background-color: #f472b6;" class=" text-gray-300 min-h-screen p-4 flex flex-col items-center">

<div style="background-color:rgb(235, 155, 196);" class="content-wrapper">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-extrabold text-indigo-400">🌟 Admin Panel 🌟</h1>
        <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition duration-300 ease-in-out transform hover:scale-105">Logout</a>
    </div>

    <?php echo $status_message;?>

    <div class="tabs ">
        <button class="tab-button active" onclick="openTab(event, 'fanEntries')">Manage Fan Entries</button>
        <button class="tab-button" onclick="openTab(event, 'distributorApplications')">Distributor Applications</button>
    </div>

    <div id="fanEntries" class="tab-content active">
        <h2 class="text-3xl font-bold text-center mb-6 text-black">Manage Fan Entries</h2>
        <div class="space-y-8">
            <?php
            if ($res_fan_posts->num_rows > 0) {
                while ($row = $res_fan_posts->fetch_assoc()) {
                    $ext = pathinfo($row['file_path'], PATHINFO_EXTENSION);
                    $caption = htmlspecialchars($row['caption']);
                    $post_id = $row['id'];

                    $mediaDisplayPath = '../' . $row['file_path'];
                    $mediaDownloadPath = '../' . $row['file_path'];
            ?>
                    <div class="post-card">
                        <div class="post-header">
                            <div class="profile-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                            <div class="post-name"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="post-id-display">ID: <?php echo $post_id; ?></div>
                        </div>
                        
                        <div class="media-container">
                            <?php if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                                <img src='<?php echo $mediaDisplayPath; ?>' alt='Fan Post' loading='lazy'>
                            <?php elseif (in_array(strtolower($ext), ['mp4', 'webm', 'ogg'])): ?>
                                <video src='<?php echo $mediaDisplayPath; ?>' controls loading='lazy'></video>
                            <?php else: ?>
                                <p class="text-center text-gray-400 py-4">Unsupported file type for preview. <a href="<?php echo $mediaDownloadPath; ?>" download class="text-blue-400 hover:underline">Download file</a></p>
                            <?php endif; ?>
                            
                        </div>
                        <div>
                            <button class="read-more-btn hidden mt-1 text-sm text-indigo-300 hover:underline" id="read-more-<?php echo $post_id; ?>" onclick="toggleReadMore('caption-<?php echo $post_id; ?>', this)"></button>
                            </div>
                        <div class="post-content">
                            <p class="caption-text" id="caption-<?php echo $post_id; ?>">
                                <?php echo nl2br($caption); ?>
                            </p>
                            <!-- Properly positioned below caption -->
                            

                            <!-- Approval Toggle Form (Show on Feed) -->
                            <form action="toggle_approval.php" method="POST" class="mt-4">
                                <input type="hidden" name="post_id" value="<?php echo $row['id']; ?>">
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" name="is_approved" value="1" onchange="this.form.submit()" <?php echo (isset($row['is_approved']) && $row['is_approved'] == 1) ? 'checked' : ''; ?>>
                                    <span>Show on Feed</span>
                                </label>
                            </form>

                            <div class="admin-info">
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                                <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['contact']); ?></p>
                                <p><strong>Category:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
                                <p><strong>Uploaded On:</strong> <?php echo (new DateTime($row['created_at']))->format('Y-m-d H:i:s'); ?></p>
                            </div>

                            

                            <div class="admin-actions">
                                <a href="<?php echo $mediaDownloadPath; ?>" download class="button-link btn-download">Download</a>
                                <form action="delete_post.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this post? This action cannot be undone and will also remove the file from the server.');" class="m-0 p-0">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn-delete">Delete Post</button>
                                </form>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo '<p class="text-center text-gray-400 text-lg">No fan entries yet. Time to get some fans!</p>';
            }
            ?>
        </div>
    </div>

    <div id="distributorApplications" class="tab-content">
        <h2 class="text-3xl font-bold text-center mb-6 text-indigo-300">Distributor Applications</h2>

        <?php if (isset($distributor_error_message)): ?>
            <div class="bg-red-600 text-white px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline"><?php echo $distributor_error_message; ?></span>
            </div>
        <?php elseif (empty($distributor_applications)): ?>
            <div class="bg-blue-600 text-white px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Info!</strong>
                <span class="block sm:inline">No distributor applications found yet.</span>
            </div>
        <?php else: ?>
            <div class="bg-gray-900 shadow-md rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-800">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Full Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Contact</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Experienced?</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Applied On</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-900 divide-y divide-gray-700">
                        <?php foreach ($distributor_applications as $app): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-300"><?php echo htmlspecialchars($app['id']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><?php echo htmlspecialchars($app['email']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><?php echo htmlspecialchars($app['full_name'] ?? 'N/A'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400"><?php echo htmlspecialchars($app['contact_number'] ?? 'N/A'); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    <?php echo ($app['is_experienced'] == 1) ? 'Yes' : 'No'; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    <?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($app['created_at']))); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="view_distributor_application.php?id=<?php echo $app['id']; ?>" class="text-blue-400 hover:text-blue-300 mr-4">View</a>
                                    <a href="print_registration.php?id=<?php echo $app['id']; ?>" target="_blank" class="text-green-400 hover:text-green-300 mr-4">Print</a>
                                    <form action="delete_distributor_application.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this distributor application? This action cannot be undone.');" class="inline-block">
                                        <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                                        <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<script>
    // Tab switching logic
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tab-button");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " active";
    }

    // Existing Read More/Less script for Fan Entries (scoped to #fanEntries)
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#fanEntries .caption-text').forEach(captionElement => {
            let existingButton = document.getElementById('read-more-' + captionElement.id.split('-')[1]);
            if (existingButton) {
                existingButton.remove();
            }

            captionElement.style.maxHeight = 'none';
            const fullHeight = captionElement.scrollHeight;
            const originalMaxHeight = parseFloat(getComputedStyle(captionElement).lineHeight) * 3;

            captionElement.style.maxHeight = originalMaxHeight + 'px';

            if (fullHeight > originalMaxHeight) {
                captionElement.classList.add('truncated');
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
            captionElement.style.maxHeight = parseFloat(getComputedStyle(captionElement).lineHeight) * 3 + 'px';
            button.textContent = '...more';
        } else {
            captionElement.classList.add('expanded');
            captionElement.style.maxHeight = captionElement.scrollHeight + 'px';
            button.textContent = 'Show Less';
        }
    }
</script>

</body>
</html>
<?php
$res_fan_posts->free();
$conn->close(); // Close the database connection
?>