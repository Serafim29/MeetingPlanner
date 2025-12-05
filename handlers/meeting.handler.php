<?php
declare(strict_types=1);
session_start();

require_once '../controllers/meeting.controller.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = sanitizeInput($_POST['title'] ?? '');
    $date = sanitizeInput($_POST['date'] ?? '');
    $start_time = sanitizeInput($_POST['start_time'] ?? '');
    $duration = sanitizeInput($_POST['duration'] ?? '');
    $meeting_type = sanitizeInput($_POST['meeting_type'] ?? '');

    $errors = [];
    $old_data = [
        'title' => $title,
        'date' => $date,
        'start_time' => $start_time,
        'duration' => $duration,
        'meeting_type' => $meeting_type
    ];

    $errors = array_merge($errors, validateTitle($title));
    $errors = array_merge($errors, validateDate($date));
    $errors = array_merge($errors, validateStartTime($start_time));
    $errors = array_merge($errors, validateDuration($duration));
    $errors = array_merge($errors, validateMeetingType($meeting_type));

    if(empty($errors)) {
        $formatted_date = date('d.m.Y', strtotime($date));
        $formatted_type = formatMeetingType($meeting_type);
        
        $success_message = "Intalnirea «" . $title . "» este programata pentru " . $formatted_date . " la " . $start_time . " (" . $duration . " min, " . $formatted_type . ").";
        
        $_SESSION['success'] = $success_message;
        unset($_SESSION['old_data']);
        
        header('Location: ../index.php');
        exit;
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $old_data;
        header('Location: ../index.php');
        exit;
    }
}