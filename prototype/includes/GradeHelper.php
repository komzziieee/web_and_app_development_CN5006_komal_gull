<?php


function isGradePassing($grade) {
    return $grade !== null && $grade >= 5.0;
}

function formatGrade($grade) {
    if ($grade === null) {
        return 'N/A';
    }
    return number_format($grade, 2) . '/10';
}

function getGradeClass($grade) {
    if ($grade === null) {
        return 'grade-pending';
    }
    return $grade >= 5.0 ? 'grade-pass' : 'grade-fail';
}

function validateGrade($grade) {
    if (!is_numeric($grade)) {
        return ['valid' => false, 'message' => 'Grade must be numeric'];
    }
    
    $grade = floatval($grade);
    
    if ($grade < 0) {
        return ['valid' => false, 'message' => 'Grade cannot be negative'];
    }
    
    if ($grade > 10) {
        return ['valid' => false, 'message' => 'Grade cannot exceed 10'];
    }
    
    return ['valid' => true, 'message' => 'Grade is valid'];
}

function calculateAverageGrade($grades) {
    $validGrades = array_filter($grades, function($g) {
        return isset($g['grade']) && $g['grade'] !== null;
    });
    
    if (empty($validGrades)) {
        return null;
    }
    
    $sum = array_sum(array_column($validGrades, 'grade'));
    return round($sum / count($validGrades), 2);
}
?>