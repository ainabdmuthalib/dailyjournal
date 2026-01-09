<?php
session_start();
if (!isset($_SESSION['journals'])) {
    $_SESSION['journals'] = [];
}

$errors = [];
$uploadedMedia = [];
$errorMessages = [];
$success = true;


// Handle delete request
if (isset($_GET['delete'])) {
    $deleteIndex = (int)$_GET['delete'];
    if (isset($_SESSION['journals'][$deleteIndex])) {
        array_splice($_SESSION['journals'], $deleteIndex, 1); // Remove the entry
    }
    header("Location: journals.php"); // Redirect to avoid resubmission
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = isset($_GET['index']) ? (int)$_GET['index'] : null;
    
    // Handle form data and validations
    $moods = isset($_POST['mood']) ? array_map('htmlspecialchars', $_POST['mood']) : [];
    $weather = isset($_POST['weather']) ? array_map('htmlspecialchars', $_POST['weather']) : [];
    $water_intake = isset($_POST['water_intake']) ? htmlspecialchars($_POST['water_intake']) : '0'; // Ensure a default value for water_intake

    // Handle media upload
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (isset($_FILES['media']) && !empty($_FILES['media']['name'][0])) {
        foreach ($_FILES['media']['name'] as $key => $name) {
            $tmpName = $_FILES['media']['tmp_name'][$key];
            $error = $_FILES['media']['error'][$key];
            $fileSize = $_FILES['media']['size'][$key];
            $targetFile = $uploadDir . basename($name);
            $fileType = mime_content_type($tmpName);

            if ($error !== UPLOAD_ERR_OK) {
                $errorMessages[] = "Error uploading file $name. Error code: $error.";
                $success = false;
            } elseif (!str_contains($fileType, 'image') && !str_contains($fileType, 'video')) {
                $errorMessages[] = "Invalid file type for $name. Only images and videos are allowed.";
                $success = false;
            } elseif ($fileSize > 5242880) {
                $errorMessages[] = "File $name is too large. Maximum allowed size is 5MB.";
                $success = false;
            } elseif (!move_uploaded_file($tmpName, $targetFile)) {
                $errorMessages[] = "Failed to move file $name to the upload directory.";
                $success = false;
            } else {
                $uploadedMedia[] = 'uploads/' . basename($name);
            }
        }
    }

    // Initialize default values for optional fields
    $water_intake = isset($_POST['water_intake']) ? htmlspecialchars($_POST['water_intake']) : '0';

    if ($success && count($errors) === 0) {
        $gratitudes = isset($_POST['gratitude']) ? array_map('htmlspecialchars', $_POST['gratitude']) : [];
        $tags = isset($_POST['tags']) ? array_map('trim', explode(',', htmlspecialchars($_POST['tags']))) : [];
        $entry = [
            'journal_title' => htmlspecialchars($_POST['journal_title']),
            'date' => htmlspecialchars($_POST['date']),
            'day' => htmlspecialchars($_POST['day']),
            'rate' => htmlspecialchars($_POST['rate']),
            'mood' => $moods,
            'weather' => $weather,
            'hours_slept' => htmlspecialchars($_POST['hours_slept']),
            'exercise' => htmlspecialchars($_POST['exercise']),
            'gratitude' => $gratitudes,
            'tasks' => nl2br(htmlspecialchars($_POST['tasks'])),
            'reflection' => nl2br(htmlspecialchars($_POST['reflection'])),
            'entry' => nl2br(htmlspecialchars($_POST['entry'])),
            'media' => $uploadedMedia,
            'embed_link' => convertYouTubeToEmbed($_POST['embed_link']), // Save the converted embed link
            'water_intake' => $water_intake,
            'tags' => $tags,
        ];
        if ($index !== null && isset($_SESSION['journals'][$index])) {
            // Update the existing entry
            $entry['media'] = array_merge($_SESSION['journals'][$index]['media'], $uploadedMedia);
            $_SESSION['journals'][$index] = $entry;
        } else {
            // Create a new entry
            $_SESSION['journals'][] = $entry;
        }
    }
}

