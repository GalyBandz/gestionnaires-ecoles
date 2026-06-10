<?php
/**
 * Page de gestion des Enseignants
 */
require_once 'src/config.php';
require_once 'src/functions.php';

$pageTitle = 'Gestion des Enseignants';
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
            <h1 style="color: var(--primary); margin-bottom: 2rem;">👨‍🏫 <?php echo $pageTitle; ?></h1>

            <button class="btn btn-primary" onclick="openModal('teacher')" style="margin-bottom: 1.5rem;">
                ➕ Ajouter un Enseignant
            </button>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nom Complet</th>
                            <th>Email</th>
                            <th>Téléphone</th>
                            <th>Spécialisation</th>
                            <th>Date d'embauche</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $teachers = getTeachers($pdo);
                        if (count($teachers) > 0) {
                            foreach ($teachers as $teacher) {
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['specialization'] ?? 'N/A'); ?></td>
                                    <td><?php echo formatDate($teacher['hire_date']); ?></td>
                                    <td>
                                        <button class="action-btn btn-edit" onclick="editTeacher(<?php echo $teacher['id']; ?>)">✏️ Modifier</button>
                                        <button class="action-btn btn-delete" onclick="deleteTeacher(<?php echo $teacher['id']; ?>)">🗑️ Supprimer</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="6" style="text-align: center; padding: 2rem;">Aucun enseignant trouvé</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Modale pour ajouter/modifier un enseignant -->
    <div id="teacherModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Ajouter un Enseignant</h2>
                <button class="close-btn">&times;</button>
            </div>
            <form onsubmit="handleTeacherSubmit(event)">
                <div class="form-group">
                    <label for="t_first_name">Prénom *</label>
                    <input type="text" id="t_first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="t_last_name">Nom *</label>
                    <input type="text" id="t_last_name" name="last_name" required>
                </div>
                <div class="form-group">
                    <label for="t_email">Email *</label>
                    <input type="email" id="t_email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="t_phone">Téléphone</label>
                    <input type="tel" id="t_phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="t_specialization">Spécialisation</label>
                    <input type="text" id="t_specialization" name="specialization" placeholder="ex: Mathématiques">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Enregistrer</button>
            </form>
        </div>
    </div>

    <?php include 'templates/footer.php'; ?>

    <script>
        function handleTeacherSubmit(e) {
            e.preventDefault();
            closeModal('teacher');
            location.reload();
        }

        function deleteTeacher(id) {
            if (confirm('Êtes-vous sûr?')) {
                location.reload();
            }
        }

        function editTeacher(id) {
            openModal('teacher');
        }

        function formatDate(date) {
            return new Date(date).toLocaleDateString('fr-FR');
        }
    </script>
</body>
</html>
