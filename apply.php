<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

require_login();

// ============================================================
// Required documents — edit this list to change requirements
// key = document_type saved in DB, value = label shown to user
// ============================================================
$required_docs = [
    'birth_certificate'    => 'Birth Certificate',
    'academic_certificate' => 'Academic Certificate / Transcript',
    'national_id'          => 'National ID or Passport',
    'passport_photo'       => 'Passport Size Photo',
];

$allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];
$max_size    = 5 * 1024 * 1024; // 5 MB per file
$upload_dir  = __DIR__ . '/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Text fields saved into the applications table
$form_fields = [
    'phone', 'date_of_birth', 'gender', 'nationality', 'address',
    'school', 'education_level', 'year_of_study', 'gpa', 'course',
    'statement', 'guardian_name', 'guardian_phone', 'guardian_relationship',
];

// Labels used for "required" error messages
$field_labels = [
    'phone'                  => 'Phone Number',
    'date_of_birth'          => 'Date of Birth',
    'gender'                 => 'Gender',
    'nationality'            => 'Nationality',
    'address'                => 'Home Address',
    'school'                 => 'Current School / Institution',
    'education_level'        => 'Level of Education',
    'year_of_study'          => 'Year of Study',
    'gpa'                    => 'GPA / Average Grade',
    'course'                 => 'Course / Program Applying For',
    'statement'              => 'Statement of Purpose',
    'guardian_name'          => "Parent/Guardian's Name",
    'guardian_phone'         => "Parent/Guardian's Phone",
    'guardian_relationship'  => 'Relationship to Guardian',
];

$errors = [];
$old = array_fill_keys($form_fields, '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    // ---- Collect text answers ----
    foreach ($form_fields as $f) {
        $old[$f] = trim($_POST[$f] ?? '');
    }

    // All text fields are required
    foreach ($field_labels as $f => $label) {
        if ($old[$f] === '') {
            $errors[] = "$label is required.";
        }
    }

    // Basic format checks
    if ($old['gender'] !== '' && !in_array($old['gender'], ['Male', 'Female', 'Other'], true)) {
        $errors[] = 'Please select a valid gender.';
    }
    if ($old['education_level'] !== '' &&
        !in_array($old['education_level'], ['Secondary', 'Tertiary', 'Other'], true)) {
        $errors[] = 'Please select a valid education level.';
    }

    // ---- Validate uploaded documents ----
    $uploaded = []; // document_type => file info
    foreach ($required_docs as $type => $label) {
        if (empty($_FILES["doc_$type"]) || $_FILES["doc_$type"]['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = "Please upload your $label.";
            continue;
        }

        $file = $_FILES["doc_$type"];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Upload failed for $label. Please try again.";
            continue;
        }
        if ($file['size'] > $max_size) {
            $errors[] = "$label is too large (max 5 MB).";
            continue;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            $errors[] = "$label must be a PDF, JPG or PNG file.";
            continue;
        }

        $uploaded[$type] = [
            'tmp'  => $file['tmp_name'],
            'name' => $file['name'],
            'ext'  => $ext,
        ];
    }

    // ---- Save everything in one transaction ----
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // 1. Insert the application row
            $cols = implode(', ', $form_fields);
            $marks = implode(', ', array_fill(0, count($form_fields), '?'));
            $stmt = $pdo->prepare(
                "INSERT INTO applications
                    (user_id, scholarship_cycle, status, $cols)
                 VALUES (?, '2026', 'submitted', $marks)"
            );
            $params = array_merge([$_SESSION['user_id']], array_values($old));
            $stmt->execute($params);
            $application_id = $pdo->lastInsertId();

            // 2. Move files to /uploads and record them in `documents`
            $docStmt = $pdo->prepare(
                "INSERT INTO documents (application_id, document_type, original_name, stored_name)
                 VALUES (?, ?, ?, ?)"
            );
            foreach ($uploaded as $type => $info) {
                // Unique safe filename: birth_certificate_1712345678_a1b2c3.pdf
                $stored = $type . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $info['ext'];
                if (!move_uploaded_file($info['tmp'], $upload_dir . $stored)) {
                    throw new Exception("Could not save the $type file.");
                }
                $docStmt->execute([$application_id, $type, $info['name'], $stored]);
            }

            // 3. Notify the applicant that the application was received
            $pdo->prepare(
                "INSERT INTO notifications (user_id, application_id, title, message)
                 VALUES (?, ?, 'Application Submitted', 'Your scholarship application has been received and is now under review.')"
            )->execute([$_SESSION['user_id'], $application_id]);

            $pdo->commit();

            header('Location: applications.php?submitted=1');
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong while saving your application. Please try again.';
        }
    }
}

$body_class = 'bg-apply';
$page_title = 'Scholarship Application';
include __DIR__ . '/includes/header.php';
?>

