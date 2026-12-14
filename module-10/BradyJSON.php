
<!DOCTYPE html>
<html lang="en">
<!--
    Author: Brady Heinz
    Course: CSD 440
    Assignment: Module 10.2
    Description: Collects baseball player information
    and submits the data for conversion to JSON.
-->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Baseball Player JSON Form</title>

    <style>
        body {
            font: 16px Arial, sans-serif;
            background: #eef2f5;
            color: #203047;
            margin: 0;
            padding: 24px;
        }

        main {
            max-width: 680px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin: 14px 0 5px;
            font-weight: bold;
        }

        /* Identify required fields with a red asterisk. */
        .required {
            color: #c00000;
            font-weight: bold;
        }

        input:not([type="radio"]),
        select {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #aab5c2;
            border-radius: 4px;
            font: inherit;
        }

        fieldset {
            margin: 18px 0;
            border: 1px solid #aab5c2;
        }

        fieldset label {
            display: inline-block;
            margin: 8px 12px 8px 0;
            font-weight: normal;
        }

        legend {
            font-weight: bold;
        }

        button {
            background: #173b62;
            color: white;
            border: 0;
            padding: 12px 20px;
            border-radius: 5px;
            font: inherit;
            cursor: pointer;
        }

        button:hover {
            background: #102b48;
        }
    </style>
</head>

<body>
<main>

    <h1>Baseball Player JSON Form</h1>

    <p>Enter all ten fields to create a JSON player record.</p>

    <p>
        Fields marked with a
        <span class="required">*</span>
        are required.
    </p>

    <!-- Submit player information to the PHP response page. -->
    <form action="BradyJSONResponse.php" method="post">

        <!-- First Name -->
        <label for="firstName">
            First Name <span class="required">*</span>
        </label>
        <input type="text"
               id="firstName"
               name="firstName"
               maxlength="100"
               required>

        <!-- Last Name -->
        <label for="lastName">
            Last Name <span class="required">*</span>
        </label>
        <input type="text"
               id="lastName"
               name="lastName"
               maxlength="100"
               required>

        <!-- Team Name -->
        <label for="teamName">
            Team Name <span class="required">*</span>
        </label>
        <input type="text"
               id="teamName"
               name="teamName"
               maxlength="100"
               required>

        <!-- Jersey Number -->
        <label for="jerseyNumber">
            Jersey Number <span class="required">*</span>
        </label>
        <input type="number"
               id="jerseyNumber"
               name="jerseyNumber"
               min="0"
               max="99"
               required>

        <!-- Player Position -->
        <label for="position">
            Position <span class="required">*</span>
        </label>
        <select id="position" name="position" required>
            <option value="">Select a position</option>
            <option>Pitcher</option>
            <option>Catcher</option>
            <option>First Base</option>
            <option>Second Base</option>
            <option>Third Base</option>
            <option>Shortstop</option>
            <option>Outfield</option>
            <option>Designated Hitter</option>
        </select>

        <!-- Date of Birth cannot be a future date. -->
        <label for="dateOfBirth">
            Date of Birth <span class="required">*</span>
        </label>
        <input type="date"
               id="dateOfBirth"
               name="dateOfBirth"
               max="<?= date('Y-m-d') ?>"
               required>

        <!-- Batting Average must be between 0 and 1. -->
        <label for="battingAverage">
            Batting Average (0 to 1)
            <span class="required">*</span>
        </label>
        <input type="number"
               id="battingAverage"
               name="battingAverage"
               min="0"
               max="1"
               step="0.001"
               required>

        <!-- Home Runs -->
        <label for="homeRuns">
            Home Runs <span class="required">*</span>
        </label>
        <input type="number"
               id="homeRuns"
               name="homeRuns"
               min="0"
               max="10000"
               required>

        <!-- Batting Hand radio button group. -->
        <fieldset>
            <legend>
                Batting Hand <span class="required">*</span>
            </legend>

            <label>
                <input type="radio"
                       name="battingHand"
                       value="Right"
                       required>
                Right
            </label>

            <label>
                <input type="radio"
                       name="battingHand"
                       value="Left"
                       required>
                Left
            </label>

            <label>
                <input type="radio"
                       name="battingHand"
                       value="Switch"
                       required>
                Switch
            </label>
        </fieldset>

        <!-- Active Player radio button group. -->
        <fieldset>
            <legend>
                Active Player <span class="required">*</span>
            </legend>

            <label>
                <input type="radio"
                       name="activePlayer"
                       value="yes"
                       required>
                Yes
            </label>

            <label>
                <input type="radio"
                       name="activePlayer"
                       value="no"
                       required>
                No
            </label>
        </fieldset>

        <!-- Submit the completed form. -->
        <button type="submit">Generate JSON</button>

    </form>

</main>
</body>
</html>
