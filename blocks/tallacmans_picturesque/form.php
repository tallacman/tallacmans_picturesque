<?php

declare(strict_types=1);

defined('C5_EXECUTE') or die('Access Denied.');

use Concrete\Core\File\File;

$app = (isset($app) && $app) ? $app : \Concrete\Core\Support\Facade\Application::getFacadeApplication();
$assetLibrary = $app->make('helper/concrete/asset_library');
$color = $app->make('helper/form/color');
$file = !empty($fID) ? File::getByID($fID) : null;
if (!$file || $file->isError()) {
    $file = null;
}
?>
<div class="form-group">
    <?php echo $form->label('fID', t('Background Image')); ?>
    <?php echo $assetLibrary->image('ccm-picturesque-background-image', 'fID', t('Choose Image'), $file); ?>
    <div class="form-text"><?php echo t('The image fills the viewport and stays centered. A smaller optimized image is used on screens 767px wide and below.'); ?></div>
</div>

<div class="form-group">
    <?php echo $form->label('bgOverlayColor', t('Optional Color Overlay')); ?>
    <?php $color->output('bgOverlayColor', $bgOverlayColor, [
        'showAlpha' => true,
        'preferredFormat' => 'rgb',
    ]); ?>
    <div class="form-text"><?php echo t('Choose a transparent color to tint or darken the image. Leave blank for no overlay.'); ?></div>
</div>
