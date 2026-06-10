<?php
/**
 * Page de gestion des Classes
 */
require_once 'src/config.php';
require_once 'src/functions.php';

$pageTitle = 'Gestion des Classes';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'templates/header.php'; ?>

    <section class="section" style="background: white;">
        <div class="container">
            <h1 style="color: var(--primary); margin-bottom: 2rem;">🏫 <?php echo $pageTitle; ?></h1>

            <button class="btn btn-primary" onclick="openModal('class')" style="margin-bottom: 1.5rem;">
                ➕ Ajouter une Classe
            </button>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nom de la Classe</th>
                            <th>Niveau</th>
                            <th>Enseignant</th>
                            <th>Étudiants inscrits</th>
                            <th>Capacité max</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $classes = getClasses($pdo);
                        if (count($classes) > 0) {
                            foreach ($classes as $class) {
                                $teacher = getTeacherById($pdo, $class['teacher_id']);
                                $studentCount = countStudentsByClass($pdo, $class['id']);
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($class['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($class['level']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo $studentCount; ?></td>
                                    <td><?php echo $class['max_students']; ?></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editClass(<?php echo $class['id']; ?>)">✏️ Modifier</button>
                                        <button class="action-btn btn-delete" onclick="deleteClass(<?php echo $class['id']; ?>)">🗑️ Supprimer</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="6" style="text-align: center; padding: 2rem;">Aucune classe trouvée</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Modale pour ajouter/modifier une classe -->
    <div id="classModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Ajouter une Classe</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form onsubmit="handleClassSubmit(event)">
                <div class="form-group">
                    <label for="c_name">Nom de la classe *</label>
                    <input type="text" id="c_name" name="name" placeholder="ex: 6ème A" required>
                </div>
                <div class="form-group">
                    <label for="c_level">Niveau *</label>
                    <select id="c_level" name="level" required>
                        <option value="">Sélectionner un niveau</option>
                        <option value="6ème">6ème</option>
                        <option value="5ème">5ème</option>
                        <option value="4ème">4ème</option>
                        <option value="3ème">3ème</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="c_teacher_id">Enseignant</label>
                    <select id="c_teacher_id" name="teacher_id">
                        <option value="">Sélectionner un enseignant</option>
                        <?php
                        $teachers = getTeachers($pdo);
                        foreach ($teachers as $teacher) {
                            echo '<option value="' . $teacher['id'] . '">' . htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="c_max_students">Nombre d'étudiants max</label>
                    <input type="number" id="c_max_students" name="max_students" value="30">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Enregistrer</button>
            </form>
        </div>
    </div>

    <?php include 'templates/footer.php'; ?>

    <script>
        function handleClassSubmit(e) {
            e.preventDefault();
            closeModal('class');
            location.reload();
        }

        function deleteClass(id) {
            if (confirm('Êtes-vous sûr?')) {
                location.reload();
            }
        }

        function editClass(id) {
            openModal('class');
        }
    </script>
</body>
</html>

<?php
function getTeacherById($pdo, $id) {
    $sql = "SELECT * FROM teachers WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

function countStudentsByClass($pdo, $classId) {
    $sql = "SELECT COUNT(*) as count FROM students WHERE class_id = :class_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':class_id' => $classId]);
    $result = $stmt->fetch();
    return $result['count'];
}
?>
