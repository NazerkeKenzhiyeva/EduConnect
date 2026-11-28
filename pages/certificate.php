<?php

require __DIR__ . '/../includes/bootstrap.php';

$user = require_login();
$courseId = int_param($_GET, 'course');
$course = $courseId ? get_course($courseId, false) : false;
if (!$course) {
    error_page(404, 'Course not found', 'Choose a course from My courses.');
}
if ($user['role'] !== 'student' || !can_access_course($user, $courseId)) {
    error_page(403, 'Certificate unavailable', 'A confirmed enrollment is required for this certificate.');
}

// Count every lesson and match progress only for the signed-in student.
$result = db_one('SELECT COUNT(l.id) AS total, COUNT(p.lesson_id) AS done,
                         MAX(p.completed_at) AS completed_at
                  FROM lessons l
                  LEFT JOIN lesson_progress p ON p.lesson_id = l.id AND p.user_id = ?
                  WHERE l.course_id = ?', [$user['id'], $courseId]);
if (!(int)$result['total'] || (int)$result['done'] !== (int)$result['total']) {
    error_page(403, 'Certificate unavailable', 'Complete all lessons to download your certificate.');
}

require __DIR__ . '/../includes/certificate_pdf.php';
session_write_close();
$pdf = course_certificate_pdf(
    $user['first_name'] . ' ' . $user['last_name'],
    $course['title'],
    date('F j, Y', strtotime($result['completed_at']))
);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="educonnect-certificate-course-' . $courseId . '.pdf"');
header('Cache-Control: private, no-store');
header('Content-Length: ' . strlen($pdf));
echo $pdf;
