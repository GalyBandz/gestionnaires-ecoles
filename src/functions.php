<?php
/**
 * Fonctions utilitaires
 */

/**
 * Récupère tous les étudiants
 */
function getStudents($pdo) {
    $sql = "SELECT * FROM students ORDER BY first_name ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Récupère un étudiant par ID
 */
function getStudentById($pdo, $id) {
    $sql = "SELECT * FROM students WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/**
 * Ajoute un étudiant
 */
function addStudent($pdo, $data) {
    $sql = "INSERT INTO students (first_name, last_name, email, phone, class_id, enrollment_date) 
            VALUES (:first_name, :last_name, :email, :phone, :class_id, NOW())";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':first_name' => $data['first_name'] ?? '',
        ':last_name' => $data['last_name'] ?? '',
        ':email' => $data['email'] ?? '',
        ':phone' => $data['phone'] ?? '',
        ':class_id' => $data['class_id'] ?? null,
    ]);
}

/**
 * Récupère tous les enseignants
 */
function getTeachers($pdo) {
    $sql = "SELECT * FROM teachers ORDER BY first_name ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Récupère toutes les classes
 */
function getClasses($pdo) {
    $sql = "SELECT * FROM classes ORDER BY name ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Récupère une classe par ID
 */
function getClassById($pdo, $id) {
    $sql = "SELECT * FROM classes WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/**
 * Ajoute une classe
 */
function addClass($pdo, $data) {
    $sql = "INSERT INTO classes (name, level, teacher_id, max_students) 
            VALUES (:name, :level, :teacher_id, :max_students)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':name' => $data['name'] ?? '',
        ':level' => $data['level'] ?? '',
        ':teacher_id' => $data['teacher_id'] ?? null,
        ':max_students' => $data['max_students'] ?? 30,
    ]);
}

/**
 * Supprime un enregistrement
 */
function deleteRecord($pdo, $table, $id) {
    $sql = "DELETE FROM " . str_replace([' ', '-'], '', $table) . " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':id' => $id]);
}

/**
 * Redirection sécurisée
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Flash message (session)
 */
function setFlash($message, $type = 'success') {
    if (!isset($_SESSION)) session_start();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlash() {
    if (!isset($_SESSION)) session_start();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
?>
