<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

defined('_JEXEC') or die;

/**
 * Utility class for parsing SPAIX PDFs and extracting components
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class SpaixPdfUtils
{
    /**
     * Parse SPAIX PDF and extract the spec sheet
     * 
     * @param string $pdfPath Path to the downloaded PDF file
     * @param int $projectId Project ID for storing the document
     * @param PumpProject $project Project object
     * @return bool True on success, false on failure
     * @throws Exception On error
     */
    public static function parseSpaixPdf($pdfPath, $projectId, $project)
    {
        try {
            // Check if pdftk is available
            if (!self::isPdftkAvailable()) {
                throw new Exception("pdftk is not available on the system");
            }

            // Get PDF bookmarks to find the spec sheet
            $bookmarks = self::getPdfBookmarks($pdfPath);
            
            // Find the "KSB Specification" bookmark
            $specBookmark = null;
            foreach ($bookmarks as $bookmark) {
                if (isset($bookmark['title']) && $bookmark['title'] === 'KSB Specification') {
                    $specBookmark = $bookmark;
                    break;
                }
            }

            if (!$specBookmark) {
                throw new Exception("Could not find 'KSB Specification' bookmark in PDF");
            }

            // Extract the spec sheet pages
            $specSheetPath = self::extractSpecSheet($pdfPath, $specBookmark, $project);
            
            // Delete any existing spec sheet documents before storing the new one
            self::deleteExistingSpecSheetDocuments($projectId);
            
            // Store the spec sheet as a project document
            self::storeSpecSheetDocument($specSheetPath, $projectId, $project);
            
            // Parse datasheets for each pump
            self::parsePumpDatasheets($pdfPath, $projectId, $project, $bookmarks);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Failed to parse SPAIX PDF: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Check if pdftk is available on the system
     * 
     * @return bool True if pdftk is available
     */
    private static function isPdftkAvailable()
    {
        $output = [];
        $returnVar = 0;
        exec('which pdftk', $output, $returnVar);
        return $returnVar === 0;
    }

    /**
     * Get PDF bookmarks using pdftk
     * 
     * @param string $pdfPath Path to the PDF file
     * @return array Array of bookmarks
     * @throws Exception On error
     */
    private static function getPdfBookmarks($pdfPath)
    {
        $output = [];
        $returnVar = 0;
        
        // Use pdftk to dump bookmarks to stdout
        exec("pdftk \"$pdfPath\" dump_data", $output, $returnVar);
        
        if ($returnVar !== 0) {
            throw new Exception("Failed to extract PDF bookmarks");
        }

        $bookmarks = [];
        $currentBookmark = null;
        
        foreach ($output as $line) {
            $line = trim($line);
            
            if (strpos($line, 'BookmarkBegin') === 0) {
                if ($currentBookmark) {
                    $bookmarks[] = $currentBookmark;
                }
                $currentBookmark = [];
            } elseif (strpos($line, 'BookmarkTitle:') === 0) {
                $currentBookmark['title'] = explode("BookmarkTitle: ", $line)[1];
            } elseif (strpos($line, 'BookmarkLevel:') === 0) {
                $currentBookmark['level'] = (int) explode("BookmarkLevel: ", $line)[1];
            } elseif (strpos($line, 'BookmarkPageNumber:') === 0) {
                $currentBookmark['page'] = (int) explode("BookmarkPageNumber: ", $line)[1];
            }
        }
        
        
        // Add the last bookmark
        if ($currentBookmark) {
            $bookmarks[] = $currentBookmark;
        }
        
        // Add BookmarkEnd field to each bookmark
        for ($i = 0; $i < count($bookmarks); $i++) {
            $currentLevel = (int)$bookmarks[$i]['level'];
            // Look for the next bookmark of same or lower level
            for ($j = $i + 1; $j < count($bookmarks); $j++) {
                $nextLevel = (int)$bookmarks[$j]['level'];
                if ($nextLevel <= $currentLevel) {
                    // Found a bookmark of same or lower level, set BookmarkEnd to page before it
                    $bookmarks[$i]['end'] = (int)$bookmarks[$j]['page'] - 1;
                    break;
                }
                // If no next bookmark of same or lower level, set BookmarkEnd to the end of the PDF
                $bookmarks[$i]['end'] = count($bookmarks);
            }
        }
        
        return $bookmarks;
    }

    /**
     * Extract the spec sheet from the PDF
     * 
     * @param string $pdfPath Path to the source PDF
     * @param array $specBookmark Bookmark information for the spec sheet
     * @param PumpProject $project Project object
     * @return string Path to the extracted spec sheet
     * @throws Exception On error
     */
    private static function extractSpecSheet($pdfPath, $specBookmark, $project)
    {
        // Generate a random hash for the filename
        $randomHash = bin2hex(random_bytes(4));
        $specSheetFilename = "spec_sheet.{$randomHash}.pdf";
        $specSheetPath = $project->getDocumentsDirectory() . "/" . $specSheetFilename;
        
        // Use pdftk to extract pages from start page to end
        $startPage = $specBookmark['page'];
        $endPage = $specBookmark['end'];

        $output = [];
        $returnVar = 0;
        
        exec("pdftk \"$pdfPath\" cat {$startPage}-{$endPage} output \"$specSheetPath\"", $output, $returnVar);
        
        if ($returnVar !== 0) {
            throw new Exception("Failed to extract spec sheet pages from PDF");
        }
        
        if (!file_exists($specSheetPath)) {
            throw new Exception("Spec sheet file was not created");
        }
        
        return $specSheetPath;
    }

    /**
     * Store the spec sheet as a project document
     * 
     * @param string $specSheetPath Path to the extracted spec sheet
     * @param int $projectId Project ID
     * @param PumpProject $project Project object
     * @throws Exception On error
     */
    private static function storeSpecSheetDocument($specSheetPath, $projectId, $project)
    {
        // Get the current user
        $user = JFactory::getUser();
        
        // Get file information
        $fileSize = filesize($specSheetPath);
        $filename = basename($specSheetPath);
        
        // Create document data
        $documentData = [
            'file_path' => $specSheetPath,
            'original_filename' => $filename,
            'project_id' => $projectId,
            'uploader_id' => $user->id,
            'size' => $fileSize,
            'document_type' => 'spec_sheet'
        ];
        
        // Get the ProjectDocument model
        $model = JModelLegacy::getInstance('ProjectDocument', 'KsbComponentModel');
        
        // Create the document record
        if (!$model->createProjectDocument($documentData)) {
            throw new Exception("Failed to create project document record for spec sheet");
        }
    }

    /**
     * Delete any existing spec sheet documents for a project
     * 
     * @param int $projectId Project ID
     * @throws Exception On error
     */
    private static function deleteExistingSpecSheetDocuments($projectId)
    {
        // Get the ProjectDocument model
        $model = JModelLegacy::getInstance('ProjectDocument', 'KsbComponentModel');
        
        // Get all project documents
        $documents = $model->getProjectDocuments($projectId);
        
        // Find and delete spec sheet documents
        foreach ($documents as $document) {
            if ($document->document_type === 'spec_sheet') {
                // Delete the file if it exists
                if (file_exists($document->file_path)) {
                    unlink($document->file_path);
                }
                
                // Delete the database record
                $model->deleteProjectDocument($document->id);
            }
        }
    }

    /**
     * Parse datasheets for each pump in the project
     * 
     * @param string $pdfPath Path to the source PDF
     * @param int $projectId Project ID
     * @param PumpProject $project Project object
     * @param array $bookmarks Array of PDF bookmarks
     * @throws Exception On error
     */
    private static function parsePumpDatasheets($pdfPath, $projectId, $project, $bookmarks)
    {
        // Get the ProjectDocument model to check existing datasheets
        $model = JModelLegacy::getInstance('ProjectDocument', 'KsbComponentModel');
        
        // Get existing datasheets for this project
        $existingDocuments = $model->getProjectDocuments($projectId);
        $existingDatasheets = [];
        foreach ($existingDocuments as $document) {
            if ($document->document_type === 'data_sheet' && $document->item_id) {
                $existingDatasheets[$document->item_id] = true;
            }
        }
        
        // Process each bookmark
        foreach ($bookmarks as $bookmark) {
            // Check if it's a level 1 bookmark and contains "Name: "
            if (isset($bookmark['level']) && $bookmark['level'] == 1 && 
                isset($bookmark['title']) && strpos($bookmark['title'], 'Name: ') !== false) {
                
                // Extract pump name from bookmark title
                $pumpName = self::extractPumpNameFromBookmark($bookmark['title']);
                
                if ($pumpName) {
                    // Find matching pump in project items
                    $matchingPump = self::findMatchingPump($project, $pumpName);
                    
                    if ($matchingPump && !isset($existingDatasheets[$matchingPump->id])) {
                        // Extract datasheet for this pump
                        try {
                            self::extractAndStorePumpDatasheet($pdfPath, $bookmark, $projectId, $project, $matchingPump);
                        } catch (Exception $e) {
                            // Log error but continue with other pumps
                            error_log("Failed to extract datasheet for pump '{$pumpName}': " . $e->getMessage());
                        }
                    }
                }
            }
        }
    }

    /**
     * Extract pump name from bookmark title
     * 
     * @param string $bookmarkTitle Bookmark title containing "Name: "
     * @return string|null Pump name or null if not found
     */
    private static function extractPumpNameFromBookmark($bookmarkTitle)
    {
        if (strpos($bookmarkTitle, 'Name: ') !== false) {
            $parts = explode('Name: ', $bookmarkTitle);
            if (count($parts) > 1) {
                $str = trim($parts[count($parts) - 1]);
                $str = html_entity_decode($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $str = str_replace("\xC2\xA0", ' ', $str);
                return $str;
            }
        }
        return null;
    }

    /**
     * Find a pump in the project that matches the given name
     * 
     * @param PumpProject $project Project object
     * @param string $pumpName Name to search for
     * @return ProjectItem|null Matching pump item or null if not found
     */
    private static function findMatchingPump($project, $pumpName)
    {
        if (!$project->items) {
            return null;
        }
        
        foreach ($project->items as $item) {
            // Remove duplicate spaces from both item description and pumpName before comparing
            $itemDescriptionNormalized = preg_replace('/\s+/', ' ', trim($item->description));
            $pumpNameNormalized = preg_replace('/\s+/', ' ', trim($pumpName));
            // Check if this is a pump (not an accessory) and description matches
            if (!$item->parentId && 
                strcasecmp(trim($itemDescriptionNormalized), trim($pumpNameNormalized)) === 0) {
                return $item;
            }
        }
        throw new Exception("Failed to find matching pump for name: '{$pumpNameNormalized}'");
        return null;
    }

    /**
     * Extract and store a pump datasheet
     * 
     * @param string $pdfPath Path to the source PDF
     * @param array $bookmark Bookmark information for the datasheet
     * @param int $projectId Project ID
     * @param PumpProject $project Project object
     * @param ProjectItem $pump Pump item
     * @throws Exception On error
     */
    private static function extractAndStorePumpDatasheet($pdfPath, $bookmark, $projectId, $project, $pump)
    {
        // Generate a random hash for the filename
        $randomHash = bin2hex(random_bytes(4));
        $container = JFactory::getContainer();
        $ksbUtil = $container->get(KsbComponentUtils::class);
        $filenameSafePump = $ksbUtil->sanitizeFilename($pump->description);
        $filenameSafePump = str_replace(' ', '_', $filenameSafePump);
        $datasheetFilename = "datasheet_{$filenameSafePump}.{$randomHash}.pdf";
        $datasheetPath = $project->getDocumentsDirectory() . "/" . $datasheetFilename;
        
        // Use pdftk to extract pages from start page to end
        $startPage = $bookmark['page'];
        $endPage = $bookmark['end'] ?? $startPage;

        $output = [];
        $returnVar = 0;
        
        exec("pdftk \"$pdfPath\" cat {$startPage}-{$endPage} output \"$datasheetPath\"", $output, $returnVar);
        
        if ($returnVar !== 0) {
            throw new Exception("Failed to extract datasheet pages from PDF");
        }
        
        if (!file_exists($datasheetPath)) {
            throw new Exception("Datasheet file was not created");
        }
        
        // Store the datasheet as a project document
        self::storePumpDatasheetDocument($datasheetPath, $projectId, $project, $pump);
    }

    /**
     * Store a pump datasheet as a project document
     * 
     * @param string $datasheetPath Path to the extracted datasheet
     * @param int $projectId Project ID
     * @param PumpProject $project Project object
     * @param ProjectItem $pump Pump item
     * @throws Exception On error
     */
    private static function storePumpDatasheetDocument($datasheetPath, $projectId, $project, $pump)
    {
        // Get the current user
        $user = JFactory::getUser();
        
        // Get file information
        $fileSize = filesize($datasheetPath);
        $filename = basename($datasheetPath);
        
        // Create document data
        $documentData = [
            'file_path' => $datasheetPath,
            'original_filename' => $filename,
            'project_id' => $projectId,
            'uploader_id' => $user->id,
            'size' => $fileSize,
            'document_type' => 'data_sheet',
            'item_id' => $pump->id
        ];
        
        // Get the ProjectDocument model
        $model = JModelLegacy::getInstance('ProjectDocument', 'KsbComponentModel');
        
        // Create the document record
        if (!$model->createProjectDocument($documentData)) {
            throw new Exception("Failed to create project document record for pump datasheet");
        }
    }
}
