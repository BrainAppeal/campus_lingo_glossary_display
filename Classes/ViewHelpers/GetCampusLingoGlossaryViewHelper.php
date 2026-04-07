<?php

namespace BrainAppeal\CampusLingoGlossaryDisplay\ViewHelpers;

use Doctrine\DBAL\Exception;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetCampusLingoGlossaryViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    /**
     * Returns the event location data for a given uid
     *
     * @return ?array<string, array{sourceLanguage: string, targetLanguage: string, entries: array{sourceValue: string, targetValue: string}}> Record data or null
     */
    public function render(): ?array
    {
        if (!ExtensionManagementUtility::isLoaded('campus_lingo')) {
            return null;
        }

        $table = 'tx_campus_lingo_glossary_entry';
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $queryBuilder = $connectionPool->getQueryBuilderForTable($table);
        $result = $queryBuilder
            ->select('*')
            ->from('tx_campus_lingo_glossary_entry')
            ->orderBy('source_value', 'ASC')
            ->executeQuery();
        $glossaries = [];
        try {
            while ($row = $result->fetchAssociative()) {
                $sourceLang = $row['language_source'];
                $targetLang = $row['language_target'];
                $glossaryKey = $sourceLang . '-' . $targetLang;
                $sourceValue = $row['source_value'];
                $targetValue = $row['target_value'];
                if (!isset($glossaries[$glossaryKey])) {
                    $glossaries[$glossaryKey] = [
                        'sourceLanguage' => $sourceLang,
                        'targetLanguage' => $targetLang,
                        'entries' => [],
                    ];
                }
                $glossaries[$glossaryKey]['entries'][] = [
                    'sourceValue' => $sourceValue,
                    'targetValue' => $targetValue,
                ];
            }
        } catch (Exception $e) {
            return null;
        }
        return $glossaries;
    }
}
