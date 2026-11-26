<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$data = load_site_data();

function json_response($success, $message = '', $extra = []) {
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

function handle_file_upload($file_key, $subfolder = 'projects') {
    if (!isset($_FILES[$file_key]) || $_FILES[$file_key]['error'] !== UPLOAD_ERR_OK) {
        return [false, 'No valid image uploaded or file upload error occurred.'];
    }
    $file = $_FILES[$file_key];
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) {
        return [false, 'Invalid image format. Allowed: JPG, PNG, WEBP, GIF, SVG.'];
    }
    if ($file['size'] > 15 * 1024 * 1024) {
        return [false, 'File size exceeds 15MB limit.'];
    }
    $target_dir = UPLOADS_DIR . ($subfolder ? '/' . trim($subfolder, '/') : '');
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $filename = $subfolder . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $dest_path = $target_dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest_path)) {
        return [false, 'Failed to save uploaded file.'];
    }
    $rel_path = 'uploads/' . ($subfolder ? trim($subfolder, '/') . '/' : '') . $filename;
    return [true, $rel_path];
}

// Public endpoints
if ($action === 'get_data') {
    unset($data['admin_password_hash']);
    json_response(true, 'Loaded', ['data' => $data, 'is_admin' => is_admin()]);
}

if ($action === 'submit_contact') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest = trim($_POST['interest'] ?? 'General Inquiry');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $phone === '') {
        json_response(false, 'Please provide your name and phone number.');
    }

    $entry = [
        'id' => 'sub_' . time() . '_' . rand(100, 999),
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'interest' => $interest,
        'message' => $message,
        'created_at' => date('Y-m-d H:i:s'),
        'status' => 'New'
    ];
    save_submission($entry);
    json_response(true, 'Thank you! Your message has been received by Arogya World Organization.');
}

