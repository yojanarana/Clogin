<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Log Book</title>
    <link rel="stylesheet" href="Addetails.css">
</head>
<body>

    <header class="top-bar">
        <h2 class="title">📘 Student Log Book</h2>
        <a href="CStudentLogbook.php" class="cancel-btn">Cancel</a>
    </header>

    <div class="container">
        <div class="card">
            <h3>New Log Entry</h3>

            <form id="logForm">
                <div class="row">
                    <div class="input-group">
                        <label>Date</label>
                        <input type="date" id="dateInput" required>
                    </div>

                    <div class="input-group">
                        <label>Hours</label>
                        <input type="number" id="hoursInput" placeholder="Hours spent" min="1" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Activity</label>
                    <input type="text" id="activityInput" placeholder="Activity name" required>
                </div>

                <div class="input-group">
                    <label>Description</label>
                    <textarea id="descInput" placeholder="Describe the activity..." required></textarea>
                </div>

                <div class="input-group">
                    <label>Status</label>
                    <select id="statusInput">
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                        <option value="In Progress">In Progress</option>
                    </select>
                </div>

                <button type="submit" class="save-btn">Save Entry</button>
            </form>
        </div>

        <h3 class="list-title">Saved Log Entries</h3>
        <div id="entryList"></div>
    </div>

<script src="Addetails.js"></script>
</body>
</html>
