<?php
// includes/props.php - listings + properties dono tables ko ek jaisa banata hai

function prop_num($v) {
    return (float)preg_replace('/[^\d.]/', '', (string)$v);
}

function prop_image($img) {
    $fallback = 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80&w=800';
    $img = trim((string)$img);
    if ($img === '') return $fallback;

    // JSON array ya comma separated ho toh pehli image
    if ($img[0] === '[') {
        $arr = json_decode($img, true);
        if (is_array($arr) && count($arr)) $img = (string)$arr[0];
    } elseif (strpos($img, ',') !== false) {
        $img = trim(explode(',', $img)[0]);
    }

    if ($img === '') return $fallback;
    if (preg_match('#^(https?:)?//#', $img)) return $img;
    if (strpos($img, 'uploads/') === 0) return $img;
    return 'uploads/' . ltrim($img, '/');
}

// Ek row ko common format mein badlo
function normalize_prop($r, $source) {
    if ($source === 'listings') {
        $r['category']     = $r['property_type'] ?? '';
        $r['size']         = $r['area_sqft'] ?? '';
        $r['listing_type'] = 'sale';
    } else {
        $r['category']     = $r['category'] ?? '';
        $r['size']         = $r['size'] ?? '';
        $r['listing_type'] = $r['listing_type'] ?? 'sale';
    }
    $r['source'] = $source;
    $r['img']    = prop_image($r['image'] ?? '');
    return $r;
}

// Public site par dikhne wali sari properties (latest pehle)
function get_public_properties($conn, &$errors) {
    $out = [];

    // listings: client ki listings default 'active' status se aati hain
    $res = mysqli_query($conn, "SELECT * FROM listings WHERE status IN ('approved','active')");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) $out[] = normalize_prop($r, 'listings');
    } else {
        $errors[] = 'listings: ' . mysqli_error($conn);
    }

    $res = mysqli_query($conn, "SELECT * FROM properties WHERE status = 'approved'");
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) $out[] = normalize_prop($r, 'properties');
    } else {
        $errors[] = 'properties: ' . mysqli_error($conn);
    }

    usort($out, function ($a, $b) {
        return strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? ''));
    });
    return $out;
}