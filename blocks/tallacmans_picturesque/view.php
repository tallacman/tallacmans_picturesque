<?php

declare(strict_types=1);

defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\Page\Page;

if (empty($backgroundImageDesktop)) {
    return;
}
?>
<style>
    :root {
        --tallacmans-picturesque: <?php echo $backgroundImageDesktop; ?>;
    }

    <?php if (!empty($useResponsiveImage) && !empty($backgroundImageMobile)) { ?>
    @media (max-width: 767px) {
        :root {
            --tallacmans-picturesque: <?php echo $backgroundImageMobile; ?>;
        }
    }
    <?php } ?>
</style>

<?php if (Page::getCurrentPage()->isEditMode()) { ?>
    <div class="tallacmans-picturesque alert alert-light border">
        <?php echo t('Tallacmans Picturesque'); ?>
        <?php if (!empty($bgOverlayColor)) { ?>
            <span class="badge text-bg-secondary"><?php echo t('Overlay enabled'); ?></span>
        <?php } ?>
        <?php if (!empty($useResponsiveImage)) { ?>
            <span class="badge text-bg-secondary"><?php echo t('Responsive image enabled'); ?></span>
        <?php } ?>
    </div>
<?php } else { ?>
    <div class="tallacmans-picturesque" aria-hidden="true"></div>
<?php } ?>