<h1 style="color:var(--navy); margin-bottom:.3rem;">Scholarship Application</h1>
<p style="color:var(--muted); margin-bottom:1.5rem;">
    Fill in the form below and upload all required documents, then submit once.
    Fields marked <span style="color:var(--danger);">*</span> are required.
</p>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <?= e($error) ?><br>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="apply.php" enctype="multipart/form-data" class="card wide">
    <?= csrf_field() ?>

    <h2>1. Personal Information</h2>
    <div class="form-grid">
        <div class="form-group">
            <label for="full_name_display">Full Name (as registered)</label>
            <input type="text" id="full_name_display" value="<?= e($_SESSION['user_name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number <span class="req">*</span></label>
            <input type="text" id="phone" name="phone" value="<?= e($old['phone']) ?>" required>
        </div>
        <div class="form-group">
            <label for="date_of_birth">Date of Birth <span class="req">*</span></label>
            <input type="date" id="date_of_birth" name="date_of_birth" value="<?= e($old['date_of_birth']) ?>" required>
        </div>
        <div class="form-group">
            <label for="gender">Gender <span class="req">*</span></label>
            <select id="gender" name="gender" required>
                <option value="">-- Select --</option>
                <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                    <option value="<?= $g ?>" <?= $old['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="nationality">Nationality <span class="req">*</span></label>
            <input type="text" id="nationality" name="nationality" value="<?= e($old['nationality']) ?>" required>
        </div>
        <div class="form-group full">
            <label for="address">Home Address <span class="req">*</span></label>
            <textarea id="address" name="address" rows="2" required><?= e($old['address']) ?></textarea>
        </div>
    </div>

    <h2>2. Education</h2>
    <div class="form-grid">
        <div class="form-group full">
            <label for="school">Current School / Institution <span class="req">*</span></label>
            <input type="text" id="school" name="school" value="<?= e($old['school']) ?>" required>
        </div>
        <div class="form-group">
            <label for="education_level">Level of Education <span class="req">*</span></label>
            <select id="education_level" name="education_level" required>
                <option value="">-- Select --</option>
                <?php foreach (['Secondary', 'Tertiary', 'Other'] as $l): ?>
                    <option value="<?= $l ?>" <?= $old['education_level'] === $l ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="year_of_study">Year of Study <span class="req">*</span></label>
            <input type="text" id="year_of_study" name="year_of_study" placeholder="e.g. Form 4, Year 2" value="<?= e($old['year_of_study']) ?>" required>
        </div>
        <div class="form-group">
            <label for="gpa">GPA / Average Grade <span class="req">*</span></label>
            <input type="text" id="gpa" name="gpa" placeholder="e.g. 3.8 or B+" value="<?= e($old['gpa']) ?>" required>
        </div>
        <div class="form-group full">
            <label for="course">Course / Program Applying For <span class="req">*</span></label>
            <input type="text" id="course" name="course" placeholder="e.g. Medicine, Engineering, Law" value="<?= e($old['course']) ?>" required>
        </div>
    </div>

    <h2>3. Statement of Purpose <span class="req">*</span></h2>
    <div class="form-group">
        <label for="statement">Why are you applying for this scholarship?</label>
        <textarea id="statement" name="statement" rows="5" required><?= e($old['statement']) ?></textarea>
    </div>

    <h2>4. Parent / Guardian</h2>
    <div class="form-grid">
        <div class="form-group">
            <label for="guardian_name">Guardian's Name <span class="req">*</span></label>
            <input type="text" id="guardian_name" name="guardian_name" value="<?= e($old['guardian_name']) ?>" required>
        </div>
        <div class="form-group">
            <label for="guardian_phone">Guardian's Phone <span class="req">*</span></label>
            <input type="text" id="guardian_phone" name="guardian_phone" value="<?= e($old['guardian_phone']) ?>" required>
        </div>
        <div class="form-group">
            <label for="guardian_relationship">Relationship to You <span class="req">*</span></label>
            <input type="text" id="guardian_relationship" name="guardian_relationship" placeholder="e.g. Mother, Father, Uncle" value="<?= e($old['guardian_relationship']) ?>" required>
        </div>
    </div>

    <h2>5. Required Documents <span class="req">*</span></h2>
    <p class="subtitle" style="margin-bottom:1rem;">PDF, JPG or PNG — maximum 5 MB per file.</p>
    <div class="form-grid">
        <?php foreach ($required_docs as $type => $label): ?>
            <div class="form-group">
                <label for="doc_<?= $type ?>"><?= e($label) ?> <span class="req">*</span></label>
                <input type="file" id="doc_<?= $type ?>" name="doc_<?= $type ?>"
                       accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="submit" class="btn btn-block">Submit Application</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
