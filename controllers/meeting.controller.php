<?php
declare(strict_types=1);

function sanitizeInput(string $input): string {
    return htmlspecialchars(trim($input));
}

function validateTitle(string $title): array {
    $errors = [];
    
    if (empty($title)) {
        $errors['title'] = 'Titlul este obligatoriu.';
    } elseif (strlen($title) < 3) {
        $errors['title'] = 'Titlul trebuie sa aiba cel putin 3 caractere.';
    } elseif (strlen($title) > 100) {
        $errors['title'] = 'Titlul nu poate depsi 100 de caractere.';
    }
    
    return $errors;
}


function validateDate(string $date): array {
    $errors = [];
    
    if (empty($date)) {
        $errors['date'] = 'Data este obligatorie.';
    } else {
        $dateObj = DateTime::createFromFormat('Y-m-d', $date);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
            $errors['date'] = 'Data nu este valida.';
        } else {
            $today = new DateTime();
            $today->setTime(0, 0, 0);
            $dateObj->setTime(0, 0, 0);
            
            if ($dateObj < $today) {
                $errors['date'] = 'Data nu poate fi in trecut.';
            }
        }
    }
    
    return $errors;
}

function validateStartTime(string $start_time): array {
    $errors = [];
    
    if (empty($start_time)) {
        $errors['start_time'] = 'Ora de inceput este obligatorie.';
    } else {
        $timeParts = explode(':', $start_time);
        if (count($timeParts) !== 2) {
            $errors['start_time'] = 'Ora nu este valida.';
        } else {
            $hour = (int)$timeParts[0];
            $minute = (int)$timeParts[1];
            
            if ($hour < 0 || $hour > 23 || $minute < 0 || $minute > 59) {
                $errors['start_time'] = 'Ora nu este valida.';
            }
        }
    }
    
    return $errors;
}

function validateDuration(string $duration): array {
    $errors = [];
    
    if (empty($duration)) {
        $errors['duration'] = 'Durata este obligatorie.';
    } else {
        $durationInt = (int)$duration;
        
        if ($durationInt < 15) {
            $errors['duration'] = 'Durata minima este de 15 minute.';
        } elseif ($durationInt > 480) {
            $errors['duration'] = 'Durata maxima este de 480 minute (8 ore).';
        } elseif ($durationInt % 15 !== 0) {
            $errors['duration'] = 'Durata trebuie sa fie un multiplu de 15 minute.';
        }
    }
    
    return $errors;
}


function validateMeetingType(string $meeting_type): array {
    $errors = [];
    
    $validTypes = ['online', 'office', 'cafe'];
    
    if (empty($meeting_type)) {
        $errors['meeting_type'] = 'Tipul întâlnirii este obligatoriu.';
    } elseif (!in_array($meeting_type, $validTypes, true)) {
        $errors['meeting_type'] = 'Tipul intalnirii nu este valid.';
    }
    
    return $errors;
}

function formatMeetingType(string $meeting_type): string {
    $types = [
        'online' => 'online',
        'office' => 'la birou',
        'cafe' => 'la cafea'
    ];
    
    return $types[$meeting_type] ?? $meeting_type;
}



