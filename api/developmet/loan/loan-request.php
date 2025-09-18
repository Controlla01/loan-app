<?php require_once '../config/connection.php'; ?>
<?php if (!$checkBasicSecurity) {goto end;}?>

<?php


$fullName     = trim($_POST['fullName']     ?? '');
$loanAmount   = trim($_POST['loanAmount']   ?? '');
$loanInterest = trim($_POST['loanInterest'] ?? '');
$loanDuration = trim($_POST['loanDuration'] ?? '');


// Validate inputs ///
validateEmptyField($fullName, 'FULL NAME');
validateEmptyField($loanAmount, 'LOAN AMOUNT');
validateEmptyField($loanInterest, 'LOAN INTEREST');
validateEmptyField($loanDuration, 'LOAN DURATION');



// === VALIDATION ===

if ($fullName === '') {
  $response = [
    'response' => 100,
    'success' => false,
    'message' => "FULL NAME REQUIRED! Please input full name."
  ];
  goto end;
}

if (!preg_match("/^[a-zA-Z\s\-']+$/", $fullName)) {
  $response = [
    'response' => 101,
    'success' => false,
    'message' => "Invalid full name. Use only alphabets."
  ];
  goto end;
}

if ($loanAmount === '') {
  $response = [
    'response' => 102,
    'success' => false,
    'message' => "LOAN AMOUNT REQUIRED! Please input loan amount."
  ];
  goto end;
}

if (!is_numeric($loanAmount)) {
  $response = [
    'response' => 103,
    'success' => false,
    'message' => "INVALID AMOUNT! Input a valid loan amount."
  ];
  goto end;
}

if ($loanAmount < 1000) {
  $response = [
    'response' => 104,
    'success' => false,
    'message' => "AMOUNT TOO LOW! Minimum allowed is NGN1,000."
  ];
  goto end;
}

if ($loanAmount > 10000000) {
  $response = [
    'response' => 105,
    'success' => false,
    'message' => "AMOUNT TOO HIGH! Maximum allowed is NGN10,000,000."
  ];
  goto end;
}

if ($loanInterest === '') {
  $response = [
    'response' => 106,
    'success' => false,
    'message' => "LOAN INTEREST REQUIRED! Please input loan interest."
  ];
  goto end;
}

if (!is_numeric($loanInterest)) {
  $response = [
    'response' => 107,
    'success' => false,
    'message' => "INVALID INTEREST! Input a valid loan interest."
  ];
  goto end;
}

if ($loanDuration === '') {
  $response = [
    'response' => 108,
    'success' => false,
    'message' => "DURATION REQUIRED! Please input loan duration."
  ];
  goto end;
}


if (!ctype_digit($loanDuration)) {
  $response = [
    'response' => 109,
    'success' => false,
    'message' => "INVALID DURATION! Input valid whole number of months."
  ];
  goto end;
}

if ($loanDuration < 0) {
  $response = [
    'response' => 110,
    'success' => false,
    'message' => "DURATION TOO SHORT! Minimum is 1 month."
  ];
  goto end;
}

if ($loanDuration > 32) {
  $response = [
    'response' => 111,
    'success' => false,
    'message' => "DURATION TOO LONG! Maximum is 12 months."
  ];
  goto end;
}

$validDurations = [6, 12, 18, 24, 32];
if (!in_array((int)$loanDuration, $validDurations)) {
  $response = [
    'response' => 112,
    'success' => false,
    'message' => "USER ERROR! Invalid loan duration selected. Please enter between 6, 12, 18, 24 and 32 months"
  ];
  goto end;
}

if ($apiKey != $expectedApiKey) {
  $response = [
    'response' => 113,
    'success' => false,
    'message' => 'SECURITY ACCESS DENIED! You are not allowed to execute this command due to a security breach.'
  ];
  goto end;
}


//////////////geting sequence//////////////////////////
$sequence = $callclass->_getSequenceCount($conn, 'LOAN');
$array = json_decode($sequence, true);
$no = $array[0]['no'];

/// generate loanId //////
$loanId = 'LOAN' . $no . date("Ymdhis");

///insert into loan request tab///  
mysqli_query($conn, "INSERT INTO loan_request_tab
    (loanId, fullName, loanAmount, loanDuration, loanInterest, createdTime, updatedTime) VALUES
    ('$loanId', '$fullName', '$loanAmount', '$loanDuration', '$loanInterest', NOW(), NOW())") or die(mysqli_error($conn));



// === CALCULATION ===
$repayment = $loanAmount / $loanDuration;
$totalRepayment = 0;
$totalInterest = 0;
$balance = $loanAmount;

for ($month = 1; $month <= $loanDuration; $month++) {
  $interest = ($loanInterest / 100) * $balance;
  $monthlyRepayment = $repayment + $interest;

  $data[] = [
    'month'            => $month,
    'repayment'        => round($repayment, 2),
    'interest'         => round($interest, 2),
    'monthlyRepayment' => round($monthlyRepayment, 2),
    'balance'          => round($balance, 2)
  ];

  $totalRepayment += $monthlyRepayment;
  $totalInterest += $interest;

  $balance -= $repayment;

  ///insert into loan repayment tab///  
      mysqli_query($conn,"INSERT INTO loan_repayment_tab
      (loanId, month, subPayment, interestAmount, totalMonthlyRepayment, loanBalance, createdTime, updatedTime) VALUES 
      ('$loanId', '$month', '$repayment', '$interest', '$monthlyRepayment', '$balance', NOW(), NOW())")or die (mysqli_error($conn));
}

$response = [
  'response'            => 200,
  'success'             => true,
  'message'             => 'Loan Request successfull',
  'loanId'              => $loanId,
  'total_interest_paid' => round($totalInterest, 2),
  'total_repayment'     => round($totalRepayment, 2),
  'breakdown'           => $data
];

end:
echo json_encode($response);
?>
