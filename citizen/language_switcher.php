<?php
// Language Switcher Component
$current_page = basename($_SERVER['PHP_SELF']);
$query_string = $_SERVER['QUERY_STRING'] ?? '';
$full_redirect = $current_page . ($query_string ? '?' . $query_string : '');
$current_lang = getLang();
?>

<div style="position: fixed; top: 1rem; right: 1rem; z-index: 1000; background: white; padding: 0.5rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <form method="get" action="lang.php" style="display: inline-block; margin: 0;">
        <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($full_redirect); ?>">
        <select name="lang" onchange="this.form.submit()" style="padding: 0.5rem; border: 2px solid #00B0FF; border-radius: 6px; background: white; font-size: 0.875rem; cursor: pointer; font-weight: 600;">
            <option value="en" <?php echo $current_lang == 'en' ? 'selected' : ''; ?>>🇬🇧 English</option>
            <option value="bm" <?php echo $current_lang == 'bm' ? 'selected' : ''; ?>>🇲🇾 Bahasa Malaysia</option>
        </select>
    </form>
</div>

