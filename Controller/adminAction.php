<?php
session_start();
$formType = $_POST['form_type'] ?? '';

$errors = [];
$old = [];

include '../Model/adminInsert.php';

if ($formType === 'operator') {

    $name = htmlspecialchars($_POST['operator_name'] ?? '');
    $contact = htmlspecialchars($_POST['contact_person'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');

    $old = [
        'operator_name' => $name,
        'contact_person' => $contact,
        'email' => $email,
        'phone' => $phone
    ];

    if (empty($name))
        $errors['operator_name'] = 'Operator name is required';
    if (empty($contact))
        $errors['contact_person'] = 'Contact person is required';
    if (empty($email))
        $errors['email'] = 'Email is required';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Invalid email format';
    if (empty($phone))
        $errors['phone'] = 'Phone number is required';

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode($errors);
        exit();
    }
    if (insertOperator($name, $contact, $email, $phone)) {
        echo "success";
    } else {
        http_response_code(500);
        echo "Error adding operator.";
    }
    exit();

} elseif ($formType === 'route') {

    $start = $_POST['start_city'] ?? '';
    $dest = $_POST['dest_city'] ?? '';
    $distance = $_POST['distance'] ?? '';

    $old = [
        'start_city' => $start,
        'dest_city' => $dest,
        'distance' => $distance
    ];

    if (empty($start))
        $errors['start_city'] = 'Start city is required';
    if (empty($dest))
        $errors['dest_city'] = 'Destination city is required';
    if (empty($distance))
        $errors['distance'] = 'Distance is required';
    elseif (!is_numeric($distance) || $distance <= 0)
        $errors['distance'] = 'Distance must be a positive number';

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;
        header("Location: ../View/admin.php#routes");
        exit();
    }

    insertRoute($start, $dest, $distance);
    header("Location: ../View/admin.php#routes");
    exit();

} elseif ($formType === 'notification') {

    $message = htmlspecialchars($_POST['message'] ?? '');
    $old = ['message' => $message];

    if (empty($message))
        $errors['message'] = 'Notification message cannot be empty';

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;
        header("Location: ../View/admin.php#notifications");
        exit();
    }

    insertNotification($message);
    header("Location: ../View/admin.php#notifications");
    exit();
}
mysqli_close($conn);
header("Location: ../View/admin.php");
exit();
?>