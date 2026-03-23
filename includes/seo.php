<?php
/**
 * Centralized SEO and Head Metadata Partial
 * Variables expected:
 * $page_title_seo - The browser tab title
 * $page_desc_seo - Meta description for SEO
 */

$default_title = "Moderator Tool | Weburea Agency";
$default_desc = "Professional moderator selection and management tool for Weburea Agency team sessions.";
$current_title = isset($page_title_seo) ? $page_title_seo . " | Weburea Agency" : $default_title;
$current_desc = isset($page_desc_seo) ? $page_desc_seo : $default_desc;
?>
<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<title><?php echo htmlspecialchars($current_title); ?></title>

<!-- Favicon -->
<link rel="icon" type="image/png" href="images/favaicon.png">

<!-- SEO Meta Tags -->
<meta name="description" content="<?php echo htmlspecialchars($current_desc); ?>">
<meta name="robots" content="index, follow">

<!-- Open Graph / Social Sharing -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo htmlspecialchars($current_title); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($current_desc); ?>">
<meta property="og:image" content="images/screen.png">

<!-- Fonts & Styles -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
  rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
  rel="stylesheet" />
<link href="css/style.css" rel="stylesheet" />

<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "primary": "#f97316",
          "secondary": "#00235c",
          "background": "#f5f6f8",
          "surface": "#ffffff",
          "on-surface": "#0f1723",
        },
        fontFamily: {
          "display": ["Inter", "sans-serif"],
        },
      },
    },
  }
</script>