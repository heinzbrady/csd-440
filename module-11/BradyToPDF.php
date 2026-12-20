<?php
/*
 * Name: Brady Heinz
 * Course: CSD 440
 * Assignment: Module 11.2
 * Description: Retrieves baseball player records from
 * the Module 8 MySQL database and generates a formatted
 * PDF report containing general baseball information,
 * player statistics, a table header, and a table footer.
 */

// Include the FPDF library.
require_once __DIR__ . '/fpdf.php';

// Database connection settings.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "baseball_01";
$port = 3306;

// Connect to the database and retrieve all player records.
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli(
        $servername,
        $username,
        $password,
        $dbname,
        $port
    );

    $conn->set_charset("utf8mb4");

    // Retrieve all baseball player records in ID order.
    $sql = "SELECT player_id,
                   first_name,
                   last_name,
                   position,
                   jersey_number,
                   batting_average,
                   home_runs
            FROM baseball_players
            ORDER BY player_id";

    $result = $conn->query($sql);

} catch (mysqli_sql_exception $e) {
    http_response_code(500);

    // Log the database error and display a friendly message.
    error_log($e->getMessage());
    exit("Unable to retrieve baseball player records.");
}

// Define a custom PDF class.
class BaseballPDF extends FPDF
{
    // Display the report header on each page.
    function Header()
    {
        $this->SetFont('Arial', 'B', 18);
        $this->SetTextColor(27, 54, 93);

        $this->Cell(
            0, 10,
            'Baseball Player Database Report',
            0, 1, 'C'
        );

        $this->Ln(5);
        $this->SetTextColor(0, 0, 0);
    }

    // Display the page footer and page numbers.
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(100, 100, 100);

        $this->Cell(
            0, 10,
            'Page ' . $this->PageNo() . ' of {nb}',
            0, 0, 'C'
        );
    }

    // Display the table column headers.
    function TableHeader()
    {
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(27, 54, 93);
        $this->SetTextColor(255, 255, 255);

        $this->Cell(15, 10, 'ID', 1, 0, 'C', true);
        $this->Cell(42, 10, 'First Name', 1, 0, 'C', true);
        $this->Cell(42, 10, 'Last Name', 1, 0, 'C', true);
        $this->Cell(48, 10, 'Position', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Jersey #', 1, 0, 'C', true);
        $this->Cell(35, 10, 'Batting Avg.', 1, 0, 'C', true);
        $this->Cell(42, 10, 'Home Runs', 1, 1, 'C', true);

        // Reset the formatting for the data rows.
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', '', 10);
        $this->SetFillColor(235, 240, 245);
    }
}

// Create a landscape PDF document.
$pdf = new BaseballPDF('L', 'mm', 'Letter');

// Configure the PDF document.
$pdf->AliasNbPages();
$pdf->SetMargins(12, 10, 12);
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTitle('Baseball Player Database Report');
$pdf->SetAuthor('Brady Heinz');
$pdf->AddPage();

// Display general information about baseball.
$pdf->SetFont('Arial', 'B', 13);
$pdf->Cell(0, 8, 'About Baseball', 0, 1);

$pdf->SetFont('Arial', '', 11);

$pdf->MultiCell(
    0,
    6,
    'Baseball is a team sport played between two teams. '
    . 'Player statistics are used to evaluate individual '
    . 'performance and track accomplishments throughout '
    . 'a season. This database stores player names, '
    . 'defensive positions, jersey numbers, batting '
    . 'averages, and home run totals.'
);

$pdf->Ln(3);

$pdf->MultiCell(
    0,
    6,
    'Batting average measures how frequently a player '
    . 'records a hit during an official at-bat. Home '
    . 'runs represent hits that allow a player to score '
    . 'by completing all four bases.'
);

$pdf->Ln(6);

// Display the table title and column headers.
$pdf->SetFont('Arial', 'B', 13);
$pdf->Cell(0, 8, 'Baseball Player Records', 0, 1);

$pdf->TableHeader();

// Initialize alternating row colors.
$fill = false;

// Display all database records.
while ($row = $result->fetch_assoc()) {

    // Add another page when additional space is needed.
    if ($pdf->GetY() + 19 > $pdf->GetPageHeight() - 20) {
        $pdf->AddPage();
        $pdf->TableHeader();
    }

    // Display the player ID.
    $pdf->Cell(
        15, 9,
        $row['player_id'],
        1, 0, 'C', $fill
    );

    // Display the player's first name.
    $pdf->Cell(
        42, 9,
        $row['first_name'],
        1, 0, 'L', $fill
    );

    // Display the player's last name.
    $pdf->Cell(
        42, 9,
        $row['last_name'],
        1, 0, 'L', $fill
    );

    // Display the player's position.
    $pdf->Cell(
        48, 9,
        $row['position'],
        1, 0, 'L', $fill
    );

    // Display the player's jersey number.
    $pdf->Cell(
        30, 9,
        $row['jersey_number'],
        1, 0, 'C', $fill
    );

    // Format the batting average to three decimal places.
    $pdf->Cell(
        35, 9,
        number_format((float)$row['batting_average'], 3),
        1, 0, 'C', $fill
    );

    // Display the player's home run total.
    $pdf->Cell(
        42, 9,
        $row['home_runs'],
        1, 1, 'C', $fill
    );

    // Alternate the background color for readability.
    $fill = !$fill;
}

// Display a message if the database contains no records.
if ($result->num_rows == 0) {
    $pdf->Cell(
        254, 9,
        'No player records found.',
        1, 1, 'C'
    );
}

// Display the table footer with the total record count.
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(27, 54, 93);
$pdf->SetTextColor(255, 255, 255);

$pdf->Cell(
    254, 10,
    'Total Players: ' . $result->num_rows,
    1, 1, 'R', true
);

// Release database resources.
$result->free();
$conn->close();

// Generate and display the PDF in the browser.
$pdf->Output('I', 'BradyBaseballReport.pdf');