// Initialize $filteredJournals as an empty array
$filteredJournals = $_SESSION['journals'];

// Retrieve search criteria from the query string
$searchTag = isset($_GET['search_tag']) ? htmlspecialchars($_GET['search_tag']) : '';
$searchMood = isset($_GET['search_mood']) ? htmlspecialchars($_GET['search_mood']) : '';

// Split multiple tags into an array
$searchTags = !empty($searchTag) ? array_map('trim', explode(',', $searchTag)) : [];

if (!empty($searchTags) || !empty($searchMood)) {
    $filteredJournals = array_filter($_SESSION['journals'], function ($journal) use ($searchTags, $searchMood) {
        $matchesTag = true;
        $matchesMood = true;

        // Check if the journal has at least one of the searched tags
        if (!empty($searchTags)) {
            $matchesTag = !empty(array_intersect($searchTags, $journal['tags']));
        }

        // Check if the journal matches the searched mood
        if (!empty($searchMood)) {
            $matchesMood = in_array($searchMood, $journal['mood']);
        }

        return $matchesTag && $matchesMood;
    });
}

function convertYouTubeToEmbed($url) {
    // Regex to match YouTube video links
    if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/))([a-zA-Z0-9_-]{11})/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return ''; // Return an empty string for invalid YouTube URLs
}

// Example Usage
$embedLink = isset($_POST['embed_link']) ? convertYouTubeToEmbed($_POST['embed_link']) : '';

$filteredKeys = array_keys($_SESSION['journals']);

if (!empty($searchTag) || !empty($searchMood)) {
    $filteredJournals = array_filter($_SESSION['journals'], function ($journal) use ($searchTag, $searchMood) {
        $matchesTag = empty($searchTag) || !empty(array_intersect(explode(',', $searchTag), $journal['tags']));
        $matchesMood = empty($searchMood) || in_array($searchMood, $journal['mood']);
        return $matchesTag && $matchesMood;
    });

    $filteredKeys = array_keys($filteredJournals); // Update to maintain original indices
}   else {
    $filteredKeys = array_keys($_SESSION['journals']); // Keep all keys if no filter is applied
}

// Sort the filteredKeys array based on the date in descending order
usort($filteredKeys, function ($a, $b) {
    $dateA = strtotime($_SESSION['journals'][$a]['date']);
    $dateB = strtotime($_SESSION['journals'][$b]['date']);
    return $dateB - $dateA; // Descending order
});

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>
    <link rel="stylesheet" href="../css/stylesheet.css" />
    <link rel="stylesheet" href="../css/responsive.css" />
    <link rel="stylesheet" href="../css/journals.css" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous" />
    <script src="../js/journals.js"></script>
