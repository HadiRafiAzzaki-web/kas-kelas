<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$queryIncome = mysqli_query($connection, "select kas.*, users.name as user_name from kas left join users on kas.user_id = users.id where kas.category = 'income'");
$checkQueryExist = mysqli_num_rows($queryIncome);
$transactionType = 'income';

$months = [
    [
        "month" => "All",
        "value" => "",
    ],
    [
        "month" => "January",
        "value" => "january",
    ],
    [
        "month" => "February",
        "value" => "february",
    ],
    [
        "month" => "March",
        "value" => "march",
    ],
    [
        "month" => "April",
        "value" => "april",
    ],
    [
        "month" => "May",
        "value" => "may",
    ],
    [
        "month" => "June",
        "value" => "june",
    ],
    [
        "month" => "July",
        "value" => "july",
    ],
    [
        "month" => "August",
        "value" => "august",
    ],
    [
        "month" => "September",
        "value" => "september",
    ],
    [
        "month" => "October",
        "value" => "october",
    ],
    [
        "month" => "November",
        "value" => "november",
    ],
    [
        "month" => "December",
        "value" => "december",
    ],
];