<?php

declare(strict_types=1);

namespace Concrete\Package\TallacmansPicturesque\Block\TallacmansPicturesque;

use Concrete\Core\Block\BlockController;
use Concrete\Core\File\File;
use Concrete\Core\File\Image\Thumbnail\Type\Type;
use Concrete\Core\Page\Theme\Theme;
use Concrete\Core\Support\Facade\Database;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends BlockController
{
    protected $btInterfaceHeight = 360;

    protected $btInterfaceWidth = 520;

    protected $btCacheBlockOutput = true;

    protected $btExportFileColumns = ['fID'];

    protected $btIgnorePageThemeGridFrameworkContainer = true;

    protected $btTable = 'btTallacmansPicturesque';

    protected $btDefaultSet = 'multimedia';

    protected $pkg = 'tallacmans_picturesque';

    public function getBlockTypeDescription()
    {
        return t('Add a full-screen background image with an optional color overlay.');
    }

    public function getBlockTypeName()
    {
        return t('Tallacmans Picturesque');
    }

    public function view()
    {
        $file = File::getByID((int) ($this->fID ?? 0));
        if (!$file || $file->isError()) {
            return;
        }

        $overlay = trim((string) ($this->bgOverlayColor ?? ''));
        $desktopUrl = (string) $file->getURL();
        $mobileUrl = $this->getResponsiveImageUrl($file);

        $this->set('backgroundImageDesktop', $this->buildBackgroundImageValue($desktopUrl, $overlay));
        $this->set('backgroundImageMobile', $this->buildBackgroundImageValue($mobileUrl, $overlay));
        $this->set('useResponsiveImage', $mobileUrl !== $desktopUrl);
    }

    public function validate($args)
    {
        $errors = $this->app->make('error');
        if (empty($args['fID'])) {
            $errors->add(t('Please select a background image.'));
        }

        return $errors;
    }

    public function save($args)
    {
        $args['fID'] = (int) ($args['fID'] ?? 0);
        $args['bgOverlayColor'] = trim((string) ($args['bgOverlayColor'] ?? ''));

        parent::save($args);
    }

    public function uninstall()
    {
        self::dropDatabaseTables();
    }

    public static function dropDatabaseTables(): void
    {
        $db = Database::connection();
        $schemaManager = $db->getSchemaManager();

        if ($schemaManager->tablesExist(['btTallacmansPicturesque'])) {
            $schemaManager->dropTable('btTallacmansPicturesque');
        }
    }

    protected function buildBackgroundImageValue(string $url, string $overlay): string
    {
        $encodedUrl = json_encode($url, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);

        if ($overlay !== '') {
            return 'linear-gradient(' . $overlay . ', ' . $overlay . '), url(' . $encodedUrl . ')';
        }

        return 'url(' . $encodedUrl . ')';
    }

    protected function getResponsiveImageUrl($file): string
    {
        if (!($file instanceof \Concrete\Core\Entity\File\File)) {
            return '';
        }

        $version = $file->getApprovedVersion();
        if (!$version) {
            return (string) $file->getURL();
        }

        $theme = Theme::getSiteTheme();
        if ($theme instanceof Theme) {
            foreach ($this->getMobileThumbnailHandles($theme) as $thumbnailHandle) {
                $type = Type::getByHandle($thumbnailHandle);
                if ($type) {
                    $thumbnailUrl = $version->getThumbnailURL($type->getBaseVersion());
                    if ($thumbnailUrl) {
                        return $thumbnailUrl;
                    }
                }
            }
        }

        $imageHelper = $this->app->make('helper/image');
        $thumbnail = $imageHelper->getThumbnail($file, 1080, 1920, false);
        if (!empty($thumbnail->src)) {
            return (string) $thumbnail->src;
        }

        return (string) $file->getURL();
    }

    /**
     * @return list<string>
     */
    protected function getMobileThumbnailHandles(Theme $theme): array
    {
        $handles = [];
        $map = $theme->getThemeResponsiveImageMap();

        if ($map !== []) {
            $sortedBreakpoints = [];
            foreach ($map as $handle => $minWidth) {
                $sortedBreakpoints[$handle] = (int) preg_replace('/\D/', '', (string) $minWidth);
            }
            asort($sortedBreakpoints, SORT_NUMERIC);

            foreach (array_keys($sortedBreakpoints) as $handle) {
                $handles[] = (string) $handle;
            }
        }

        $handles[] = 'small';
        $handles[] = 'medium';

        return array_values(array_unique($handles));
    }
}
