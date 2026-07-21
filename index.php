<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'logbook_db';

$conn = new mysqli($db_host, $db_user, $db_pass);

if ($conn->connect_error) {
    die('Database connection failed.');
}

$conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
$conn->select_db($db_name);
$conn->set_charset('utf8mb4');

$tables = array(
    'received_documents' => "
        CREATE TABLE IF NOT EXISTS received_documents (
            id INT PRIMARY KEY AUTO_INCREMENT,
            document_no VARCHAR(255),
            date_received DATETIME,
            type_of_document VARCHAR(255),
            control_no VARCHAR(100),
            subject TEXT,
            to_person VARCHAR(255),
            released_by VARCHAR(255),
            dated DATE,
            routed_to VARCHAR(255),
            date_time_routed DATETIME,
            remarks VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ",
    'released_documents' => "
        CREATE TABLE IF NOT EXISTS released_documents (
            id INT PRIMARY KEY AUTO_INCREMENT,
            date_received DATETIME,
            office_client VARCHAR(255),
            type_of_document VARCHAR(255),
            control_no VARCHAR(100),
            purpose TEXT,
            office VARCHAR(255),
            responsible_person VARCHAR(255),
            date_time_released DATETIME,
            released_to VARCHAR(255),
            remarks VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ",
    'file_records' => "
        CREATE TABLE IF NOT EXISTS file_records (
            id INT PRIMARY KEY AUTO_INCREMENT,
            office VARCHAR(255),
            file_type VARCHAR(255),
            covered_period VARCHAR(255),
            date_time_received DATETIME,
            date_time_routed DATETIME,
            remarks VARCHAR(500),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    "
);

$officeOptions = array(
    'PGO',
    'PGO-PEDIPU',
    'PGO-TOURISM',
    'PGO-WARDEN',
    'PGO-NUTRITION',
    'PGO-POPCOM',
    'VGO',
    'OMSP',
    'OSSP',
    'PADMO',
    'PHRMO',
    'PACCO',
    'PTO',
    'PBO',
    'PASSO',
    'PPDO',
    'PGSO',
    'PPO',
    'PLO',
    'PEO',
    'OPAG',
    'PVET',
    'PFARO',
    'PENRO-LGU',
    'PSWDO',
    'PHO',
    'BHD',
    'HDH',
    'LDH',
    'LMCH',
    'CMH',
    'MadDH',
    'MarDH',
    'SMCH',
    'PDRRMO',
    'PIASO',
    'PESO'
);

$personOptions = array(
    'Orcullo, Ace R.',
    'Burgos, Theresa E.',
    'Ortiz, Joy Celiene R.',
    'Gera, Ariel A.',
    'Namalata, Domilo O.',
    'Josol, Ivy Mariel N.',
    'Juban, John Lery D.',
    'Dalura, Nelia Theresa B.',
    'Nuñez, Rosarie Mae A.',
    'Avila, Korina A.',
    'Lerog, Annabelle A.',
    'Villones, Nanita U.',
    'Valentin, Maria Guadalupe L.',
    'Quiñonez, Myrce R.',
    'Orallaneda, Lilibeth A.',
    'Barrios, Mary Beth L.',
    'Ortiz, Jenny May R.',
    'Pia, Joan Q.',
    'Mandangan, Evan Ryan C.',
    'Cosmiano, Christian Dave M.',
    'Diolan, Jayrick T.',
    'Tiempo, Jocelyn O.',
    'Dela Cruz, Kienth Stephen M.',
    'Laurente, Sarah May A.'
);


$receivedDocumentTypeOptions = array(
    'Biometric Exemption',
    'Letter of Intent to Retire',
    'Communication',
    'Designation',
    'Detail',
    'Return to Work',
    'Recall',
    'Resolution',
    'Application',
    'Reassignment',
    'Additional Work',
    'Termination',
    'Revoked',
    'Letter Intent to Resign',
    'Letter Intent to Transfer',
    'Deceased',
    'LAP',
    'IDP(OFFICE)',
    'IDP(INDIVIDUAL)',
    '201 File',
    'Statement of Salary Savings',
    'Loan Application(JO)',
    'Loan Application(PERMANENT)',
    'PAG-IBIG Loan',
    'Clearance',
    'Ordinance'
);

$releasedDocumentTypeOptions = array(
    'Loan Application(JO)',
    'Loan Application(PERMANENT)',
    'Statement of Salary Savings',
    'Resolution',
    'Ordinance',
    'Acceptance of Intent to Retire',
    'Acceptance of Intent to Resign',
    'Acceptance of Intent to Transfer',
    'Clearance',
    'Communication',
    'Certificate of Employment',
    'Medical Allowance Voucher',
    'Plantilla of Personal',
    'NOSI',
    'NOSA',
    'PDF',
    'Certificate of Leave Credits',
    'Certificate of Leave W/Out Pay',
    'Copy of Approved JO/COS',
    'Copy of Appointment',
    'Endorsement.'
);

$fileTypeOptions = array(
    'PDS-(YEAR)',
    'APPOINTMENT-(POSITION)',
    'RESOLUTION OF CONCURRENCE',
    'CERTIFICATION-(YEAR)',
    'CERTIFICATION 325-(YEAR)',
    'CERTIFICATION WAPCO-(YEAR)',
    'PDF-(POSITION)',
    'OATH OFFICE-(POSITION)',
    'ASSUMPTION TO DUTY-(POSITION)',
    'SERVICE RECORD',
    'NOSA-(YEAR)',
    'NOSI-(YEAR)',
    'SALN-(YEAR)',
    'IPCR-(YEAR)',
    'TOR',
    'MEDICAL CERTIFICATE',
    'ELIGIBILITY',
    'NBI CLEARANCE-(YEAR)',
    'OTHER RECORDS',
    'CIVIL SERVICE DECISIONS-(YEAR)'
);

foreach ($tables as $name => $sql) {
    if (!$conn->query($sql)) {
        error_log("Error creating table $name: " . $conn->error);
    }
}

function importData($conn) {
    $received = array(
        array('Memo No. 81-2026', '2026-07-20', 'BIOMETRIC EXEMPTION', 'BIO-1', 'WFH-Excuse from biometric effective July 1,2026-Dec. 31,2026', 'Emelito L.Bolonia', 'PGO', '2026-07-10', 'Sarah May Laurente', '2026-07-20 10:00:00', 'Forwarded'),
        array('Communication', '2026-07-20', 'INTENT TO RETIRE', 'COM-1', 'Effective December 31.2027- Last day of work', 'Romy C. Barrera', 'OPAG', '2026-07-19', 'Sarah May Laurente', '2026-07-20 10:30:00', 'Forwarded'),
        array('Loan Application', '2026-07-20', 'PAG-IBIG LOAN', 'PIL-1', 'For Approval', 'Alshane Angel M. Arpon', '-', '2026-07-20', 'Evan Ryan Mandangan', '2026-07-20 01:26:00', 'Acted'),
        array('Job Application', '2026-07-20', 'APPLICATION', 'APP-1', 'Intent to apply for the position Asst. Prov\'l ENR Officer', 'Xiara M. Lincuna', '-', '2026-07-17', 'Korina Avila', '2026-07-21 08:20:00', 'Forwarded'),
    );

    $released = array(
        array('2026-07-20', 'Patrick P. Pacheco', 'Certificate of Employment', 'COE-1', 'Employment', 'PASSO', 'Dr Ariel A. Gera', '2026-07-20 09:34:00', 'Joan Pia', 'Released'),
        array('2026-07-20', 'Apple Grace Espinoza', 'Plantilla of Personnel', 'POP-1', 'For the computation of the budget proposed', 'PSWDO', 'Ivy Mariel Josol', '2026-07-20 09:31:00', 'Joan Pia', 'For release'),
        array('2026-07-20', 'Elizabeth Abiñon', 'Medical Allowance Voucher', 'MAV-1', 'For Quotation', 'OSSP', 'Ace R. Orcullo', '2026-07-20 10:02:00', 'Liason Rico', 'Released by Ma\'am Jenny'),
    );

    foreach ($received as $row) {
        $stmt = $conn->prepare('INSERT INTO received_documents (document_no, date_received, type_of_document, control_no, subject, to_person, released_by, dated, routed_to, date_time_routed, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssssssss', $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6], $row[7], $row[8], $row[9], $row[10]);
        $stmt->execute();
        $stmt->close();
    }

    foreach ($released as $row) {
        $stmt = $conn->prepare('INSERT INTO released_documents (date_received, office_client, type_of_document, control_no, purpose, office, responsible_person, date_time_released, released_to, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssssssss', $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6], $row[7], $row[8], $row[9]);
        $stmt->execute();
        $stmt->close();
    }
}

function esc($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function renderOfficeOptions($officeOptions) {
    foreach ($officeOptions as $officeOption) {
        ?>
        <option value="<?php echo esc($officeOption); ?>"><?php echo esc($officeOption); ?></option>
        <?php
    }
}

function renderPersonOptions($personOptions) {
    foreach ($personOptions as $personOption) {
        ?>
        <option value="<?php echo esc($personOption); ?>"><?php echo esc($personOption); ?></option>
        <?php
    }
}

function renderReceivedDocumentTypeOptions($receivedDocumentTypeOptions) {
    foreach ($receivedDocumentTypeOptions as $documentTypeOption) {
        ?>
        <option value="<?php echo esc($documentTypeOption); ?>"><?php echo esc($documentTypeOption); ?></option>
        <?php
    }
}

function renderReleasedDocumentTypeOptions($releasedDocumentTypeOptions) {
    foreach ($releasedDocumentTypeOptions as $documentTypeOption) {
        ?>
        <option value="<?php echo esc($documentTypeOption); ?>"><?php echo esc($documentTypeOption); ?></option>
        <?php
    }
}

function renderFileTypeOptions($fileTypeOptions) {
    foreach ($fileTypeOptions as $fileTypeOption) {
        ?>
        <option value="<?php echo esc($fileTypeOption); ?>"><?php echo esc($fileTypeOption); ?></option>
        <?php
    }
}

function setFlash($type, $message) {
    $_SESSION['flash'] = array(
        'type' => $type,
        'message' => $message,
    );
}

function getFlash() {
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function normalizeDateTimeValue($value) {
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }

    return str_replace('T', ' ', $value) . ':00';
}

function normalizeDateValue($value) {
    $value = trim((string) $value);
    return $value === '' ? null : $value;
}

function redirectToPage($page, $extra = array()) {
    $params = array_merge(array('page' => $page), $extra);
    header('Location: ?' . http_build_query($params));
    exit;
}

function getRows($conn, $table, $search, $datePrefix = '', $limit = null) {
    $allowedTables = array(
        'received_documents' => array(
            'columns' => array('document_no', 'control_no', 'subject', 'to_person'),
            'date_col' => 'date_received',
            'order' => 'date_received DESC',
        ),
        'released_documents' => array(
            'columns' => array('office_client', 'control_no', 'purpose', 'office'),
            'date_col' => 'date_received',
            'order' => 'date_received DESC',
        ),
        'file_records' => array(
            'columns' => array('office', 'file_type', 'covered_period', 'remarks'),
            'date_col' => 'date_time_received',
            'order' => 'date_time_received DESC, id DESC',
        ),
    );

    if (!isset($allowedTables[$table])) {
        return array();
    }

    $config = $allowedTables[$table];
    $sql = "SELECT * FROM $table";
    $search = trim($search);

    $conditions = array();

    if ($search !== '') {
        $escapedSearch = $conn->real_escape_string($search);
        $searchConds = array();
        foreach ($config['columns'] as $column) {
            $searchConds[] = "$column LIKE '%$escapedSearch%'";
        }
        $conditions[] = '(' . implode(' OR ', $searchConds) . ')';
    }

    if ($datePrefix !== '') {
        $escapedDate = $conn->real_escape_string($datePrefix);
        $dateCol = $config['date_col'];
        $conditions[] = "$dateCol LIKE '$escapedDate%'";
    }

    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }

    $sql .= ' ORDER BY ' . $config['order'];

    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    $result = $conn->query($sql);
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : array();

    return $rows;
}

function renderReceivedTable($rows) {
    ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Document No.</th>
                    <th>Date Received</th>
                    <th>Type of Document</th>
                    <th>Control<br>No.</th>
                    <th>Subject</th>
                    <th>To</th>
                    <th>Released By /<br>From</th>
                    <th>Dated</th>
                    <th>Routed To</th>
                    <th>Date &amp; Time<br>Routed</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><strong><?php echo esc($row['document_no']); ?></strong></td>
                    <td><?php echo $row['date_received'] ? date('M d, Y', strtotime($row['date_received'])) : '-'; ?></td>
                    <td><?php echo esc($row['type_of_document']); ?></td>
                    <td><?php echo esc($row['control_no']); ?></td>
                    <td><?php echo esc($row['subject']); ?></td>
                    <td><?php echo esc($row['to_person']); ?></td>
                    <td><?php echo esc($row['released_by']); ?></td>
                    <td><?php echo $row['dated'] ? date('M d, Y', strtotime($row['dated'])) : '-'; ?></td>
                    <td><?php echo esc($row['routed_to']); ?></td>
                    <td><?php echo $row['date_time_routed'] ? date('M d, Y g:i A', strtotime($row['date_time_routed'])) : '-'; ?></td>
                    <td><?php echo esc($row['remarks']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function renderReleasedTable($rows) {
    ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date Received</th>
                    <th>Office/Client's Name</th>
                    <th>Type of Document</th>
                    <th>Control No.</th>
                    <th>Purpose</th>
                    <th>Office</th>
                    <th>Responsible Person</th>
                    <th>Date/Time Released</th>
                    <th>Released To</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo $row['date_received'] ? date('M d, Y', strtotime($row['date_received'])) : '-'; ?></td>
                    <td><strong><?php echo esc($row['office_client']); ?></strong></td>
                    <td><?php echo esc($row['type_of_document']); ?></td>
                    <td><?php echo esc($row['control_no']); ?></td>
                    <td><?php echo esc($row['purpose']); ?></td>
                    <td><?php echo esc($row['office']); ?></td>
                    <td><?php echo esc($row['responsible_person']); ?></td>
                    <td><?php echo $row['date_time_released'] ? date('M d, Y g:i A', strtotime($row['date_time_released'])) : '-'; ?></td>
                    <td><?php echo esc($row['released_to']); ?></td>
                    <td><?php echo esc($row['remarks']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

function renderFilesTable($rows) {
    ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Office</th>
                    <th>File Type</th>
                    <th>Covered Period</th>
                    <th>Date & Time Received</th>
                    <th>Date & Time Routed</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><strong><?php echo esc($row['office']); ?></strong></td>
                    <td><?php echo esc($row['file_type']); ?></td>
                    <td><?php echo esc($row['covered_period']); ?></td>
                    <td><?php echo $row['date_time_received'] ? date('M d, Y g:i A', strtotime($row['date_time_received'])) : '-'; ?></td>
                    <td><?php echo $row['date_time_routed'] ? date('M d, Y g:i A', strtotime($row['date_time_routed'])) : '-'; ?></td>
                    <td><?php echo esc($row['remarks']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// Sample data import disabled
// $count = $conn->query('SELECT COUNT(*) AS cnt FROM received_documents')->fetch_assoc();
// if ((int) $count['cnt'] === 0) {
//     importData($conn);
// }

$allowedPages = array('received', 'released', 'files');
$page = isset($_GET['page']) && in_array($_GET['page'], $allowedPages, true) ? $_GET['page'] : 'received';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$printMode = isset($_GET['print']) ? $_GET['print'] : '';
$isPrintView = in_array($printMode, array('current', 'all'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add_received') {
        $page = 'received';
        $documentNo = trim($_POST['document_no'] ?? '');
        $dateReceived = normalizeDateTimeValue($_POST['date_received'] ?? '');
        $typeOfDocument = trim($_POST['type_of_document'] ?? '');
        $controlNo = trim($_POST['control_no'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $toPerson = trim($_POST['to_person'] ?? '');
        $releasedBy = trim($_POST['released_by'] ?? '');
        $dated = normalizeDateValue($_POST['dated'] ?? '');
        $routedTo = trim($_POST['routed_to'] ?? '');
        $dateTimeRouted = normalizeDateTimeValue($_POST['date_time_routed'] ?? '');
        $remarks = trim($_POST['remarks'] ?? '');

        if ($documentNo === '' || $dateReceived === null || $typeOfDocument === '' || $controlNo === '' || $subject === '' || $toPerson === '' || $remarks === '') {
            setFlash('error', 'Please complete the required Received Documents fields.');
            redirectToPage($page);
        }

        $stmt = $conn->prepare('INSERT INTO received_documents (document_no, date_received, type_of_document, control_no, subject, to_person, released_by, dated, routed_to, date_time_routed, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssssssss', $documentNo, $dateReceived, $typeOfDocument, $controlNo, $subject, $toPerson, $releasedBy, $dated, $routedTo, $dateTimeRouted, $remarks);
        $ok = $stmt->execute();
        $stmt->close();

        setFlash($ok ? 'success' : 'error', $ok ? 'Received document entry added successfully.' : 'Unable to save the received document entry.');
        redirectToPage($page);
    }

    if ($action === 'add_released') {
        $page = 'released';
        $dateReceived = normalizeDateTimeValue($_POST['date_received'] ?? '');
        $officeClient = trim($_POST['office_client'] ?? '');
        $typeOfDocument = trim($_POST['type_of_document'] ?? '');
        $controlNo = trim($_POST['control_no'] ?? '');
        $purpose = trim($_POST['purpose'] ?? '');
        $office = trim($_POST['office'] ?? '');
        $responsiblePerson = trim($_POST['responsible_person'] ?? '');
        $dateTimeReleased = normalizeDateTimeValue($_POST['date_time_released'] ?? '');
        $releasedTo = trim($_POST['released_to'] ?? '');
        $remarks = trim($_POST['remarks'] ?? '');

        if ($dateReceived === null || $officeClient === '' || $typeOfDocument === '' || $controlNo === '' || $purpose === '' || $office === '' || $responsiblePerson === '' || $remarks === '') {
            setFlash('error', 'Please complete the required Released Documents fields.');
            redirectToPage($page);
        }

        $stmt = $conn->prepare('INSERT INTO released_documents (date_received, office_client, type_of_document, control_no, purpose, office, responsible_person, date_time_released, released_to, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssssssss', $dateReceived, $officeClient, $typeOfDocument, $controlNo, $purpose, $office, $responsiblePerson, $dateTimeReleased, $releasedTo, $remarks);
        $ok = $stmt->execute();
        $stmt->close();

        setFlash($ok ? 'success' : 'error', $ok ? 'Released document entry added successfully.' : 'Unable to save the released document entry.');
        redirectToPage($page);
    }

    if ($action === 'add_file') {
        $page = 'files';
        $office = trim($_POST['office'] ?? '');
        $fileType = trim($_POST['file_type'] ?? '');
        $coveredPeriod = trim($_POST['covered_period'] ?? '');
        $dateTimeReceived = normalizeDateTimeValue($_POST['date_time_received'] ?? '');
        $dateTimeRouted = normalizeDateTimeValue($_POST['date_time_routed'] ?? '');
        $remarks = trim($_POST['remarks'] ?? '');

        if ($office === '' || $fileType === '' || $coveredPeriod === '' || $remarks === '') {
            setFlash('error', 'Please complete the required 201 Files fields.');
            redirectToPage($page);
        }

        $stmt = $conn->prepare('INSERT INTO file_records (office, file_type, covered_period, date_time_received, date_time_routed, remarks) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssss', $office, $fileType, $coveredPeriod, $dateTimeReceived, $dateTimeRouted, $remarks);
        $ok = $stmt->execute();
        $stmt->close();

        setFlash($ok ? 'success' : 'error', $ok ? '201 file entry added successfully.' : 'Unable to save the 201 file entry.');
        redirectToPage($page);
    }

    if ($action === 'clear_received') {
        $page = 'received';
        $ok = $conn->query('DELETE FROM received_documents');
        setFlash($ok ? 'success' : 'error', $ok ? 'Received documents log cleared successfully.' : 'Unable to clear received documents log.');
        redirectToPage($page);
    }

    if ($action === 'clear_released') {
        $page = 'released';
        $ok = $conn->query('DELETE FROM released_documents');
        setFlash($ok ? 'success' : 'error', $ok ? 'Released documents log cleared successfully.' : 'Unable to clear released documents log.');
        redirectToPage($page);
    }

    if ($action === 'clear_files') {
        $page = 'files';
        $ok = $conn->query('DELETE FROM file_records');
        setFlash($ok ? 'success' : 'error', $ok ? '201 files log cleared successfully.' : 'Unable to clear 201 files log.');
        redirectToPage($page);
    }

    if ($action === 'clear_all') {
        $ok1 = $conn->query('DELETE FROM received_documents');
        $ok2 = $conn->query('DELETE FROM released_documents');
        $ok3 = $conn->query('DELETE FROM file_records');
        $ok = $ok1 && $ok2 && $ok3;
        setFlash($ok ? 'success' : 'error', $ok ? 'All logs cleared successfully.' : 'Unable to clear all logs.');
        redirectToPage($page);
    }
}

$flash = getFlash();
$defaultLimit = $isPrintView ? null : 100;

$filterYear = isset($_GET['filter_year']) ? trim($_GET['filter_year']) : '';
$filterMonth = isset($_GET['filter_month']) ? trim($_GET['filter_month']) : '';

$datePrefix = '';
if ($filterYear !== '') {
    $datePrefix = $filterYear;
    if ($filterMonth !== '') {
        $datePrefix .= '-' . $filterMonth;
    }
} elseif ($filterMonth !== '') {
    $datePrefix = date('Y') . '-' . $filterMonth;
}

$receivedRows = array();
$releasedRows = array();
$fileRows = array();

if ($printMode === 'all') {
    $receivedRows = getRows($conn, 'received_documents', '', $datePrefix, null);
    $releasedRows = getRows($conn, 'released_documents', '', $datePrefix, null);
    $fileRows = getRows($conn, 'file_records', '', $datePrefix, null);
} else {
    if ($page === 'received') {
        $receivedRows = getRows($conn, 'received_documents', $search, $datePrefix, $defaultLimit);
    } elseif ($page === 'released') {
        $releasedRows = getRows($conn, 'released_documents', $search, $datePrefix, $defaultLimit);
    } else {
        $fileRows = getRows($conn, 'file_records', $search, $datePrefix, $defaultLimit);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Logbook System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body data-print-view="<?php echo $isPrintView ? '1' : '0'; ?>">
    <div class="container">
        <div class="header screen-only">
            <h1>
                <i class="fas fa-file-alt"></i>
                Document Logbook System
            </h1>
        </div>

        <div class="print-only print-header">
            <h1 class="print-title">Document Logbook System</h1>
            <?php if ($datePrefix !== ''): ?>
            <p class="print-filter">Filtered by Date: <strong><?php echo esc($filterMonth === '' ? $filterYear : date('F Y', strtotime($datePrefix . '-01'))); ?></strong></p>
            <?php endif; ?>
            <p class="print-date">Printed on <?php echo date('F d, Y'); ?></p>
        </div>

        <?php if ($flash): ?>
        <div class="flash flash-<?php echo esc($flash['type']); ?> screen-only">
            <?php echo esc($flash['message']); ?>
        </div>
        <?php endif; ?>

        <?php if (!$isPrintView): ?>
        <div class="tabs screen-only">
            <button class="tab-btn <?php echo $page === 'received' ? 'active' : ''; ?>" onclick="navigateTo('received')">
                <i class="fas fa-inbox"></i> Received Documents
            </button>
            <button class="tab-btn <?php echo $page === 'released' ? 'active' : ''; ?>" onclick="navigateTo('released')">
                <i class="fas fa-paper-plane"></i> Released Documents
            </button>
            <button class="tab-btn <?php echo $page === 'files' ? 'active' : ''; ?>" onclick="navigateTo('files')">
                <i class="fas fa-folder"></i> 201 Files
            </button>
        </div>

        <div class="panel screen-only">
            <div class="panel-title">
                <div>
                    <h2>Search and Print</h2>
                    <p class="panel-subtitle">Search the active log, print the active tab, or print all logs in one document.</p>
                </div>
            </div>
            <form method="GET" class="search-form" style="margin-bottom: 16px; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                <input type="hidden" name="page" value="<?php echo esc($page); ?>">
                <input type="text" name="search" placeholder="Search this log..." value="<?php echo esc($search); ?>" style="flex: 1; min-width: 200px;">
                
                <select name="filter_year" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Any Year</option>
                    <?php
                    $currentYear = date('Y');
                    for ($y = $currentYear; $y >= 2020; $y--) {
                        $sel = ($filterYear == $y) ? 'selected' : '';
                        echo "<option value=\"$y\" $sel>$y</option>";
                    }
                    ?>
                </select>

                <select name="filter_month" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Any Month</option>
                    <?php
                    $months = [
                        '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
                        '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
                        '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December'
                    ];
                    foreach ($months as $mNum => $mName) {
                        $sel = ($filterMonth === $mNum) ? 'selected' : '';
                        echo "<option value=\"$mNum\" $sel>$mName</option>";
                    }
                    ?>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a class="btn-link" href="?page=<?php echo esc($page); ?>" style="margin-right: auto;">
                    <i class="fas fa-times"></i> Clear
                </a>
                <button type="submit" name="print" value="current" class="btn btn-success" formtarget="_blank">
                    <i class="fas fa-print"></i> Print This Log
                </button>
                <button type="submit" name="print" value="all" class="btn btn-secondary" formtarget="_blank">
                    <i class="fas fa-print"></i> Print All Logs
                </button>
            </form>
            <form method="POST" style="display: flex; justify-content: flex-end;">
                <input type="hidden" name="action" value="clear_all">
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to clear ALL logs? This action cannot be undone.');">
                    <i class="fas fa-trash-alt"></i> Clear All Logs
                </button>
            </form>
        </div>

        <div class="panel screen-only">
            <div class="panel-title">
                <div>
                    <?php if ($page === 'received'): ?>
                    <h2>Add Received Document</h2>
                    <p class="panel-subtitle">Save a new received document entry to the logbook.</p>
                    <?php elseif ($page === 'released'): ?>
                    <h2>Add Released Document</h2>
                    <p class="panel-subtitle">Save a new released document entry to the logbook.</p>
                    <?php else: ?>
                    <h2>Add 201 File Entry</h2>
                    <p class="panel-subtitle">Save a new 201 file record to the logbook.</p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($page === 'received'): ?>
            <form method="POST" class="grid-form">
                <input type="hidden" name="action" value="add_received">
                <div class="field">
                    <label for="document_no">Document No. *</label>
                    <input id="document_no" name="document_no" type="text" required>
                </div>
                <div class="field">
                    <label for="date_received">Date Received *</label>
                    <input id="date_received" name="date_received" type="datetime-local" required>
                </div>
                <div class="field">
                    <label for="type_of_document">Type of Document *</label>
                    <select id="type_of_document" name="type_of_document" required>
                        <option value="">Select document type</option>
                        <?php renderReceivedDocumentTypeOptions($receivedDocumentTypeOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="control_no">Control No. *</label>
                    <input id="control_no" name="control_no" type="text" required>
                </div>
                <div class="field full">
                    <label for="subject">Subject *</label>
                    <textarea id="subject" name="subject" required></textarea>
                </div>
                <div class="field">
                    <label for="to_person">To *</label>
                    <select id="to_person" name="to_person" required>
                        <option value="">Select person</option>
                        <?php renderPersonOptions($personOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="released_by">Office / Released By</label>
                    <select id="released_by" name="released_by">
                        <option value="">Select office</option>
                        <?php renderOfficeOptions($officeOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="dated">Dated</label>
                    <input id="dated" name="dated" type="date">
                </div>
                <div class="field">
                    <label for="routed_to">Routed To</label>
                    <select id="routed_to" name="routed_to">
                        <option value="">Select person</option>
                        <?php renderPersonOptions($personOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="date_time_routed">Date & Time Routed</label>
                    <input id="date_time_routed" name="date_time_routed" type="datetime-local">
                </div>
                <div class="field">
                    <label for="remarks">Remarks *</label>
                    <input id="remarks" name="remarks" type="text" required>
                </div>
                <div class="field full">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Received Entry
                    </button>
                </div>
            </form>
            <?php elseif ($page === 'released'): ?>
            <form method="POST" class="grid-form">
                <input type="hidden" name="action" value="add_released">
                <div class="field">
                    <label for="released_date_received">Date Received *</label>
                    <input id="released_date_received" name="date_received" type="datetime-local" required>
                </div>
                <div class="field">
                    <label for="office_client">Client/Office *</label>
                    <input id="office_client" name="office_client" type="text" required>
                </div>
                <div class="field">
                    <label for="released_type_of_document">Type of Document *</label>
                    <select id="released_type_of_document" name="type_of_document" required>
                        <option value="">Select document type</option>
                        <?php renderReleasedDocumentTypeOptions($releasedDocumentTypeOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="released_control_no">Control No. *</label>
                    <input id="released_control_no" name="control_no" type="text" required>
                </div>
                <div class="field full">
                    <label for="purpose">Purpose *</label>
                    <textarea id="purpose" name="purpose" required></textarea>
                </div>
                <div class="field">
                    <label for="office">Office *</label>
                    <select id="office" name="office" required>
                        <option value="">Select office</option>
                        <?php renderOfficeOptions($officeOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="responsible_person">Responsible Person *</label>
                    <select id="responsible_person" name="responsible_person" required>
                        <option value="">Select person</option>
                        <?php renderPersonOptions($personOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="date_time_released">Date & Time Released</label>
                    <input id="date_time_released" name="date_time_released" type="datetime-local">
                </div>
                <div class="field">
                    <label for="released_to">Released To</label>
                    <select id="released_to" name="released_to">
                        <option value="">Select person</option>
                        <?php renderPersonOptions($personOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="released_remarks">Remarks *</label>
                    <input id="released_remarks" name="remarks" type="text" required>
                </div>
                <div class="field full">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add Released Entry
                    </button>
                </div>
            </form>
            <?php else: ?>
            <form method="POST" class="grid-form">
                <input type="hidden" name="action" value="add_file">
                <div class="field">
                    <label for="file_office">Office *</label>
                    <select id="file_office" name="office" required>
                        <option value="">Select office</option>
                        <?php renderOfficeOptions($officeOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="file_type">File Type *</label>
                    <select id="file_type" name="file_type" required>
                        <option value="">Select file type</option>
                        <?php renderFileTypeOptions($fileTypeOptions); ?>
                    </select>
                </div>
                <div class="field">
                    <label for="covered_period">Covered Period *</label>
                    <input id="covered_period" name="covered_period" type="text" required>
                </div>
                <div class="field">
                    <label for="date_time_received_file">Date & Time Received</label>
                    <input id="date_time_received_file" name="date_time_received" type="datetime-local">
                </div>
                <div class="field">
                    <label for="date_time_routed_file">Date & Time Routed</label>
                    <input id="date_time_routed_file" name="date_time_routed" type="datetime-local">
                </div>
                <div class="field full">
                    <label for="file_remarks">Remarks *</label>
                    <textarea id="file_remarks" name="remarks" required></textarea>
                </div>
                <div class="field full">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add 201 File Entry
                    </button>
                </div>
            </form>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($printMode === 'all' || $page === 'received'): ?>
        <div class="table-section">
            <div class="section-heading">
                <div>
                    <h3>Received Documents Log</h3>
                    <div class="section-meta"><?php echo count($receivedRows); ?> record(s)</div>
                </div>
                <?php if (!$isPrintView): ?>
                <form method="POST">
                    <input type="hidden" name="action" value="clear_received">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to clear all received documents? This action cannot be undone.');">
                        <i class="fas fa-trash-alt"></i> Clear This Log
                    </button>
                </form>
                <?php endif; ?>
            </div>
            <?php if (!empty($receivedRows)): ?>
                <?php renderReceivedTable($receivedRows); ?>
            <?php else: ?>
            <div class="no-results">
                <p>No received documents found.</p>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($printMode === 'all' || $page === 'released'): ?>
        <div class="table-section">
            <div class="section-heading">
                <div>
                    <h3>Released Documents Log</h3>
                    <div class="section-meta"><?php echo count($releasedRows); ?> record(s)</div>
                </div>
                <?php if (!$isPrintView): ?>
                <form method="POST">
                    <input type="hidden" name="action" value="clear_released">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to clear all released documents? This action cannot be undone.');">
                        <i class="fas fa-trash-alt"></i> Clear This Log
                    </button>
                </form>
                <?php endif; ?>
            </div>
            <?php if (!empty($releasedRows)): ?>
                <?php renderReleasedTable($releasedRows); ?>
            <?php else: ?>
            <div class="no-results">
                <p>No released documents found.</p>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($printMode === 'all' || $page === 'files'): ?>
        <div class="table-section">
            <div class="section-heading">
                <div>
                    <h3>201 Files Log</h3>
                    <div class="section-meta"><?php echo count($fileRows); ?> record(s)</div>
                </div>
                <?php if (!$isPrintView): ?>
                <form method="POST">
                    <input type="hidden" name="action" value="clear_files">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to clear all 201 files? This action cannot be undone.');">
                        <i class="fas fa-trash-alt"></i> Clear This Log
                    </button>
                </form>
                <?php endif; ?>
            </div>
            <?php if (!empty($fileRows)): ?>
                <?php renderFilesTable($fileRows); ?>
            <?php else: ?>
            <div class="no-results">
                <p>No 201 file records found.</p>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (!$isPrintView): ?>
        <div class="panel screen-only">
            <p class="print-note">Use "Print This Log" to print the active tab with its current search filter, or "Print All Logs" to print all received, released, and 201 file records together.</p>
        </div>
        <?php endif; ?>

        <div class="footer screen-only">
            <p>&copy; 2026 Document Logbook System. All rights reserved.</p>
        </div>
    </div>

    <script src="app.js"></script>
</body>
</html>