</head>
<body>
    <header>
        <a href="../index.html" class="logo">Daily Journal</a>
        <div class="toggle" onclick="toggleMenu();"></div>
        <ul class="menu">
            <li class="menu-profile"><a href="../php/profile.php">Profile</a></li>
            <li class="menu-create"><a href="../php/create.php">Create</a></li>
            <li class="menu-journals"><a href="../php/journals.php">Journal</a></li>
        </ul>
    </header>
    <div class="background">
        <div class="container">
        <br><br><br><br><br><br>
            <h2>Your Journal Entries</h2><br>
            <div class="create-new">
                <a href="../php/create.php" class="btn-create">Create New Journal</a>
            </div>
            <div class="search-bar">
                <form method="GET" action="" class="search-form">
                    <input 
                        type="text" 
                        name="search_tag" 
                        placeholder="Search by tags (e.g., tag1, tag2)" 
                        value="<?php echo $searchTag; ?>" 
                        class="search-input"
                    />
                    <input 
                        type="text" 
                        name="search_mood" 
                        placeholder="Search by mood" 
                        value="<?php echo $searchMood; ?>" 
                        class="search-input"
                    />
                    <button type="submit" class="btn-search">Search</button>
                    <a href="../php/journals.php" class="btn-clear">Clear Search</a>
                </form>
            </div>



            <div class="output">
                <div class="box">
                    <?php
                    // Sort the journals by date in descending order
                    usort($filteredJournals, function ($a, $b) {
                        return strtotime($b['date']) - strtotime($a['date']);
                    });
                    if (count($filteredKeys) > 0) {
                        foreach ($filteredKeys as $originalIndex) {
                            $journal = $_SESSION['journals'][$originalIndex];
                            echo '<div class="entry">';
                            echo '<h2>' . $journal['journal_title'] . '</h2>';
                            echo '<p><span class="label">Date:</span> ' . $journal['date'] . '</p>';
                            echo '<p><span class="label">Day:</span> ' . $journal['day'] . '</p>';
                            echo '<p><span class="label">Tags:</span> ' . (empty($journal['tags']) ? 'No tags' : implode(', ', $journal['tags'])) . '</p>';
                            echo '<p><span class="label">Mood:</span> ' . (empty($journal['mood']) ? 'Not selected' : implode(', ', $journal['mood'])) . '</p>';
                            echo '<p><span class="label">Weather:</span> ' . (empty($journal['weather']) ? 'Not selected' : implode(', ', $journal['weather'])) . '</p>';
                            echo '<p><span class="label">Hours Slept:</span> ' . ($journal['hours_slept'] == '-1' ? 'Not selected' : $journal['hours_slept'] . ' hours') . '</p>';                                
                            echo '<p><span class="label">Exercise:</span> ' . $journal['exercise'] . '</p>';
                            echo '<p><span class="label">Journal Entry:<br></span> ' . $journal['entry'] . '</p>';

                            echo '<p><span class="label">Gratitude for Today:</span></p><ul>';
                            foreach ($journal['gratitude'] as $gratitude) {
                                if (!empty($gratitude)) {
                                    echo '<li>' . $gratitude . '</li>';
                                }
                            }
                            echo '</ul>';

                            echo '<p><span class="label">Tasks Accomplished:<br></span> ' . $journal['tasks'] . '</p>';
                            echo '<p><span class="label">New Learning for the Day:<br></span> ' . $journal['reflection'] . '</p>';

                            if (!empty($journal['media'])) {
                                echo '<p><span class="label">Uploaded Media:</span></p>';
                                foreach ($journal['media'] as $media) {
                                    $fileUrl = 'uploads/' . basename($media);
                                    echo '<img src="' . $fileUrl . '" alt="Uploaded image" style="width: 50%; height: auto; margin: 5px;">';
                                }
                            }

                            if (!empty($journal['embed_link'])) {
                                echo '<p><span class="label">Song of the Day:</span></p>';
                                echo '<iframe src="' . htmlspecialchars($journal['embed_link']) . '" frameborder="0" allowfullscreen></iframe>';
                            }
                            
                            
                            echo '<p><span class="label">Water Intake:</span> ' . $journal['water_intake'] . ' bottles</p>';
                            echo '<p><span class="label">Rate Your Day:</span> ' . ($journal['rate'] == '-1' ? 'Not selected' : $journal['rate'] . ' / 10') . '</p>'; 
                            echo '<a href="javascript:void(0);" class="btn-delete" onclick="showModal(' . $originalIndex . ')">Delete</a>';
                            echo '          ';
                            echo '          ';
                            echo '<a href="edit.php?index=' . $originalIndex . '" class="btn-edit">Edit</a>';
                            echo '</div>';
                        } 
                    } else {
                        echo '<p>No journal entry found.</p>';
                    }
                    ?>
                    <!-- Custom Confirmation Modal -->
                    <div id="deleteModal" class="modal">
                        <div class="modal-content">
                            <h2>Are you sure you want to delete this journal entry?</h2>
                            <div class="modal-actions">
                                <button id="confirmDelete" class="btn-confirm">Yes, Delete</button>
                                <button id="cancelDelete" class="btn-cancel">Cancel</button>
                            </div>
                        </div>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>

    <div class="footer">&copy; 2024 Ain Binti Abd Muthalib</div>

    <script src="../js/journals.js"></script>
</body>
</html>
