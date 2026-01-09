
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Journal</title>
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
        <li class="menu-profile"><a href="../php/profile.php">Profile</a></li>
        <li class="menu-create"><a href="../php/create.php">Create</a></li>
        <li class="menu-journals"><a href="../php/journals.php">Journal</a></li>
      </ul>
    </header>
    <div class="journal">
        <div class="journalForm">
        <br><br><br><br>
        <h1>Create Journal</h1><br>
        <form action="../php/journals.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
            <label class="journal-label" for="journal_title">Title</label>
            <input type="text" id="journal_title" name="journal_title" class="input-field" placeholder="Enter journal title"><br>

            <label class="journal-label" for="date">Date</label>
            <input type="date" id="date" name="date" class="date"  onchange="updateDay()"><br>

            <label class="journal-label" for="day">Day</label>
            <select id="day" name="day" class="input-field" readonly>
                <option value="" selected>Choose a date first</option>
            </select><br>

            <label class="journal-label" for="tags">Tags</label>
            <div id="tag-container" class="tag-input" >
                <input type="text" id="tag-input" placeholder="Enter a tag and press Enter">
                <input type="hidden" name="tags" id="tags-hidden">
            </div>
            <div id="tag-list"></div>
            <br>


            <label class="journal-label" for="mood">Mood</label>
            <div class="checkbox-group" id="mood">
                <input type="checkbox" id="mood_happy" name="mood[]" value="happy">
                <label for="mood_happy">Happy</label><br>
                <input type="checkbox" id="mood_sad" name="mood[]" value="sad">
                <label for="mood_sad">Sad</label><br>
                <input type="checkbox" id="mood_excited" name="mood[]" value="excited">
                <label for="mood_excited">Excited</label><br>
                <input type="checkbox" id="mood_tired" name="mood[]" value="tired">
                <label for="mood_tired">Tired</label><br>
                <input type="checkbox" id="mood_neutral" name="mood[]" value="neutral">
                <label for="mood_neutral">Neutral</label><br>
            </div><br>

            <label class="journal-label" for="weather">Weather</label>
            <div class="checkbox-group" id="weather">
                <input type="checkbox" id="weather_sunny" name="weather[]" value="sunny">
                <label for="weather_sunny">Sunny</label><br>
                <input type="checkbox" id="weather_rainy" name="weather[]" value="rainy">
                <label for="weather_rainy">Rainy</label><br>
                <input type="checkbox" id="weather_cloudy" name="weather[]" value="cloudy">
                <label for="weather_cloudy">Cloudy</label><br>
                <input type="checkbox" id="weather_stormy" name="weather[]" value="stormy">
                <label for="weather_stormy">Stormy</label><br>
                <input type="checkbox" id="weather_snowy" name="weather[]" value="snowy">
                <label for="weather_snowy">Snowy</label><br>
            </div><br>

            <label class="journal-label" for="hours_slept">Hours Slept</label>
            <input type="range" id="hours_slept" name="hours_slept" class="slider" min="0" max="24" step="1" value="-1" oninput="updateSliderValue('hoursSleptValue', this.value)" >
            <div id="hoursSleptValue" class="slider-value">0</div><br>

            <label class="journal-label" for="exercise">Exercise </label>
            <select id="exercise" name="exercise" >
                <option value="">Select an exercise level</option>
                <option value="none">None</option>
                <option value="light">Light</option>
                <option value="moderate">Moderate</option>
                <option value="intense">Intense</option>
            </select><br>

            <label class="journal-label" for="entry">Details of the Day</label>
            <div class="description">
            <textarea id="entry" name="entry" placeholder="Write your thoughts here..." ></textarea>
            </div>

            <label class="journal-label">Gratitude for Today</label>
            <div id="gratitude-container">
                <input type="text" name="gratitude[]" class="input-field" placeholder="Something you are grateful for"><br>
                <input type="text" name="gratitude[]" class="input-field" placeholder="Something you are grateful for"><br>
                <input type="text" name="gratitude[]" class="input-field" placeholder="Something you are grateful for"><br>
                <input type="text" name="gratitude[]" class="input-field" placeholder="Something you are grateful for"><br>
                <input type="text" name="gratitude[]" class="input-field" placeholder="Something you are grateful for"><br>
            </div>

            <label class="journal-label" for="tasks">Tasks Accomplished</label>
            <div class="description">
                <textarea id="tasks" name="tasks" placeholder="List your tasks..." rows="3" ></textarea>
            </div>

            <label class="journal-label" for="reflection">New Learning for the Day</label>
            <div class="description">
                <textarea id="reflection" name="reflection" placeholder="Reflect on your day..." rows="3" ></textarea>
            </div>

            <label class="journal-label" for="media">Upload Image</label>
            <input type="file" id="media" name="media[]" class="input-field" accept="image/*" multiple><br>

            <label class="journal-label" for="embed_link">Song of the day</label>
            <input type="url" id="embed_link" name="embed_link" class="input-field" placeholder="Paste a Youtube link of today's song"><br>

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
            <input type="hidden" id="water_intake" name="water_intake" value="0"><br>
            <div class="waterIntakeValue" id="waterIntakeValue">0</div><br>

            <label class="journal-label" for="rate">Rate Your Day</label>
            <input type="range" id="rate" name="rate" class="slider" min="0" max="10" step="1" value="0" oninput="updateSliderValue('rateValue', this.value)">
            <div id="rateValue" class="slider-value">0</div><br>

            <button type="submit" class="save">Submit</button>
        </form>
        </div>
    </div>
    
    <div class="footer">&copy; 2024 Ain Binti Abd Muthalib</div>

    <div class="error-popup" id="error-popup">
    <div class="message" id="error-message">An error occurred!</div>
    <div class="button-container">
        <button onclick="closeErrorPopup()">Close</button>
    </div>
    </div>

    <script src="../js/create.js"></script>

</body>
</html>