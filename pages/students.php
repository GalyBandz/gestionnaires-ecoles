<?php
/**
 * Page de gestion des Élèves
 */
require_once 'src/config.php';
require_once 'src/functions.php';

$pageTitle = 'Gestion des Élèves';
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
            <h1 style="color: var(--primary); margin-bottom: 2rem;">📚 <?php echo $pageTitle; ?></h1>

            <button class="btn btn-primary" onclick="openModal('student')" style="margin-bottom: 1.5rem;">
                ➕ Ajouter un Élève
            </button>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nom Complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Classe</th>
                            <th>Date d'inscription</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $students = getStudents($pdo);
                        if (count($students) > 0) {
                            foreach ($students as $student) {
                                $class = getClassById($pdo, $student['class_id']);
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($class['name'] ?? 'N/A'); ?></td>
                                    <td><?php echo formatDate($student['enrollment_date']); ?></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editStudent(<?php echo $student['id']; ?>)">✏️ Modifier</button>
                                        <button class="action-btn btn-delete" onclick="deleteStudent(<?php echo $student['id']; ?>)">🗑️ Supprimer</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="6" style="text-align: center; padding: 2rem;">Aucun élève trouvé</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Modale pour ajouter/modifier un élève -->
    <div id="studentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Ajouter un Élève</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form onsubmit="handleStudentSubmit(event)">
                <div class="form-group">
                    <label for="first_name">Prénom *</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Nom *</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="phone">Téléphone</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="class_id">Classe</label>
                    <select id="class_id" name="class_id">
                        <option value="">Sélectionner une classe</option>
                        <?php
                        $classes = getClasses($pdo);
                        foreach ($classes as $class) {
                            echo '<option value="' . $class['id'] . '">' . htmlspecialchars($class['name']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Enregistrer</button>
            </form>
        </div>
    </div>

    <?php include 'templates/footer.php'; ?>

    <script>
        function handleStudentSubmit(e) {
            e.preventDefault();
            const formData = {
                first_name: document.getElementById('first_name').value,
                last_name: document.getElementById('last_name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                class_id: document.getElementById('class_id').value
            };

            // Ici, vous pouvez ajouter la logique pour envoyer les données au serveur
            addStudent(formData);
            closeModal('student');
            location.reload();
        }

        function deleteStudent(id) {
            deleteRecord('students', id);
            location.reload();
        }

        function editStudent(id) {
            // À implémenter: charger les données et ouvrir la modale
            openModal('student');
        }

        function formatDate(date) {
            return new Date(date).toLocaleDateString('fr-FR');
        }
    </script>
</body>
</html>
