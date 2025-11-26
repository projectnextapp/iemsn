<?php
// Basic config and SEO helpers
$site_name = "Institute of Economic Management and Sciences of Nigeria (IEMS-Nigeria)";

function seo_title($page_title = "") {
    global $site_name;
    if ($page_title) {
        return $page_title . " | " . $site_name;
    }
    return $site_name;
}

function seo_description($description = "") {
    // Fallback generic meta description if page doesn't override
    if ($description) {
        return $description;
    }
    return "Institute of Economic Management and Sciences of Nigeria (IEMS-Nigeria) is a premier professional body promoting excellence in economic management, research, policy development, training, and certifications in Nigeria.";
}
?>