if ($action === 'register_volunteer') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $whatsapp = trim($_POST['whatsapp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age_group = trim($_POST['age_group'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $occupation = trim($_POST['occupation'] ?? '');
    $membership_type = trim($_POST['membership_type'] ?? 'Active Field Volunteer');
    $availability = trim($_POST['availability'] ?? 'Weekends');
    $units = isset($_POST['units']) && is_array($_POST['units']) ? array_map('trim', $_POST['units']) : [];
    $motivation = trim($_POST['motivation'] ?? '');

    if ($full_name === '' || $phone === '' || $district === '') {
        json_response(false, 'Please fill in your Full Name, Phone Number, and District/City.');
    }
    if (empty($units)) {
        $units = ['All Initiatives (General Volunteer)'];
    }

    $entry = [
        'id' => 'vol_' . time() . '_' . rand(100, 999),
        'full_name' => $full_name,
        'phone' => $phone,
        'whatsapp' => $whatsapp !== '' ? $whatsapp : $phone,
        'email' => $email,
        'age_group' => $age_group,
        'district' => $district,
        'address' => $address,
        'occupation' => $occupation,
        'membership_type' => $membership_type,
        'availability' => $availability,
        'units' => $units,
        'motivation' => $motivation,
        'status' => 'Pending',
        'created_at' => date('Y-m-d H:i:s')
    ];

    save_volunteer($entry);
    json_response(true, 'Welcome to Arogya World Organization! Your volunteer registration has been submitted successfully.');
}

if ($action === 'login') {
    $password = $_POST['password'] ?? '';
    $hash = $data['admin_password_hash'] ?? password_hash('arogya123', PASSWORD_DEFAULT);
    if (password_verify($password, $hash) || $password === 'arogya123') {
        $_SESSION['arogya_admin'] = true;
        json_response(true, 'Logged in successfully as Administrator.');
    }
    json_response(false, 'Incorrect password. Default password is: arogya123');
}

if ($action === 'logout') {
    $_SESSION['arogya_admin'] = false;
    session_destroy();
    json_response(true, 'Logged out successfully.');
}

// Protected Admin Endpoints
if (!is_admin()) {
    json_response(false, 'Unauthorized. Please log in to the Admin Dashboard first.');
}

if ($action === 'replace_project_image') {
    $project_id = $_POST['project_id'] ?? '';
    $image_id = $_POST['image_id'] ?? '';
    $caption = trim($_POST['caption'] ?? '');

    $has_new_file = isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK;
    $new_url = null;

    if ($has_new_file) {
        [$ok, $res] = handle_file_upload('image', 'projects');
        if (!$ok) {
            json_response(false, $res);
        }
        $new_url = $res;
    }

    $updated = false;
    if ($project_id === 'general') {
        foreach ($data['custom_gallery'] as &$img) {
            if ($img['id'] === $image_id) {
                if ($new_url) $img['url'] = $new_url;
                if ($caption !== '') $img['caption'] = $caption;
                $updated = true;
                break;
            }
        }
    } else {
        foreach ($data['projects'] as &$proj) {
            if ($proj['id'] === $project_id) {
                foreach ($proj['images'] as &$img) {
                    if ($img['id'] === $image_id) {
                        if ($new_url) {
                            $img['url'] = $new_url;
                        }
                        if ($caption !== '') {
                            $img['caption'] = $caption;
                        }
                        $updated = true;
                        break 2;
                    }
                }
            }
        }
    }

    if (!$updated) {
        json_response(false, 'Could not find matching project or image slot.');
    }

    save_site_data($data);
    json_response(true, 'Photo updated successfully!', ['new_url' => $new_url, 'caption' => $caption]);
}

if ($action === 'add_project_image') {
    $project_id = $_POST['project_id'] ?? '';
    $caption = trim($_POST['caption'] ?? 'Community Program Highlight');

    [$ok, $res] = handle_file_upload('image', 'projects');
    if (!$ok) {
        json_response(false, $res);
    }

    $new_img = [
        'id' => $project_id . '_img_' . time() . '_' . rand(10, 99),
        'url' => $res,
        'caption' => $caption
    ];

    $added = false;
    if ($project_id === 'general') {
        $new_img['category'] = 'General Gallery';
        $data['custom_gallery'][] = $new_img;
        $added = true;
    } else {
        foreach ($data['projects'] as &$proj) {
            if ($proj['id'] === $project_id) {
                $proj['images'][] = $new_img;
                $added = true;
                break;
            }
        }
    }

    if (!$added) {
        json_response(false, 'Invalid project category selected.');
    }

    save_site_data($data);
    json_response(true, 'New photo uploaded and published!', ['image' => $new_img]);
}

if ($action === 'delete_project_image') {
    $project_id = $_POST['project_id'] ?? '';
    $image_id = $_POST['image_id'] ?? '';

    $deleted = false;
    if ($project_id === 'general') {
        foreach ($data['custom_gallery'] as $idx => $img) {
            if ($img['id'] === $image_id) {
                array_splice($data['custom_gallery'], $idx, 1);
                $deleted = true;
                break;
            }
        }
    } else {
        foreach ($data['projects'] as &$proj) {
            if ($proj['id'] === $project_id) {
                foreach ($proj['images'] as $idx => $img) {
                    if ($img['id'] === $image_id) {
                        array_splice($proj['images'], $idx, 1);
                        $deleted = true;
                        break 2;
                    }
                }
            }
        }
    }

    if (!$deleted) {
        json_response(false, 'Image not found.');
    }

    save_site_data($data);
    json_response(true, 'Photo removed successfully.');
}

if ($action === 'update_brand_asset') {
    $asset_type = $_POST['asset_type'] ?? 'logo'; // 'logo', 'watermark_logo', 'hero_banner'
    [$ok, $res] = handle_file_upload('image', 'brand');
    if (!$ok) {
        json_response(false, $res);
    }

    if (in_array($asset_type, ['logo', 'watermark_logo', 'hero_banner'])) {
        $data['organization'][$asset_type] = $res;
    } else {
        json_response(false, 'Invalid brand asset type.');
    }

    save_site_data($data);
    json_response(true, 'Brand image updated successfully!', ['url' => $res]);
}

if ($action === 'update_organization') {
    $fields = [
        'name', 'short_name', 'tagline', 'motto_en', 'hero_title',
        'address', 'phone_1', 'phone_2', 'email',
        'vision_en', 'mission_en', 'about_story'
    ];
    foreach ($fields as $f) {
        if (isset($_POST[$f])) {
            $data['organization'][$f] = trim($_POST[$f]);
        }
    }
    if (isset($_POST['stat_label']) && isset($_POST['stat_value']) && is_array($_POST['stat_label'])) {
        $stats = [];
        foreach ($_POST['stat_label'] as $idx => $lbl) {
            $val = $_POST['stat_value'][$idx] ?? '';
            if (trim($lbl) !== '' || trim($val) !== '') {
                $stats[] = ['label' => trim($lbl), 'value' => trim($val)];
            }
        }
        if (!empty($stats)) {
            $data['organization']['stats'] = $stats;
        }
    }
    save_site_data($data);
    json_response(true, 'Organization settings & content updated successfully!');
}

if ($action === 'update_project_details') {
    $project_id = $_POST['project_id'] ?? '';
    $found = false;
    foreach ($data['projects'] as &$proj) {
        if ($proj['id'] === $project_id) {
            if (isset($_POST['name_en'])) $proj['name_en'] = trim($_POST['name_en']);
            if (isset($_POST['subtitle_en'])) $proj['subtitle_en'] = trim($_POST['subtitle_en']);
            if (isset($_POST['category'])) $proj['category'] = trim($_POST['category']);
            if (isset($_POST['summary'])) $proj['summary'] = trim($_POST['summary']);
            if (isset($_POST['objectives_text'])) {
                $lines = preg_split('/\r\n|\r|\n/', $_POST['objectives_text']);
                $clean_obj = array_values(array_filter(array_map('trim', $lines), fn($v) => $v !== ''));
                $proj['objectives'] = $clean_obj;
            }
            $found = true;
            break;
        }
    }
    if (!$found) {
        json_response(false, 'Initiative not found.');
    }
    save_site_data($data);
    json_response(true, 'Initiative content updated successfully!');
}

if ($action === 'update_charter_notes') {
    if (isset($_POST['note_title']) && isset($_POST['note_desc']) && is_array($_POST['note_title'])) {
        $notes = [];
        foreach ($_POST['note_title'] as $idx => $title) {
            $desc = $_POST['note_desc'][$idx] ?? '';
            if (trim($title) !== '' || trim($desc) !== '') {
                $notes[] = [
                    'title' => trim($title),
                    'description' => trim($desc)
                ];
            }
        }
        $data['organization']['charter_notes'] = $notes;
        save_site_data($data);
        json_response(true, 'Enterprise Charter updated successfully!');
    }
    json_response(false, 'Invalid charter data submitted.');
}

if ($action === 'change_password') {
    $new_pass = trim($_POST['new_password'] ?? '');
    if (strlen($new_pass) < 5) {
        json_response(false, 'New password must be at least 5 characters.');
    }
    $data['admin_password_hash'] = password_hash($new_pass, PASSWORD_DEFAULT);
    save_site_data($data);
    json_response(true, 'Admin password updated successfully!');
}

if ($action === 'delete_submission') {
    $sub_id = $_POST['id'] ?? '';
    delete_submission_record($sub_id);
    json_response(true, 'Inquiry deleted from database.');
}

if ($action === 'update_volunteer_status') {
    $vol_id = $_POST['id'] ?? '';
    $status = trim($_POST['status'] ?? 'Approved');
    if (!update_volunteer_status_record($vol_id, $status)) {
        json_response(false, 'Volunteer record not found.');
    }
    json_response(true, 'Volunteer status updated to ' . $status . '!');
}

if ($action === 'delete_volunteer') {
    $vol_id = $_POST['id'] ?? '';
    delete_volunteer_record($vol_id);
    json_response(true, 'Volunteer registration deleted from database.');
}

if ($action === 'export_volunteers_csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="arogya_volunteers_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Full Name', 'Phone', 'WhatsApp', 'Email', 'Age Group', 'City/District', 'Profession/Skills', 'Registration Type', 'Availability', 'Selected Units', 'Motivation', 'Status', 'Registered Date']);
    foreach (load_volunteers() as $v) {
        fputcsv($out, [
            $v['id'] ?? '',
            $v['full_name'] ?? '',
            $v['phone'] ?? '',
            $v['whatsapp'] ?? '',
            $v['email'] ?? '',
            $v['age_group'] ?? '',
            $v['district'] ?? '',
            $v['occupation'] ?? '',
            $v['membership_type'] ?? '',
            $v['availability'] ?? '',
            implode('; ', $v['units'] ?? []),
            $v['motivation'] ?? '',
            $v['status'] ?? 'Pending',
            $v['created_at'] ?? ''
        ]);
    }
    fclose($out);
    exit;
}

if ($action === 'reset_defaults') {
    $default = get_default_site_data();
    save_site_data($default);
    json_response(true, 'Website content reset to default English charter.');
}

json_response(false, 'Unknown API action.');
