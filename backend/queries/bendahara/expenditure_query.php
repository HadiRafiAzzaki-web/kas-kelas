<?php
require __DIR__ . '/../../auth.php';
include __DIR__ . '/../../connection.php';
include __DIR__ . '/../../auth/getUserData.php';

$queryExpenditure = mysqli_query($connection, "select kas.*, users.name as user_name from kas left join users on kas.id_bendahara = users.id where kas.category = 'expend'");
$checkQueryExist = mysqli_num_rows($queryExpenditure);
$transactionType = 'expend';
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