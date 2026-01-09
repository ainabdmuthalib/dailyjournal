<?php
session_start();

// Ensure the journal entry exists and the index is valid
if (!isset($_SESSION['journals']) || !isset($_GET['index'])) {
    header("Location: journals.php");
    exit;
}

$index = (int)$_GET['index'];
if (!isset($_SESSION['journals'][$index])) {
    header("Location: journals.php");
    exit;
}

// Fetch the journal entry
$journal = $_SESSION['journals'][$index];

// Server-side validation on form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $journal_title = trim($_POST['journal_title'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $entry = trim($_POST['entry'] ?? '');

    // Validate required fields
    if (empty($journal_title) || empty($date) || empty($entry)) {
        echo "<script>alert('Title, Date, and Entry fields are required. Please go back and fill them in.');</script>";
        exit;
    }

    // Process and update journal entry
    $_SESSION['journals'][$index] = [
        'journal_title' => $journal_title,
        'date' => $date,
        'entry' => $entry,
        // Add other fields as needed
    ];

    // Redirect back to journals list
    header("Location: journals.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Journal</title>
    <link rel="stylesheet" href="../css/stylesheet.css" />
    <link rel="stylesheet" href="../css/responsive.css" />
    <link rel="stylesheet" href="../css/create.css" />
    <link
      rel="stylesheet"
      href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
      integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <header>
      <a href="../index.html" class="logo">Daily Journal</a>
      <div class="toggle" onclick="toggleMenu();"></div>
      <ul class="menu">
        <li><a href="../php/profile.php">Profile</a></li>
        <li><a href="../php/create.php">Create</a></li>
        <li><a href="../php/journals.php">Journal</a></li>
      </ul>
    </header>
    <div class="journal">
        <div class="journalForm">
        <br><br><br><br>
        <h1>Edit Journal</h1><br>
        <form action="../php/journals.php?index=<?php echo $index; ?>" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
            <label class="journal-label" for="journal_title">Title</label>
            <input type="text" id="journal_title" name="journal_title" class="input-field" placeholder="Enter journal title" value="<?php echo htmlspecialchars($journal['journal_title']); ?>"><br>

            <label class="journal-label" for="date">Date</label>
            <input type="date" id="date" name="date" class="date" onchange="updateDay()" value="<?php echo htmlspecialchars($journal['date']); ?>"><br>

            <label class="journal-label" for="day">Day</label>
            <select id="day" name="day" class="input-field" readonly>
                <option value="<?php echo htmlspecialchars($journal['day']); ?>"><?php echo htmlspecialchars($journal['day']); ?></option>
            </select><br>

            <label class="journal-label" for="tags">Tags</label>
            <div id="tag-container" class="tag-input">
                <input type="text" id="tag-input" placeholder="Enter a tag and press Enter">
                <div id="tag-list">
                    <?php foreach ($journal['tags'] as $tag): ?>
                        <span class="tag">
                            <?php echo htmlspecialchars($tag); ?>
                            <span class="remove-tag" onclick="removeTag(this)">&times;</span>
                        </span>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="tags" id="tags-hidden" value="<?php echo htmlspecialchars(implode(',', $journal['tags'])); ?>">
            </div>
            <br>


            <label class="journal-label" for="mood">Mood</label>
            <div class="checkbox-group" id="mood">
                <?php foreach (['happy', 'sad', 'excited', 'tired', 'neutral'] as $mood): ?>
                    <input type="checkbox" id="mood_<?php echo $mood; ?>" name="mood[]" value="<?php echo $mood; ?>" <?php echo in_array($mood, $journal['mood']) ? 'checked' : ''; ?>>
                    <label for="mood_<?php echo $mood; ?>"><?php echo ucfirst($mood); ?></label><br>
                <?php endforeach; ?>
            </div><br>

            <label class="journal-label" for="weather">Weather</label>
            <div class="checkbox-group" id="weather">
                <?php foreach (['sunny', 'rainy', 'cloudy', 'stormy', 'snowy'] as $weather): ?>
                    <input type="checkbox" id="weather_<?php echo $weather; ?>" name="weather[]" value="<?php echo $weather; ?>" <?php echo in_array($weather, $journal['weather']) ? 'checked' : ''; ?>>
                    <label for="weather_<?php echo $weather; ?>"><?php echo ucfirst($weather); ?></label><br>
                <?php endforeach; ?>
            </div><br>

            <label class="journal-label" for="hours_slept">Hours Slept</label>
            <input type="range" id="hours_slept" name="hours_slept" class="slider" min="0" max="24" step="1" value="<?php echo htmlspecialchars($journal['hours_slept']); ?>" oninput="updateSliderValue('hoursSleptValue', this.value)">
            <div id="hoursSleptValue" class="slider-value"><?php echo htmlspecialchars($journal['hours_slept']); ?></div><br>

            <label class="journal-label" for="exercise">Exercise</label>
            <select id="exercise" name="exercise">
                <option value="">Select an exercise level</option>
                <option value="none" <?php echo $journal['exercise'] === 'none' ? 'selected' : ''; ?>>None</option>
                <option value="light" <?php echo $journal['exercise'] === 'light' ? 'selected' : ''; ?>>Light</option>
                <option value="moderate" <?php echo $journal['exercise'] === 'moderate' ? 'selected' : ''; ?>>Moderate</option>
                <option value="intense" <?php echo $journal['exercise'] === 'intense' ? 'selected' : ''; ?>>Intense</option>
            </select><br>

            <label class="journal-label" for="entry">Details of the Day</label>
            <div class="description">
                <textarea id="entry" name="entry" placeholder="Write your thoughts here..."><?php echo htmlspecialchars($journal['entry']); ?></textarea>
            </div>

            <label class="journal-label">Gratitude for Today</label>
            <div id="gratitude-container">
                <?php foreach ($journal['gratitude'] as $gratitude): ?>
                    <input type="text" name="gratitude[]" class="input-field" value="<?php echo htmlspecialchars($gratitude); ?>"><br>
                <?php endforeach; ?>
            </div>

            <label class="journal-label" for="tasks">Tasks Accomplished</label>
            <div class="description">
                <textarea id="tasks" name="tasks" placeholder="List your tasks..." rows="3"><?php echo htmlspecialchars($journal['tasks']); ?></textarea>
            </div>

            <label class="journal-label" for="reflection">New Learning for the Day</label>
            <div class="description">
                <textarea id="reflection" name="reflection" placeholder="Reflect on your day..." rows="3"><?php echo htmlspecialchars($journal['reflection']); ?></textarea>
            </div>

            <label class="journal-label">Current Uploaded Images</label>
                <div class="uploaded-images">
                    <?php if (!empty($journal['media'])): ?>
                        <?php foreach ($journal['media'] as $media): ?>
                            <img src="<?php echo htmlspecialchars($media); ?>" alt="Uploaded Image" style="width: 100px; height: auto; margin: 5px;">
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No images uploaded yet.</p>
                    <?php endif; ?>
                </div><br>
            <label class="journal-label" for="media">Add New Image</label>
            <input type="file" id="media" name="media[]" class="input-field" accept="image/*" multiple><br>


            <label class="journal-label" for="embed_link">Song of the day</label>
            <input type="url" id="embed_link" name="embed_link" class="input-field" value="<?php echo htmlspecialchars($journal['embed_link']); ?>"><br>
            
            <label class="journal-label" for="water_intake">Water Intake</label>
            <div class="water-intake-container" id="water-intake">
                <img src="../img/bottle-icon.png" alt="Bottle 1" class="water-bottle" onclick="incrementWaterIntake(1)">
                <img src="../img/bottle-icon.png" alt="Bottle 2" class="water-bottle" onclick="incrementWaterIntake(2)">
                <img src="../img/bottle-icon.png" alt="Bottle 3" class="water-bottle" onclick="incrementWaterIntake(3)">
                <img src="../img/bottle-icon.png" alt="Bottle 4" class="water-bottle" onclick="incrementWaterIntake(4)">
                <img src="../img/bottle-icon.png" alt="Bottle 5" class="water-bottle" onclick="incrementWaterIntake(5)">
                <img src="../img/bottle-icon.png" alt="Bottle 6" class="water-bottle" onclick="incrementWaterIntake(6)">
                <img src="../img/bottle-icon.png" alt="Bottle 7" class="water-bottle" onclick="incrementWaterIntake(7)">
                <img src="../img/bottle-icon.png" alt="Bottle 8" class="water-bottle" onclick="incrementWaterIntake(8)">
            </div>
            <input type="hidden" id="water_intake" name="water_intake" value="<?php echo htmlspecialchars($journal['water_intake']); ?>"><br>
            <div id="waterIntakeValue"><?php echo htmlspecialchars($journal['water_intake']); ?> bottle</div>
            
            <label class="journal-label" for="rate">Rate Your Day</label>
            <input type="range" id="rate" name="rate" class="slider" min="0" max="10" step="1" value="<?php echo htmlspecialchars($journal['rate']); ?>" oninput="updateSliderValue('rateValue', this.value)">
            <div id="rateValue" class="slider-value"><?php echo htmlspecialchars($journal['rate']); ?></div><br>

            <button type="submit" class="save">Update</button>
        </form>
        </div>
    </div>

    <div class="footer">&copy; 2024 Ain Binti Abd Muthalib</div>

    <script src="../js/edit.js"></script>

  </body>
</html>
