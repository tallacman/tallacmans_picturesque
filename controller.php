<?php

declare(strict_types=1);

namespace Concrete\Package\TallacmansPicturesque;

use Concrete\Core\Block\BlockType\BlockType;
use Concrete\Core\Block\BlockType\Set;
use Concrete\Core\Entity\Block\BlockType\BlockType as BlockTypeEntity;
use Concrete\Core\Package\Package;
use Concrete\Core\Support\Facade\Database;
use Concrete\Package\TallacmansPicturesque\Block\TallacmansPicturesque\Controller as PicturesqueBlockController;
use Doctrine\ORM\EntityManagerInterface;

defined('C5_EXECUTE') or die('Access Denied.');

class Controller extends Package
{
    protected $pkgHandle = 'tallacmans_picturesque';

    protected $appVersionRequired = '9.0.0';

    protected $pkgVersion = '1.0.6';

    public function getPackageName()
    {
        return t('Tallacmans Picturesque');
    }

    public function getPackageDescription()
    {
        return t('Adds a full-screen background image block with an optional color overlay.');
    }

    public function install()
    {
        $pkg = parent::install();
        $this->installBlock();
        $this->migrateFromLegacyBlock();

        return $pkg;
    }

    public function upgrade()
    {
        parent::upgrade();
        $this->installBlock();
        $this->migrateFromLegacyBlock();
    }

    public function uninstall()
    {
        parent::uninstall();

        PicturesqueBlockController::dropDatabaseTables();
        $this->dropLegacyBlockTables();
    }

    private function dropLegacyBlockTables(): void
    {
        $db = Database::connection();
        $schemaManager = $db->getSchemaManager();

        if ($schemaManager->tablesExist(['btTallacmansBackgroundImage'])) {
            $schemaManager->dropTable('btTallacmansBackgroundImage');
        }
    }

    private function installBlock(): void
    {
        /** @var EntityManagerInterface $em */
        $em = $this->app->make(EntityManagerInterface::class);

        /** @var BlockTypeEntity|null $blockType */
        $blockType = BlockType::getByHandle('tallacmans_picturesque');
        if (!$blockType) {
            $blockType = BlockType::installBlockType('tallacmans_picturesque', $this);
        } else {
            $blockType->setPackageID($this->getPackageID());
            $em->persist($blockType);
            $em->flush();
            $blockType->refresh();
        }

        $multimediaSet = Set::getByHandle('multimedia');
        if ($multimediaSet) {
            $multimediaSet->addBlockType($blockType);
        }
    }

    private function migrateFromLegacyBlock(): void
    {
        $legacyBlockType = BlockType::getByHandle('tallacmans_background_image');
        if (!$legacyBlockType) {
            return;
        }

        $newBlockType = BlockType::getByHandle('tallacmans_picturesque');
        if (!$newBlockType) {
            return;
        }

        $legacyBtID = (int) $legacyBlockType->getBlockTypeID();
        $newBtID = (int) $newBlockType->getBlockTypeID();

        if ($legacyBtID === $newBtID) {
            return;
        }

        $db = Database::connection();
        $schemaManager = $db->getSchemaManager();
        if (!$schemaManager->tablesExist(['btTallacmansBackgroundImage', 'btTallacmansPicturesque'])) {
            return;
        }

        $rows = $db->fetchAllAssociative('SELECT bID, fID, bgOverlayColor FROM btTallacmansBackgroundImage');
        foreach ($rows as $row) {
            $bID = (int) $row['bID'];
            $existing = $db->fetchAssociative('SELECT bID FROM btTallacmansPicturesque WHERE bID = ?', [$bID]);
            if (!$existing) {
                $db->insert('btTallacmansPicturesque', [
                    'bID' => $bID,
                    'fID' => (int) ($row['fID'] ?? 0),
                    'bgOverlayColor' => (string) ($row['bgOverlayColor'] ?? ''),
                ]);
            }
        }

        $db->executeStatement('UPDATE Blocks SET btID = ? WHERE btID = ?', [$newBtID, $legacyBtID]);
        $legacyBlockType->delete();
        $db->executeQuery('DROP TABLE IF EXISTS btTallacmansBackgroundImage');
    }
}
